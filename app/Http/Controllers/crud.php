<?php

namespace App\Http\Controllers;
use App\Models\Room;
use App\Models\Client;
use App\Models\Service;
use App\Models\Statu;
use App\Models\Payement;
use App\Models\Reservation;
use App\Models\Order;
use App\Models\Reclamation;
use Carbon\Carbon;
use Illuminate\Http\Request;
class crud extends Controller
{
public function index(Request $request)
{
    $search = $request->input('search');
    // --- Search clients ---
    $clientsQuery = Client::query();
    if ($search) {
        $clientsQuery->where('nom', 'like', "%{$search}%")
                     ->orWhere('prenom', 'like', "%{$search}%")
                     ->orWhereRaw("CONCAT(nom, ' ', prenom) LIKE ?", ["%{$search}%"]);
    }
    $clients = $clientsQuery->with(['room', 'reservation'])->latest()->get();

    // --- Room statistics ---
    $rooms = Room::all();
    $liber = Room::where('statu_id', 1)->count();
    $occupiedRoomsCount = Room::where('statu_id', 2)->count();
    $maintenance = Room::where('statu_id', 3)->count();

    // --- Services ---
    $services = Service::all();
    $statuses = Statu::all();

    // --- Client statistics ---
    $clientsCount = Client::count();
    $clientsToday = Client::whereDate('created_at', Carbon::today())->count();
    $clientsThisMonth = Client::whereYear('created_at', now()->year)
                              ->whereMonth('created_at', now()->month)
                              ->count();

    // --- Client registration chart data ---
    $clientsLast3MonthsData = [];
    $last3MonthsLabels = [];
    for ($i = 2; $i >= 0; $i--) {
        $month = Carbon::now()->subMonths($i);
        $last3MonthsLabels[] = $month->format('M Y');
        $clientsLast3MonthsData[] = Client::whereYear('created_at', $month->year)
                                          ->whereMonth('created_at', $month->month)
                                          ->count();
    }
    $chartLabels = array_merge(['Today', 'This Month'], $last3MonthsLabels);
    $chartData = array_merge([$clientsToday, $clientsThisMonth], $clientsLast3MonthsData);

    // --- Order statistics ---
    $ordersToday = Order::whereDate('created_at', Carbon::today())->count();
    $ordersThisMonth = Order::whereYear('created_at', now()->year)
                            ->whereMonth('created_at', now()->month)
                            ->count();

    // --- Order status counts ---
    $pendingOrders = Order::where('status', 'pending')->with(['client', 'service'])->get();
    $processingOrders = Order::where('status', 'processing')->with(['client', 'service'])->get();
    $completedOrders = Order::where('status', 'completed')->with(['client', 'service'])->get();
    $latestOrders = Order::with(['client', 'service'])->latest()->take(5)->get();

    // --- Order chart data ---
    $ordersLast3MonthsData = [];
    $orderLast3MonthsLabels = [];
    for ($i = 2; $i >= 0; $i--) {
        $month = Carbon::now()->subMonths($i);
        $orderLast3MonthsLabels[] = $month->format('M Y');
        $ordersLast3MonthsData[] = Order::whereYear('created_at', $month->year)
                                        ->whereMonth('created_at', $month->month)
                                        ->count();
    }
    $orderChartLabels = array_merge(['Today', 'This Month'], $orderLast3MonthsLabels);
    $orderChartData = array_merge([$ordersToday, $ordersThisMonth], $ordersLast3MonthsData);

    // --- Additional data ---
$reclamations = Reclamation::with('client')->latest()->get();
    $reservations = Reservation::with(['client', 'room', 'payments'])->get();
    $payments = Payement::with(['client', 'reservation'])->get();

    return view("dashboard", compact(
        'rooms', 'clients', 'services', 'statuses',
        'clientsCount', 'liber', 'occupiedRoomsCount', 'maintenance',
        'pendingOrders', 'processingOrders', 'completedOrders', 'latestOrders',
        'chartLabels', 'chartData', 'clientsToday', 'clientsThisMonth',
        'ordersToday', 'ordersThisMonth', 'orderChartLabels', 'orderChartData',
        'reclamations', 'reservations', 'payments'
    ));
}




private function tryParseDate($input)
{
    try {
        // Support French-style format: dd/mm/yyyy
        return \Carbon\Carbon::createFromFormat('d/m/Y', $input)->format('Y-m-d');
    } catch (\Exception $e) {
        try {
            // Try standard yyyy-mm-dd format if parsing fails
            return \Carbon\Carbon::parse($input)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}

   public function store(Request $request)
{
    // Validate input data including photo
    $validated = $request->validate([
        "room_number" => "required|integer",
        "type" => "required|string",
        "price_per_night" => "required|numeric",
        "floor" => "required|string",
        "photo" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
    ]);

    // Set default status to 'libre' (e.g., statu_id = 1)
    $validated['statu_id'] = 1;

    // Handle photo upload if provided
    if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
        $photo = $request->file('photo');
        $imageName = time() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('services'), $imageName);
        $validated['photo'] = $imageName;
    }
    // Create the Room record
    Room::create($validated);

    return redirect()->back()->with('success', 'Room added successfully!');
}

public function update(Request $request, $id)
{
    // Validate fields including photo
    $request->validate([
        'room_number' => 'required|numeric',
        'type' => 'required|string',
        'price_per_night' => 'required|numeric',
        'floor' => 'required|string',
        'statu_id' => 'required|exists:status,id',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $room = Room::findOrFail($id);

    // Update fields
    $room->room_number = $request->room_number;
    $room->type = $request->type;
    $room->price_per_night = $request->price_per_night;
    $room->floor = $request->floor;
    $room->statu_id = $request->statu_id;

    // Handle photo update
    if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
        // Delete old photo if it exists
        if ($room->photo && file_exists(public_path('services/' . $room->photo))) {
            unlink(public_path('services/' . $room->photo));
        }

        // Save new photo
        $photo = $request->file('photo');
        $imageName = time() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('services'), $imageName);
        $room->photo = $imageName;
    }

    $room->save();

    return redirect()->back()->with('success', 'Chambre mise à jour avec succès.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return back()->with('message', '✅ La chambre a été supprimée avec succès.');
    }
 public function store1(Request $request)
{
    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'passport_number' => 'required|string|max:50|unique:clients,passport_number',
        'check_in_date' => 'required|date',
        'check_out_date' => 'required|date|after:check_in_date',
        'room_id' => 'required|exists:rooms,id',
        'payment_type' => 'required|in:cash,credit',
        'payment_status' => 'required|in:paid,unpaid'
    ]);

