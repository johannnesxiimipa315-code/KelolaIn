<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('jenis')->orderBy('nama_kategori')->paginate(15);

        return view('categories.index', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', 'unique:categories,nama_kategori,NULL,id_kategori,jenis,' . $request->jenis],
            'jenis' => ['required', 'in:pemasukan,pengeluaran'],
        ]);

        Category::create($data);

        return back()->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', ['category' => $category]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50'],
            'jenis' => ['required', 'in:pemasukan,pengeluaran'],
        ]);

        // Check if another category with same name and type exists
        $exists = Category::where('nama_kategori', $data['nama_kategori'])
            ->where('jenis', $data['jenis'])
            ->where('id_kategori', '!=', $category->id_kategori)
            ->exists();

        if ($exists) {
            return back()->withErrors(['nama_kategori' => 'Kategori dengan nama dan jenis yang sama sudah ada.'])->withInput();
        }

        $category->update($data);

        return redirect()->route('categories.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // Check if category is used in transactions
        if ($category->transactions()->exists()) {
            return back()->withErrors(['kategori' => 'Kategori tidak bisa dihapus karena sudah digunakan dalam transaksi.']);
        }

        $category->delete();

        return back()->with('status', 'Kategori berhasil dihapus.');
    }
}