<?php

namespace App\Http\Controllers;
use App\Models\Service;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Payement;
use App\Models\Reclamation;
use Illuminate\Support\Facades\Auth;

class crudclient extends Controller
{
 public function index()
{
    $services = Service::all();
    $client = Auth::guard('client')->user();
    $client->load(['room', 'orders.service']);

    // Calculate total payments
    $totalPayments = Payement::where('client_id', $client->id)
        ->where('status', 'paid')
        ->sum('amount');

    // Calculate total from all orders (both pending and completed)
    $totalFromOrders = Order::where('client_id', $client->id)
        ->join('services', 'orders.service_id', '=', 'services.id')
        ->sum('services.price');

    // Get client statistics
    $stats = [
        'reservations' => Reservation::where('client_id', $client->id)->count(),
        'orders' => Order::where('client_id', $client->id)->where('status', 'pending')->count(),
        'total_spent' => $totalPayments + $totalFromOrders,
        'points' => $client->points ?? 0
    ];

    // Get recent reservations
    $reservations = Reservation::where('client_id', $client->id)
        ->with('room')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    // Get ALL orders for the client
    $orders = Order::where('client_id', $client->id)
        ->with('service')
        ->orderBy('created_at', 'desc')
        ->get();

    $activeReservation = Reservation::where('client_id', $client->id)
        ->where('status', 'active')
        ->latest()
        ->first();

    return view("clientdashboard", [
        'services' => $services,
        'client' => $client,
        'totalPrice' => $stats['total_spent'],
        'activeReservationId' => $activeReservation ? $activeReservation->id : null,
        'room' => $client->room,
        'stats' => $stats,
        'reservations' => $reservations,
        'orders' => $orders
    ]);
}



public function store(Request $request, $serviceId)
{
    $clientId = Auth::id();

    // Find the service
    $service = Service::findOrFail($serviceId);

    // Find the active reservation for the client
    $reservation = Reservation::where('client_id', $clientId)
                            ->where('status', 'active')
                            ->latest()
                            ->first();

    if (!$reservation) {
        return redirect()->back()->withErrors('No active reservation found.');
    }

    // Create the order
    Order::create([
        'client_id' => $clientId,
        'service_id' => $serviceId,
        'order_date' => now(),
        'status' => 'pending',
        'notes' => $request->notes
    ]);

    // Attach service to reservation
    $reservation->services()->attach($serviceId, [
        'price_at_booking' => $service->price,
        'quantity' => 1
    ]);

    return redirect()->back()->with('success', 'Service commandé avec succès.');
}


  public function updateStatus(Request $request, $id)
{
    $order = Order::findOrFail($id);
    $order->status = $request->status;
    $order->save();

    return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
}
public function destroy($id)
{
    $order = Order::findOrFail($id);
    $order->delete();

    return redirect()->back()->with('success', 'Commande annulée (supprimée) avec succès.');
}

public function storePayment(Request $request, $serviceId)
{
    $clientId = Auth::id();

    $request->validate([
        'payment_type' => 'required|string',
        'amount' => 'required|numeric',
        'notes' => 'nullable|string',
        'quantity' => 'nullable|integer|min:1',
        'reservation_id' => 'required|exists:reservations,id',
    ]);

    $quantity = $request->input('quantity', 1);

    $service = Service::findOrFail($serviceId);

    $reservation = Reservation::where('id', $request->reservation_id)
                              ->where('client_id', $clientId)
                              ->where('status', 'active')
                              ->first();

    if (!$reservation) {
        return redirect()->back()->withErrors('No active reservation found.');
    }

    if ($request->payment_type === 'online') {
        // Redirect to payment gateway
        return redirect()->route('payment.checkout', [
            'serviceId' => $serviceId,
            'reservationId' => $reservation->id
        ]);
    }

    // Update or attach service on reservation pivot table
    $existing = $reservation->services()->where('service_id', $serviceId)->first();

    if ($existing) {
        $newQuantity = $existing->pivot->quantity + $quantity;
        $reservation->services()->updateExistingPivot($serviceId, [
            'quantity' => $newQuantity,
            'price_at_booking' => $service->price,
        ]);
    } else {
        $reservation->services()->attach($serviceId, [
            'price_at_booking' => $service->price,
            'quantity' => $quantity,
        ]);
    }

    // Set payment status based on payment type
    $paymentStatus = ($request['payment_type'] === 'online') ? 'paid' : 'unpaid';

    // Create payment record
    Payement::create([
        'client_id' => $clientId,
        'reservation_id' => $reservation->id,
        'payment_type' => $request->payment_type,
        'amount' => $request->amount,
        'payment_date' => now(),
        'notes' => $request->notes,
        'status' => $paymentStatus,
    ]);

    // Create order as pending
    Order::create([
        'client_id' => $clientId,
        'service_id' => $serviceId,
        'order_date' => now(),
        'status' => 'pending',
        'notes' => $request->notes
    ]);

    return redirect()->back()->with('success', 'Paiement effectué et service ajouté à la réservation.');
}


public function store88(Request $request)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    Reclamation::create($request->all());

    return redirect()->back()->with('success', 'Your complaint has been submitted.');
}
public function updateStatus88($id)
{
    $rec = Reclamation::findOrFail($id);
    $rec->status = $rec->status === 'pending' ? 'resolved' : 'pending';
    $rec->save();

    return redirect()->back()->with('success', 'Status updated successfully.');
}
public function destroy88($id)
{
    $rec = Reclamation::findOrFail($id);
    $rec->delete();

    return redirect()->back()->with('success', 'Reclamation deleted successfully.');
}

public function showOrders()
{
    // Get all orders with their relationships
    $orders = Order::with(['client', 'service'])->latest()->get();

    // Organize orders by status
    $pendingOrders = $orders->where('status', 'pending');
    $processingOrders = $orders->where('status', 'processing');
    $completedOrders = $orders->where('status', 'completed');

    return view('orders', compact(
        'pendingOrders',
        'processingOrders',
        'completedOrders'
    ));
}

}
