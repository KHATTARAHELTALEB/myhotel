<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Payement;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    public function index()
    {
        // Get clients statistics
        $clientsToday = Client::whereDate('created_at', Carbon::today())->count();
        $clientsThisMonth = Client::whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->count();

        // Get payment statistics
        $paymentsToday = Payement::whereDate('payment_date', Carbon::today())
            ->where('status', 'paid')
            ->sum('amount');

        $paymentsThisMonth = Payement::whereYear('payment_date', Carbon::now()->year)
            ->whereMonth('payment_date', Carbon::now()->month)
            ->where('status', 'paid')
            ->sum('amount');

        // Get data for clients chart (last 7 days)
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartData[] = Client::whereDate('created_at', $date)->count();
        }

        // Get data for orders chart
        $orderChartLabels = ['En attente', 'Payé', 'Non payé'];
        $orderChartData = [
            Payement::where('status', 'pending')->count(),
            Payement::where('status', 'paid')->count(),
            Payement::where('status', 'unpaid')->count(),
        ];

        // Get data for payments chart (last 30 days)
        $paymentChartLabels = [];
        $paymentChartData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $paymentChartLabels[] = $date->format('d M');
            $paymentChartData[] = Payement::whereDate('payment_date', $date)
                ->where('status', 'paid')
                ->sum('amount');
        }

        return view('statistics', compact(
            'clientsToday',
            'clientsThisMonth',
            'paymentsToday',
            'paymentsThisMonth',
            'chartLabels',
            'chartData',
            'orderChartLabels',
            'orderChartData',
            'paymentChartLabels',
            'paymentChartData'
        ));
    }
}
