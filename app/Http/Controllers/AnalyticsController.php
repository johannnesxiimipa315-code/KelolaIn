<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $month = max(1, min(12, $request->integer('month', now()->month)));
        $year = $request->integer('year', now()->year);
        $user = $request->user();
        $periodTransactions = $user->transactions()
            ->with('category')
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month);

        $income = (clone $periodTransactions)->whereHas('category', fn ($query) => $query->where('jenis', 'pemasukan'))->sum('jumlah');
        $expense = (clone $periodTransactions)->whereHas('category', fn ($query) => $query->where('jenis', 'pengeluaran'))->sum('jumlah');

        $monthly = collect(range(1, 12))->map(function (int $monthNumber) use ($user, $year) {
            $query = $user->transactions()->whereYear('tanggal', $year)->whereMonth('tanggal', $monthNumber);
            return [
                'label' => now()->create($year, $monthNumber, 1)->translatedFormat('M'),
                'income' => (clone $query)->whereHas('category', fn ($category) => $category->where('jenis', 'pemasukan'))->sum('jumlah'),
                'expense' => (clone $query)->whereHas('category', fn ($category) => $category->where('jenis', 'pengeluaran'))->sum('jumlah'),
            ];
        });

        $expenseByCategory = (clone $periodTransactions)
            ->whereHas('category', fn ($query) => $query->where('jenis', 'pengeluaran'))
            ->get()
            ->groupBy('kategori_id')
            ->map(fn ($items) => ['name' => $items->first()->category->nama_kategori, 'total' => $items->sum('jumlah'), 'jenis' => 'pengeluaran'])
            ->sortByDesc('total')
            ->values();
        $incomeByCategory = (clone $periodTransactions)
            ->whereHas('category', fn ($query) => $query->where('jenis', 'pemasukan'))
            ->get()
            ->groupBy('kategori_id')
            ->map(fn ($items) => ['name' => $items->first()->category->nama_kategori, 'total' => $items->sum('jumlah'), 'jenis' => 'pemasukan'])
            ->sortByDesc('total')
            ->values();

        // Combined categories for single donut chart
        $allCategories = $incomeByCategory->concat($expenseByCategory)->sortByDesc('total')->values();
        $totalAll = $allCategories->sum('total');

        // Build conic-gradient string for donut chart (BCA-style)
        $donutSlices = '';
        if ($totalAll > 0) {
            $stops = [];
            $sum = 0;
            foreach ($allCategories->take(8) as $index => $category) {
                $pct = ($category['total'] / $totalAll) * 100;
                $color = $category['jenis'] === 'pemasukan'
                    ? ($index === 0 ? '#2764e8' : ($index === 1 ? '#79a8f5' : ($index === 2 ? '#b8cff6' : '#e8eef8')))
                    : ($index === 0 ? '#16866d' : ($index === 1 ? '#34a853' : ($index === 2 ? '#66bb6a' : '#a5d6a7')));
                $stops[] = "{$color} {$sum}% " . ($sum + $pct) . '%';
                $sum += $pct;
            }
            $donutSlices = implode(', ', $stops);
        }

        return view('analytics', compact(
            'month', 'year', 'income', 'expense',
            'monthly', 'expenseByCategory', 'incomeByCategory',
            'allCategories', 'totalAll', 'donutSlices'
        ));
    }
}