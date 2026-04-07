<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as CheckoutSession;
use App\Models\Payement;
use App\Models\Service;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use App\Models\Client;

class PaymentController extends Controller
{
    public function createCheckoutSession(Request $request, $serviceId)
    {
        $service = Service::findOrFail($serviceId);
        $clientId = Auth::id();

        $reservation = Reservation::where('client_id', $clientId)
                                  ->where('status', 'active')
                                  ->latest()
                                  ->first();

        if (!$reservation) {
            return redirect()->back()->withErrors('No active reservation found.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = CheckoutSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'mad', // Moroccan Dirham
                    'product_data' => [
                        'name' => $service->name,
                    ],
                    'unit_amount' => $service->price * 100, // amount in cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.success', ['serviceId' => $service->id]),
            'cancel_url' => route('payment.cancel'),
            'metadata' => [
                'client_id' => $clientId,
                'reservation_id' => $reservation->id,
                'service_id' => $service->id,
            ],
        ]);

        return redirect($session->url);
    }

    public function paymentSuccess(Request $request, $serviceId)
    {
        $clientId = Auth::id();

        $reservation = Reservation::where('client_id', $clientId)
                                  ->where('status', 'active')
                                  ->latest()
                                  ->first();

        $service = Service::findOrFail($serviceId);

        // ✅ Store payment with status = 'paid'
        Payement::create([
            'client_id' => $clientId,
            'reservation_id' => $reservation->id,
            'payment_type' => 'online',
            'amount' => $service->price,
            'payment_date' => now(),
            'notes' => 'Paid via Stripe',
            'status' => 'paid', // ✅ Important line
        ]);

        // Attach service to reservation pivot
        $existing = $reservation->services()->where('service_id', $serviceId)->first();
        if ($existing) {
            $newQuantity = $existing->pivot->quantity + 1;
            $reservation->services()->updateExistingPivot($serviceId, [
                'quantity' => $newQuantity,
                'price_at_booking' => $service->price,
            ]);
        } else {
            $reservation->services()->attach($serviceId, [
                'quantity' => 1,
                'price_at_booking' => $service->price,
            ]);
        }

        return redirect()->route('client.dashboard')->with('success', 'Paiement réussi et service ajouté.');
    }

    public function paymentCancel()
    {
        return redirect()->route('client.dashboard')->with('error', 'Paiement annulé.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'payment_type' => 'required|string',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:paid,unpaid',
        ]);

        $payment = Payement::findOrFail($id);

        $payment->update([
            'payment_type' => $request->payment_type,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'notes' => $request->notes,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Paiement mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $payment = Payement::findOrFail($id);
        $payment->delete();

        return redirect()->back()->with('success', 'Paiement supprimé avec succès.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'reservation_id' => 'required|exists:reservations,id',
            'status' => 'required|in:pending,paid,unpaid',
            'payment_type' => 'required|in:credit_card,cash,online',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Payement::create($request->all());

        return redirect()->back()->with('success', 'Paiement ajouté avec succès.');
    }

    public function index()
    {
        // Get all payments with relationships
        $payments = Payement::with(['client', 'reservation'])
            ->orderBy('payment_date', 'desc')
            ->get();

        // Calculate statistics
        $stats = [
            'total' => $payments->sum('amount'),
            'paid' => $payments->where('status', 'paid')->sum('amount'),
            'pending' => $payments->where('status', 'pending')->sum('amount'),
            'this_month' => $payments->filter(function($payment) {
                return $payment->payment_date && 
                       $payment->payment_date->year === now()->year && 
                       $payment->payment_date->month === now()->month;
            })->sum('amount')
        ];

        // Get clients and reservations for the add payment form
        $clients = Client::all();
        $reservations = Reservation::with('client')->get();

        return view('payments', compact('payments', 'stats', 'clients', 'reservations'));
    }
}