    // Create the client first
    $client = Client::create([
        'nom' => $validated['nom'],
        'prenom' => $validated['prenom'],
        'phone' => $validated['phone'],
        'passport_number' => $validated['passport_number'],
        'check_in_date' => $validated['check_in_date'],
        'check_out_date' => $validated['check_out_date'],
        'room_id' => $validated['room_id']
    ]);

    // Get room details and calculate total amount
    $room = Room::find($validated['room_id']);
    $days = Carbon::parse($validated['check_in_date'])->diffInDays(Carbon::parse($validated['check_out_date']));
    $totalAmount = $room->price_per_night * $days;

    // Create a reservation for the client
    $reservation = Reservation::create([
        'client_id' => $client->id,
        'room_id' => $validated['room_id'],
        'check_in_date' => $validated['check_in_date'],
        'check_out_date' => $validated['check_out_date'],
        'total_amount' => $totalAmount,
        'status' => 'active',
        'price_per_night' => $room->price_per_night
    ]);

    // Update room status
    $room->update(['statu_id' => 2]); // Set room as occupied

    // Create payment record
    Payement::create([
        'client_id' => $client->id,
        'reservation_id' => $reservation->id,
        'payment_type' => $validated['payment_type'],
        'amount' => $totalAmount,
        'payment_date' => now(),
        'notes' => 'Initial payment for reservation #' . $reservation->id,
        'status' => $validated['payment_status']
    ]);

    return redirect()->back()->with('success', 'Client, reservation, and payment recorded successfully!');
}
   public function generateInvoice($reservationId)
{
    $reservation = Reservation::with(['client', 'room'])->findOrFail($reservationId);
    $orders = Order::where('client_id', $reservation->client_id)->with('service')->get();
    $payments = Payement::where('reservation_id', $reservation->id)->get();

    $checkIn = \Carbon\Carbon::parse($reservation->check_in_date);
    $checkOut = \Carbon\Carbon::parse($reservation->check_out_date);
    $nights = abs($checkOut->diffInDays($checkIn));
    $totalRoomPrice = $reservation->room->price_per_night * $nights;

    $totalServicePrice = $orders->sum(function ($order) {
        return $order->service ? $order->service->price : 0;
    });

    $totalAllPayments = $payments->sum('amount');
    $totalPaid = $payments->where('status', 'paid')->sum('amount');
    $totalUnpaid = $payments->where('status', 'unpaid')->sum('amount');

    return view('admininvoice', compact(
        'reservation', 'orders', 'payments',
        'totalRoomPrice', 'totalServicePrice',
        'totalAllPayments', 'totalPaid', 'totalUnpaid'
    ));
}



 public function store5(Request $request)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
        'reservation_id' => 'required|exists:reservations,id',
        'payment_type' => 'required|string|in:cash,credit_card,online',
        'amount' => 'required|numeric|min:0',
        'payment_date' => 'required|date',
        'notes' => 'nullable|string',
    ]);

    // Auto-set status based on payment type
    $status = strtolower($request->payment_type) === 'online' ? 'paid' : 'unpaid';

    Payement::create([
        'client_id' => $request->client_id,
        'reservation_id' => $request->reservation_id,
        'payment_type' => $request->payment_type,
        'amount' => $request->amount,
        'payment_date' => $request->payment_date,
        'notes' => $request->notes,
        'status' => $status,
    ]);

    return redirect()->route('payments.create')->with('success', 'Paiement ajouté avec succès.');
}

