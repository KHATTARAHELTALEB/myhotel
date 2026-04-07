<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Facture - Réservation #{{ $reservation->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .invoice-container {
            background: #fff;
            padding: 2rem 3rem;
            border-radius: 0.5rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            max-width: 900px;
            margin: 3rem auto;
        }
        .section-title {
            border-bottom: 2px solid #007bff;
            padding-bottom: 0.25rem;
            margin-bottom: 1rem;
            font-weight: 600;
            color: #007bff;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .table thead th {
            background-color: #007bff;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .total-row {
            font-weight: 700;
            background-color: #e9ecef;
        }
        footer {
            margin-top: 3rem;
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
        }
        .logo-img {
            max-width: 120px;
            margin-bottom: 1.5rem;
        }
        /* Payment status badges */
        .badge-paid {
            background-color: #28a745; /* green */
        }
        .badge-pending {
            background-color: #ffc107; /* yellow */
            color: #212529;
        }
        .badge-unpaid {
            background-color: #dc3545; /* red */
        }
        /* Print Styles */
        @media print {
            body {
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .invoice-container {
                box-shadow: none !important;
                border-radius: 0 !important;
                margin: 0;
                padding: 0;
                max-width: 100% !important;
            }
            .section-title {
                color: #000 !important;
                border-color: #000 !important;
            }
            .table thead th {
                background-color: #000 !important;
                color: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .total-row {
                background-color: #ccc !important;
                color: #000 !important;
                font-weight: 700;
            }
            footer {
                display: none;
            }
            /* Hide print button */
            #printButton {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="invoice-container">
    <div class="text-center mb-4">
        <img src="{{ asset('images/hi.png') }}" alt="Logo" class="logo-img" />
        <h1 class="h3">Facture - Réservation #{{ $reservation->id }}</h1>
        <small class="text-muted">Date: {{ now()->format('d/m/Y') }}</small>
    </div>

    <button id="printButton" class="btn btn-primary mb-4" onclick="window.print()">
        🖨️ Imprimer la facture
    </button>

    <section>
        <h5 class="section-title">Informations Client</h5>
        <ul class="list-unstyled mb-4">
            <li><strong>Nom complet :</strong> {{ $reservation->client->nom }} {{ $reservation->client->prenom }}</li>
            <li><strong>Téléphone :</strong> {{ $reservation->client->phone }}</li>
            <li><strong>Numéro de passeport :</strong> {{ $reservation->client->passport_number }}</li>
        </ul>
    </section>

    <section>
        <h5 class="section-title">Informations Chambre</h5>
        <ul class="list-unstyled mb-4">
            <li><strong>Numéro de chambre :</strong> {{ $reservation->room->room_number }}</li>
            <li><strong>Type :</strong> {{ $reservation->room->type }}</li>
            <li><strong>Prix par nuit :</strong> {{ number_format($reservation->room->price_per_night, 2, ',', ' ') }} DH</li>
            <li><strong>Dates :</strong> {{ \Carbon\Carbon::parse($reservation->check_in_date)->format('d/m/Y') }} → {{ \Carbon\Carbon::parse($reservation->check_out_date)->format('d/m/Y') }}</li>
            <li><strong>Coût total chambre :</strong> {{ number_format($totalRoomPrice, 2, ',', ' ') }} DH</li>
        </ul>
    </section>



    <section>
        <h5 class="section-title">Paiements</h5>
        @if($payments->count() > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date de paiement</th>
                        <th>Montant (DH)</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') }}</td>
                            <td class="text-end">{{ number_format($payment->amount, 2, ',', ' ') }}</td>
                            <td>{{ ucfirst($payment->payment_type) }}</td>
                           <td>
    @if($payment->status === 'paid')
        <span class="badge badge-paid">Payé</span>
    @else
        <span class="badge badge-unpaid">Non payé</span>
    @endif
</td>
                            <td>{{ $payment->notes }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
          <div class="mt-3">
    <p><strong>💰 Total de tous les paiements :</strong> {{ number_format($totalAllPayments, 2, ',', ' ') }} DH</p>
    <p><strong>✅ Total payé :</strong> {{ number_format($totalPaid, 2, ',', ' ') }} DH</p>
    <p><strong>❌ Total non payé :</strong> {{ number_format($totalUnpaid, 2, ',', ' ') }} DH</p>
</div>

        @else
            <p>Aucun paiement trouvé.</p>
        @endif
    </section>
    <hr>
  <section class="text-end">
    <h5 class="section-title">Total Final</h5>
    <p><strong>Total chambre :</strong> {{ number_format($totalRoomPrice, 2, ',', ' ') }} DH</p>
    <p><strong>💰 Total de tous les paiements :</strong> {{ number_format($totalAllPayments, 2, ',', ' ') }} DH</p>
    <p><strong>✅ Total payé :</strong> {{ number_format($totalPaid, 2, ',', ' ') }} DH</p>

    <p><strong>Total non payé :</strong>
        <span class="{{ $totalUnpaid > 0 ? 'text-danger' : 'text-success' }}">
            {{ number_format($totalUnpaid, 2, ',', ' ') }} DH
        </span>
    </p>
</section>



</div>

<footer>
    &copy; {{ date('Y') }} Votre Hôtel - Tous droits réservés
</footer>

</body>
</html>
