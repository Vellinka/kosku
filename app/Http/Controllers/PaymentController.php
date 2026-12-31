<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        // Filter berdasarkan bulan (default bulan ini, format: YYYY-MM)
        $monthYear = $request->input('month_year', date('Y-m'));

        $payments = Payment::with('tenant.room')
            ->where('month_year', $monthYear)
            ->latest()
            ->get();

        $totalLunas = $payments->where('status', 'lunas')->sum('amount');
        $totalBelum = $payments->where('status', 'belum_bayar')->sum('amount');

        return view('payments.index', compact('payments', 'monthYear', 'totalLunas', 'totalBelum'));
    }

    // Generate tagihan otomatis untuk semua penghuni aktif di bulan yang dipilih
    public function generate(Request $request)
    {
        $monthYear = $request->input('month_year', date('Y-m'));
        $tenants = Tenant::with('room')->where('is_active', true)->get();

        $created = 0;
        foreach ($tenants as $tenant) {
            $exists = Payment::where('tenant_id', $tenant->id)
                ->where('month_year', $monthYear)
                ->exists();

            if (!$exists) {
                Payment::create([
                    'tenant_id'  => $tenant->id,
                    'month_year' => $monthYear,
                    'amount'     => $tenant->room->price,
                    'status'     => 'belum_bayar',
                ]);
                $created++;
            }
        }

        return redirect()->route('payments.index', ['month_year' => $monthYear])
            ->with('success', "Berhasil membuat $created tagihan baru untuk bulan $monthYear!");
    }

    // Tandai tagihan sebagai lunas
    public function markAsPaid(Payment $payment)
    {
        $payment->update([
            'status'  => 'lunas',
            'paid_at' => now()->toDateString(),
        ]);

        return back()->with('success', "Pembayaran kamar {$payment->tenant->room->room_number} ({$payment->tenant->name}) telah ditandai LUNAS!");
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return back()->with('success', 'Data tagihan berhasil dihapus.');
    }
}