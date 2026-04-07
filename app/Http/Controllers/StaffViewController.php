<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\room;
use App\Models\Client;
use App\Models\Service;
use App\Models\Reservation;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Payement;
use Illuminate\Support\Facades\DB;

class StaffViewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:staff');
    }

    public function dashboard()
    {
        $staff = Auth::guard('staff')->user();
        $data = [];

        if ($staff->hasRole('Receptionist')) {
            $data['todayCheckIns'] = Reservation::whereDate('check_in_date', Carbon::today())->count();
            $data['todayCheckOuts'] = Reservation::whereDate('check_out_date', Carbon::today())->count();
            $data['pendingReservations'] = Reservation::where('status', 'pending')->count();
        }

        if ($staff->hasRole('Housekeeper')) {
            $data['roomsToClean'] = room::where('statu_id', 2)->count(); // Rooms that need cleaning
            $data['roomsInMaintenance'] = room::where('statu_id', 3)->count();
            $data['availableRooms'] = room::where('statu_id', 1)->count();
        }

        return view('staff.dashboard', compact('data'));
    }

    public function rooms()
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasAnyRole(['Housekeeper', 'Receptionist'])) {
            abort(403, 'Unauthorized action.');
        }

        $rooms = room::with('status')->get();
        $statuses = Status::all();
        return view('staff.rooms', compact('rooms', 'statuses'));
    }

    public function storeRoom(Request $request)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Housekeeper')) {
            abort(403, 'Only housekeepers can add rooms.');
        }

        $request->validate([
            'room_number' => 'required|unique:rooms,room_number',
            'type' => 'required|in:simple,double,suite',
            'price_per_night' => 'required|numeric|min:0',
            'floor' => 'required|integer|min:0',
            'photo' => 'nullable|image|max:2048',
            'statu_id' => 'required|exists:status,id'
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('rooms', 'public');
            $data['photo'] = $path;
        }

        room::create($data);

        return back()->with('success', 'Chambre ajoutée avec succès');
    }

    public function updateRoom(Request $request, $id)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Housekeeper')) {
            abort(403, 'Only housekeepers can update rooms.');
        }

        $room = room::findOrFail($id);

        $request->validate([
            'room_number' => 'required|unique:rooms,room_number,'.$id,
            'type' => 'required|in:simple,double,suite',
            'price_per_night' => 'required|numeric|min:0',
            'floor' => 'required|integer|min:0',
            'photo' => 'nullable|image|max:2048'
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($room->photo && Storage::disk('public')->exists($room->photo)) {
                Storage::disk('public')->delete($room->photo);
            }
            $path = $request->file('photo')->store('rooms', 'public');
            $data['photo'] = $path;
        }

        $room->update($data);

        return back()->with('success', 'Chambre mise à jour avec succès');
    }

    public function destroyRoom($id)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Housekeeper')) {
            abort(403, 'Only housekeepers can delete rooms.');
        }

        $room = room::findOrFail($id);

        // Check if room has active reservations
        if ($room->reservations()->where('status', 'active')->exists()) {
            return back()->with('error', 'Impossible de supprimer une chambre avec des réservations actives');
        }

        // Delete photo if exists
        if ($room->photo && Storage::disk('public')->exists($room->photo)) {
            Storage::disk('public')->delete($room->photo);
        }

        $room->delete();

        return back()->with('success', 'Chambre supprimée avec succès');
    }

    public function updateRoomStatus(Request $request, $id)
    {
        \Log::info('Updating room status', [
            'room_id' => $id,
            'request_data' => $request->all(),
            'user' => Auth::guard('staff')->user()
        ]);

        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Housekeeper')) {
            \Log::warning('Unauthorized room status update attempt', ['user' => $staff]);
            abort(403, 'Only housekeepers can update room status.');
        }

        $request->validate([
            'statu_id' => 'required|exists:status,id',
            'notes' => 'nullable|string'
        ]);

        try {
            $room = room::findOrFail($id);
            $room->update([
                'statu_id' => $request->statu_id,
                'notes' => $request->notes
            ]);
            \Log::info('Room status updated successfully', ['room' => $room]);
            return back()->with('success', 'Statut de la chambre mis à jour');
        } catch (\Exception $e) {
            \Log::error('Error updating room status', [
                'error' => $e->getMessage(),
                'room_id' => $id
            ]);
            return back()->with('error', 'Une erreur est survenue lors de la mise à jour du statut');
        }
    }

    public function reservations()
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Receptionist')) {
            abort(403, 'Only receptionists can manage reservations.');
        }

        $reservations = Reservation::with(['client', 'room'])->get();
        $clients = Client::all();
        $available_rooms = room::where('statu_id', 1)->get();
        $all_rooms = room::all();

        $stats = [
            'total' => $reservations->count(),
            'active' => $reservations->where('status', 'active')->count(),
            'this_month' => $reservations->filter(function($reservation) {
                return Carbon::parse($reservation->created_at)->isCurrentMonth();
            })->count(),
            'revenue' => $reservations->sum('total_amount')
        ];

        return view('staff.reservations', compact('reservations', 'stats', 'clients', 'available_rooms', 'all_rooms'));
    }

    public function storeReservation(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'payment_type' => 'required|in:cash,credit,online'
        ]);

        // Calculate total amount
        $room = room::findOrFail($request->room_id);
        $days = Carbon::parse($request->check_in_date)->diffInDays($request->check_out_date);
        $total_amount = $room->price_per_night * $days;

        // Create reservation
        $reservation = Reservation::create([
            'client_id' => $request->client_id,
            'room_id' => $request->room_id,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'status' => 'pending',
            'price_per_night' => $room->price_per_night,
            'total_amount' => $total_amount
        ]);

        // Create payment record
        Payement::create([
            'client_id' => $request->client_id,
            'reservation_id' => $reservation->id,
            'payment_type' => $request->payment_type,
            'amount' => $total_amount,
            'payment_date' => now(),
            'status' => $request->payment_type === 'online' ? 'paid' : 'pending'
        ]);

        // Update room status
        $room->update(['statu_id' => 2]); // Set room as occupied

        return redirect()->back()->with('success', 'Réservation créée avec succès.');
    }

    public function updateReservation(Request $request, $id)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Receptionist')) {
            abort(403, 'Only receptionists can update reservations.');
        }

        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'status' => 'required|in:pending,active,completed,cancelled'
        ]);

        $reservation = Reservation::findOrFail($id);
        $room = room::find($request->room_id);
        $days = Carbon::parse($request->check_in_date)->diffInDays(Carbon::parse($request->check_out_date));
        $total_amount = $room->price_per_night * $days;

        $reservation->update([
            'room_id' => $request->room_id,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'total_amount' => $total_amount,
            'status' => $request->status
        ]);

        return back()->with('success', 'Réservation mise à jour avec succès');
    }

    public function destroyReservation($id)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Receptionist')) {
            abort(403, 'Only receptionists can delete reservations.');
        }

        $reservation = Reservation::findOrFail($id);

        // Only allow deletion of pending reservations
        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Only pending reservations can be deleted.');
        }

        $reservation->delete();

        return back()->with('success', 'Reservation deleted successfully.');
    }

    public function checkIn($id)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Receptionist')) {
            return response()->json(['error' => 'Only receptionists can perform check-in.'], 403);
        }

        $reservation = Reservation::findOrFail($id);
        $room = $reservation->room;

        if ($room->statu_id != 1) {
            return response()->json(['error' => 'Room is not available'], 400);
        }

        $reservation->update(['status' => 'active']);
        $room->update(['statu_id' => 2]); // Set room as occupied

        return response()->json(['success' => true]);
    }

    public function checkOut($id)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Receptionist')) {
            return response()->json(['error' => 'Only receptionists can perform check-out.'], 403);
        }

        $reservation = Reservation::findOrFail($id);
        $room = $reservation->room;

        $reservation->update(['status' => 'completed']);
        $room->update(['statu_id' => 3]); // Set room for cleaning

        return response()->json(['success' => true]);
    }

    public function clients()
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasAnyRole(['Receptionist', 'Manager', 'Admin'])) {
            abort(403, 'Unauthorized action.');
        }

        $query = Client::with(['room', 'reservation']);

        $clients = $query->get();

        // Get only available rooms (status = libre)
        $rooms = room::whereHas('status', function($query) {
            $query->where('name', 'libre');
        })->get();

        return view('staff.clients', compact('clients', 'rooms'));
    }

    public function storeClient(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'passport_number' => 'required|string|max:50|unique:clients,passport_number',
                'check_in_date' => 'required|date|after_or_equal:today',
                'check_out_date' => 'required|date|after:check_in_date',
                'room_id' => 'required|exists:rooms,id',
                'payment_type' => 'required|in:cash,credit',
                'payment_status' => 'required|in:paid,unpaid'
            ]);

            // Vérifier si la chambre est disponible
            $room = room::findOrFail($validated['room_id']);
            if ($room->statu_id != 1) {
                return back()->withErrors(['room_id' => 'Cette chambre n\'est pas disponible.'])->withInput();
            }

            \DB::beginTransaction();

            // Créer le client
            $client = Client::create([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'phone' => $validated['phone'],
                'passport_number' => $validated['passport_number'],
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'room_id' => $validated['room_id']
            ]);

            // Calculer le montant total
            $days = Carbon::parse($validated['check_in_date'])->diffInDays(Carbon::parse($validated['check_out_date']));
            $totalAmount = $room->price_per_night * $days;

            // Créer la réservation
            $reservation = Reservation::create([
                'client_id' => $client->id,
                'room_id' => $validated['room_id'],
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'price_per_night' => $room->price_per_night
            ]);

            // Créer l'enregistrement de paiement
            Payement::create([
                'client_id' => $client->id,
                'reservation_id' => $reservation->id,
                'payment_type' => $validated['payment_type'],
                'amount' => $totalAmount,
                'payment_date' => now(),
                'status' => $validated['payment_status']
            ]);

            // Mettre à jour le statut de la chambre
            $room->update(['statu_id' => 2]); // Marquer comme occupée

            \DB::commit();
            return redirect()->route('staff.clients')->with('success', 'Client ajouté avec succès.');

        } catch (\Exception $e) {
            \DB::rollback();
            \Log::error('Erreur lors de la création du client: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la création du client.'])->withInput();
        }
    }

    public function deleteClient(Client $client)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasAnyRole(['Receptionist', 'Manager', 'Admin'])) {
            abort(403, 'Unauthorized action.');
        }

        // Check if client has active reservations
        if ($client->reservation()->where('status', 'active')->exists()) {
            return back()->with('error', 'Impossible de supprimer un client avec des réservations actives');
        }

        // Free up the room if client was assigned to one
        if ($client->room_id) {
            $room = room::find($client->room_id);
            if ($room) {
                $room->update(['statu_id' => 1]); // Set room as available
            }
        }

        $client->delete();

        return back()->with('success', 'Client supprimé avec succès');
    }

    public function services()
    {
        $staff = Auth::guard('staff')->user();
        $services = Service::all();
        return view('staff.services', compact('services'));
    }

    public function storeService(Request $request)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Receptionist')) {
            abort(403, 'Only receptionists can manage services.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'photo' => 'nullable|image|max:2048',
            'disponible' => 'boolean'
        ]);

        $data = $request->except('photo');
        $data['disponible'] = $request->has('disponible');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('services', 'public');
            $data['photo'] = $path;
        }

        Service::create($data);

        return back()->with('success', 'Service ajouté avec succès');
    }

    public function updateService(Request $request, $id)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Receptionist')) {
            abort(403, 'Only receptionists can manage services.');
        }

        $service = Service::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'photo' => 'nullable|image|max:2048',
            'disponible' => 'boolean'
        ]);

        $data = $request->except('photo');
        $data['disponible'] = $request->has('disponible');

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($service->photo && Storage::disk('public')->exists($service->photo)) {
                Storage::disk('public')->delete($service->photo);
            }
            $path = $request->file('photo')->store('services', 'public');
            $data['photo'] = $path;
        }

        $service->update($data);

        return back()->with('success', 'Service mis à jour avec succès');
    }

    public function destroyService($id)
    {
        $staff = Auth::guard('staff')->user();
        if (!$staff->hasRole('Receptionist')) {
            abort(403, 'Only receptionists can manage services.');
        }

        $service = Service::findOrFail($id);

        // Check if service has active orders
        if ($service->orders()->where('status', 'active')->exists()) {
            return back()->with('error', 'Impossible de supprimer un service avec des commandes actives');
        }

        // Delete photo if exists
        if ($service->photo && Storage::disk('public')->exists($service->photo)) {
            Storage::disk('public')->delete($service->photo);
        }

        $service->delete();

        return back()->with('success', 'Service supprimé avec succès');
    }

    public function profile()
    {
        $staff = Auth::guard('staff')->user();
        return view('staff.profile', compact('staff'));
    }

    public function updateProfile(Request $request)
    {
        $staff = Auth::guard('staff')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,' . $staff->id,
            'phone' => 'required|string',
            'address' => 'nullable|string',
            'current_password' => 'required_with:new_password|current_password:staff',
            'new_password' => 'nullable|min:8|confirmed',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->only(['name', 'email', 'phone', 'address']);

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($staff->photo && Storage::disk('public')->exists($staff->photo)) {
                Storage::disk('public')->delete($staff->photo);
            }
            $path = $request->file('photo')->store('staff_photos', 'public');
            $data['photo'] = $path;
        }

        if ($request->filled('new_password')) {
            $data['password'] = Hash::make($request->new_password);
        }

        $staff->update($data);

        return back()->with('success', 'Profile updated successfully');
    }

    public function showReservations()
    {
        // Get all reservations with relationships
        $reservations = Reservation::with(['client', 'room', 'services', 'payments'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate statistics
        $stats = [
            'total' => $reservations->count(),
            'active' => $reservations->where('status', 'active')->count(),
            'this_month' => $reservations->filter(function($reservation) {
                return Carbon::parse($reservation->created_at)->isCurrentMonth();
            })->count(),
            'revenue' => $reservations->sum('total_amount')
        ];

        // Get available rooms and clients for the forms
        $rooms = Room::all();
        $clients = Client::all();

        return view('reservations', compact('reservations', 'stats', 'rooms', 'clients'));
    }
}
