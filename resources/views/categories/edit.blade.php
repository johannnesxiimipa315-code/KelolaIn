<x-layout title="Edit Kategori | KelolaIn">
    <div class="dashboard-page category-page">
        <div class="dashboard-topbar">
            <div><p class="eyebrow">Kategori transaksi</p><h1>Edit kategori.</h1><p class="page-lead">Perbarui nama dan jenis kategori yang dipilih untuk menjaga konsistensi pencatatan. Perubahan nama akan berlaku pada seluruh transaksi terkait. Kategori yang memiliki transaksi tidak dapat dihapus.</p></div>
            <a class="secondary-action" href="{{ route('categories.index') }}">Kembali ke daftar</a>
        </div>

        @if ($errors->any())
            <div class="error-box" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <section class="panel category-form-panel">
            <div class="panel-heading"><div><span class="panel-label">Catatan</span><h2>Edit kategori</h2></div></div>
            <form class="category-form" method="post" action="{{ route('categories.update', $category) }}">
                @csrf
                @method('PUT')
                <label><span>Nama kategori</span><input type="text" name="nama_kategori" max="50" value="{{ $category->nama_kategori }}" placeholder="Contoh: Belanja bulanan" required></label>
                <label><span>Jenis</span><select name="jenis" required><option value="pemasukan" {{ $category->jenis === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option><option value="pengeluaran" {{ $category->jenis === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option></select></label>
                <button class="primary-action" type="submit">Simpan perubahan</button>
            </form>
        </section>
    </div>
</x-layout>