// Show a single reservation
    public function show3($id)
    {
        $reservation = Reservation::with(['client', 'room', 'payments'])->findOrFail($id);
        return view('admin', compact('reservation'));
    }

public function update3(Request $request, $id)
{
    $request->validate([
        'room_id' => 'required|exists:rooms,id',
        'check_in_date' => 'required|date',
        'check_out_date' => 'required|date|after_or_equal:check_in_date',
        'status' => 'nullable|string',
    ]);

    $reservation = Reservation::findOrFail($id);
    $oldRoomId = $reservation->room_id;

    // Update only room and status in the reservation table
    $reservation->update([
        'room_id' => $request->room_id,
        'status' => $request->status,
    ]);

    // ✅ Update client's room and dates
    $client = $reservation->client;
    if ($client) {
        $client->room_id = $request->room_id;
        $client->check_in_date = $request->check_in_date;
        $client->check_out_date = $request->check_out_date;
        $client->save();
    }

    // Recalculate payment
    $room = Room::find($request->room_id);
    $checkIn = \Carbon\Carbon::parse($request->check_in_date);
    $checkOut = \Carbon\Carbon::parse($request->check_out_date);
    $nights = $checkOut->diffInDays($checkIn);
    $total = $room->price_per_night * $nights;

    $payment = $reservation->payment;
    if ($payment) {
        $payment->amount = $total;
        $payment->save();
    }

    // ✅ Update room statuses
    Room::where('id', $request->room_id)->update(['statu_id' => 2]);

    $stillUsed = Reservation::where('room_id', $oldRoomId)
        ->where('id', '!=', $reservation->id)
        ->exists();

    if (!$stillUsed) {
        Room::where('id', $oldRoomId)->update(['statu_id' => 1]);
    }

    return redirect()->route('dashboard')->with('success', 'Réservation mise à jour avec succès.');
}




    // Delete a reservation
    public function destroy3($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();

        return redirect()->route('dashboard')->with('success', 'Réservation supprimée avec succès.');
    }

    // Admin Panel Section Methods
    public function showRooms()
    {
        $rooms = Room::with('status')->get();
        $statuses = Statu::all();
        return view('rooms', compact('rooms', 'statuses'));
    }

    public function showClients(Request $request)
    {
        $search = $request->input('search');

        // Query builder for clients
        $clientsQuery = Client::with(['room', 'reservation']);

        // Apply search if search term exists
        if ($search) {
            $clientsQuery->where(function($query) use ($search) {
                $query->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhereRaw("CONCAT(nom, ' ', prenom) LIKE ?", ["%{$search}%"]);
            });
        }

        // Get the results
        $clients = $clientsQuery->latest()->get();

        // Get available rooms for the add client form
        $rooms = Room::whereHas('status', function($query) {
            $query->where('name', 'libre');
        })->get();

        $reservations = Reservation::with(['client', 'room', 'payments'])->get();

        return view('clients', compact('clients', 'rooms', 'reservations'));
    }

    public function showStatistics()
    {
        // Client statistics
        $clientsToday = Client::whereDate('created_at', Carbon::today())->count();
        $clientsThisMonth = Client::whereYear('created_at', now()->year)
                                ->whereMonth('created_at', now()->month)
                                ->count();

        // Generate chart data for the last 6 months
        $chartLabels = [];
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $chartLabels[] = $month->format('M Y');
            $chartData[] = Client::whereYear('created_at', $month->year)
                                ->whereMonth('created_at', $month->month)
                                ->count();
        }

        // Room statistics
        $roomStats = [
            'available' => Room::where('statu_id', 1)->count(),
            'occupied' => Room::where('statu_id', 2)->count(),
            'maintenance' => Room::where('statu_id', 3)->count()
        ];

        // Revenue statistics
        $revenueThisMonth = Payement::whereYear('created_at', now()->year)
                                   ->whereMonth('created_at', now()->month)
                                   ->sum('amount');

        // Order statistics
        $orderStats = [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed' => Order::where('status', 'completed')->count()
        ];

        // Order chart data
        $orderChartLabels = ['Pending', 'Processing', 'Completed'];
        $orderChartData = [
            $orderStats['pending'],
            $orderStats['processing'],
            $orderStats['completed']
        ];

        return view('statistics', compact(
            'clientsToday',
            'clientsThisMonth',
            'roomStats',
            'revenueThisMonth',
            'orderStats',
            'chartLabels',
            'chartData',
            'orderChartLabels',
            'orderChartData'
        ));
    }

    public function showReclamations()
    {
        // Get all reclamations with client information
        $reclamations = Reclamation::with('client')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get statistics
        $stats = [
            'total' => $reclamations->count(),
            'pending' => $reclamations->where('status', 'pending')->count(),
            'resolved' => $reclamations->where('status', 'resolved')->count()
        ];

        return view('reclamations', compact('reclamations', 'stats'));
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

        // Get available rooms for the add/edit forms
        $rooms = Room::all();

        return view('reservations', compact('reservations', 'stats', 'rooms'));
    }
}
