<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $month = $request->integer('month', now()->month);
        $year = $request->integer('year', now()->year);
        $categoryId = $request->filled('kategori_id') ? $request->integer('kategori_id') : null;

        $query = $request->user()->transactions()->with('category')
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month);

        if ($categoryId) {
            $query->where('kategori_id', $categoryId);
        }

        $transactions = $query->latest('tanggal')
            ->latest('id_transaksi')
            ->paginate(12)
            ->withQueryString();

        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => Category::orderBy('jenis')->orderBy('nama_kategori')->get(),
            'month' => $month,
            'year' => $year,
            'selectedCategoryId' => $categoryId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kategori_id' => ['required', 'exists:categories,id_kategori'],
            'jumlah' => ['required', 'numeric', 'min:1', 'max:9999999999.99'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $request->user()->transactions()->create($data);

        return back()->with('status', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => Category::orderBy('jenis')->orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'kategori_id' => ['required', 'exists:categories,id_kategori'],
            'jumlah' => ['required', 'numeric', 'min:1', 'max:9999999999.99'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $transaction->update($data);

        return redirect()->route('transactions.index', [
            'month' => $request->integer('month', $transaction->tanggal->month),
            'year' => $request->integer('year', $transaction->tanggal->year),
        ])->with('status', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);
        $transaction->delete();

        return back()->with('status', 'Transaksi berhasil dihapus.');
    }
}
