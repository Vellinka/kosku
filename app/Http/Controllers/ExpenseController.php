<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $monthYear = $request->input('month_year', date('Y-m'));

        $expenses = Expense::where('expense_date', 'like', $monthYear . '%')
            ->latest('expense_date')
            ->get();

        $totalExpense = $expenses->sum('amount');

        return view('expenses.index', compact('expenses', 'monthYear', 'totalExpense'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'amount'       => 'required|integer|min:0',
            'expense_date' => 'required|date',
        ]);

        Expense::create($validated);

        return back()->with('success', 'Pengeluaran berhasil dicatat!');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}