<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $category = Category::find($data['kategori_id']);

        if ($category->jenis === 'pengeluaran') {
            $saldo = DB::table('transactions')
                ->join('categories', 'transactions.kategori_id', '=', 'categories.id_kategori')
                ->where('transactions.user_id', $request->user()->id)
                ->selectRaw('COALESCE(SUM(CASE WHEN categories.jenis = "pemasukan" THEN transactions.jumlah ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN categories.jenis = "pengeluaran" THEN transactions.jumlah ELSE 0 END), 0) as saldo')
                ->value('saldo');

            if ((float) $data['jumlah'] > (float) $saldo) {
                return back()->withErrors(['jumlah' => 'Saldo tidak mencukupi. Saldo saat ini: Rp '.number_format((float) $saldo, 0, ',', '.').'.'])->withInput();
            }
        }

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

        $newCategory = Category::find($data['kategori_id']);

        if ($newCategory->jenis === 'pengeluaran') {
            $saldo = DB::table('transactions')
                ->join('categories', 'transactions.kategori_id', '=', 'categories.id_kategori')
                ->where('transactions.user_id', $request->user()->id)
                ->where('transactions.id_transaksi', '!=', $transaction->id_transaksi)
                ->selectRaw('COALESCE(SUM(CASE WHEN categories.jenis = "pemasukan" THEN transactions.jumlah ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN categories.jenis = "pengeluaran" THEN transactions.jumlah ELSE 0 END), 0) as saldo')
                ->value('saldo');

            if ((float) $data['jumlah'] > (float) $saldo) {
                return back()->withErrors(['jumlah' => 'Saldo tidak mencukupi. Saldo saat ini: Rp '.number_format((float) $saldo, 0, ',', '.').'.'])->withInput();
            }
        }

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
