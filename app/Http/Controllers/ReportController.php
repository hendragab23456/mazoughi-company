<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $query = Transaction::where('status', 'approved');

        if (!empty($from)) {
            $query->whereDate('transaction_date', '>=', $from);
        }

        if (!empty($to)) {
            $query->whereDate('transaction_date', '<=', $to);
        }

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $expenseTypes = [
            'expense',
            'worker_payment',
            'advance',
            'material_purchase',
            'transport',
        ];

        $totalIncome = $transactions
            ->where('type', 'income')
            ->sum('amount');

        $totalExpenses = $transactions
            ->whereIn('type', $expenseTypes)
            ->sum('amount');

        $cashIncome = $transactions
            ->where('account_type', 'cash')
            ->where('type', 'income')
            ->sum('amount');

        $cashExpenses = $transactions
            ->where('account_type', 'cash')
            ->whereIn('type', $expenseTypes)
            ->sum('amount');

        $cashBalance = $cashIncome - $cashExpenses;

        $bankIncome = $transactions
            ->where('account_type', 'bank')
            ->where('type', 'income')
            ->sum('amount');

        $bankExpenses = $transactions
            ->where('account_type', 'bank')
            ->whereIn('type', $expenseTypes)
            ->sum('amount');

        $bankBalance = $bankIncome - $bankExpenses;

        $netProfit = $totalIncome - $totalExpenses;

        return view('reports.index', compact(
            'transactions',
            'totalIncome',
            'totalExpenses',
            'cashBalance',
            'bankBalance',
            'netProfit',
            'from',
            'to'
        ));
    }
}