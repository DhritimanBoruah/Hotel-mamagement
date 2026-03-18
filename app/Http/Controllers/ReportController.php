<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['room', 'customer'])
            ->orderByDesc('check_in')
            ->paginate(15);

        $totalRevenue = Payment::where('status', Payment::STATUS_PAID)->sum('amount');
        $monthlyRevenue = Payment::where('status', Payment::STATUS_PAID)
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyRevenueLabels = $monthlyRevenue->pluck('month')->map(function ($month) {
            return Carbon::createFromFormat('Y-m', $month)->format('M Y');
        })->values();
        $monthlyRevenueAmounts = $monthlyRevenue->pluck('total')->values();

        return view('admin.reports', compact(
            'bookings',
            'totalRevenue',
            'monthlyRevenueLabels',
            'monthlyRevenueAmounts'
        ));
    }
}
