<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $bookedRooms = Room::where('status', 'occupied')->count();
        $occupiedRooms = $bookedRooms;
        $totalCustomers = Customer::count();
        $totalBookings = Booking::count();
        $totalRevenue = Payment::where('status', Payment::STATUS_PAID)->sum('amount');

        $monthlyBookings = Booking::select(
            DB::raw('DATE_FORMAT(check_in, "%Y-%m") as month'),
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyBookingLabels = $monthlyBookings->pluck('month')->map(function ($month) {
            return Carbon::createFromFormat('Y-m', $month)->format('M Y');
        })->values();
        $monthlyBookingCounts = $monthlyBookings->pluck('total')->values();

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

        $occupancyRate = $totalRooms > 0
            ? round(($bookedRooms / $totalRooms) * 100, 1)
            : 0;

        $monthlyBookings = [
            'labels' => $monthlyBookingLabels,
            'counts' => $monthlyBookingCounts,
        ];

        $monthlyRevenue = [
            'labels' => $monthlyRevenueLabels,
            'totals' => $monthlyRevenueAmounts,
        ];

        return view('admin.dashboard', compact(
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'bookedRooms',
            'totalCustomers',
            'totalBookings',
            'totalRevenue',
            'monthlyBookings',
            'monthlyRevenue',
            'occupancyRate'
        ));
    }
}
