<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;

class DashboardController extends Controller
{
    public function index()
    {
        $monthYear = date('Y-m');

        $totalRooms     = Room::count();
        $emptyRooms     = Room::where('status', 'kosong')->count();
        $occupiedRooms  = Room::where('status', 'terisi')->count();
        $activeTenants  = Tenant::where('is_active', true)->count();

        $incomeThisMonth  = Payment::where('month_year', $monthYear)->where('status', 'lunas')->sum('amount');
        $unpaidThisMonth  = Payment::where('month_year', $monthYear)->where('status', 'belum_bayar')->sum('amount');
        $expenseThisMonth = Expense::where('expense_date', 'like', $monthYear . '%')->sum('amount');
        $netProfit        = $incomeThisMonth - $expenseThisMonth;

        $unpaidPayments = Payment::with('tenant.room')
            ->where('month_year', $monthYear)
            ->where('status', 'belum_bayar')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'monthYear',
            'totalRooms',
            'emptyRooms',
            'occupiedRooms',
            'activeTenants',
            'incomeThisMonth',
            'unpaidThisMonth',
            'expenseThisMonth',
            'netProfit',
            'unpaidPayments'
        ));
    }
}