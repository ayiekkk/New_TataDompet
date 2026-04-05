<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // ====================
        // SALDO
        // ====================
        $income = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->sum('amount');

        $expense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $income - $expense;

        // ====================
        // BULANAN
        // ====================
        $monthlyIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereMonth('date', now()->month)
            ->sum('amount');

        $monthlyExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereMonth('date', now()->month)
            ->sum('amount');

        // ====================
        // CHART DATA (PER BULAN)
        // ====================
        $data = Transaction::select(
            DB::raw('MONTH(date) as month'),
            DB::raw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income"),
            DB::raw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense")
        )
            ->where('user_id', $userId)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // isi semua bulan biar tidak bolong
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $incomeData = array_fill(0, 12, 0);
        $expenseData = array_fill(0, 12, 0);

        foreach ($data as $item) {
            $index = $item->month - 1;
            $incomeData[$index] = $item->income;
            $expenseData[$index] = $item->expense;
        }

        // ====================
        // PIE CHART EXPENSE PER CATEGORY
        // ====================
        $expenseByCategory = Transaction::select(
            'categories.name',
            DB::raw('SUM(transactions.amount) as total')
        )
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->where('transactions.user_id', $userId)
            ->where('transactions.type', 'expense')
            ->whereYear('transactions.date', now()->year) // penting!
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        // hitung total semua expense
        $totalExpense = $expenseByCategory->sum('total');

        // format ke persen
        $pieLabels = [];
        $pieData = [];

        foreach ($expenseByCategory as $item) {
            $pieLabels[] = $item->name;
            $percentage = $totalExpense > 0
                ? round(($item->total / $totalExpense) * 100, 2)
                : 0;
            $pieData[] = $percentage;
        }

        return view('dashboard.index', compact(
            'balance',
            'monthlyIncome',
            'monthlyExpense',
            'labels',
            'incomeData',
            'expenseData',
            'pieLabels',
            'pieData'
        ));
    }
}
