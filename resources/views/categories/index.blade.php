<x-layout title="Manajemen Kategori | KelolaIn">
    <div class="dashboard-page category-page">
        <div class="dashboard-topbar">
            <div><p class="eyebrow">Kategori transaksi</p><h1>Manajemen kategori.</h1><p class="page-lead">Kelola kategori pemasukan dan pengeluaran untuk pengelompokan transaksi yang terstruktur. Tambahkan kategori baru, sunting nama, atau hapus yang tidak terpakai. Kategori default sudah disediakan untuk memulai dengan cepat.</p></div>
            <a class="secondary-action" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
        </div>

        @if (session('status'))
            <div class="status-box" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="error-box" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <section class="panel category-form-panel">
            <div class="panel-heading"><div><span class="panel-label">Tambah baru</span><h2>Kategori baru</h2></div></div>
            <form class="category-form" method="post" action="{{ route('categories.store') }}">
                @csrf
                <label><span>Nama kategori</span><input type="text" name="nama_kategori" max="50" value="{{ old('nama_kategori') }}" placeholder="Contoh: Belanja bulanan" required></label>
                <label><span>Jenis</span><select name="jenis" required><option value="">Pilih jenis</option><option value="pemasukan" {{ old('jenis') === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option><option value="pengeluaran" {{ old('jenis') === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option></select></label>
                <button class="primary-action" type="submit">Tambah kategori</button>
            </form>
        </section>

        <section class="panel category-table-panel">
            <div class="panel-heading"><div><span class="panel-label">Daftar</span><h2>Semua kategori</h2></div></div>
            @if ($categories->isEmpty())
                <div class="empty-panel transaction-empty"><div class="empty-icon" aria-hidden="true">＋</div><div><strong>Belum ada kategori.</strong><p>Tambahkan kategori pertama menggunakan formulir di atas.</p></div></div>
            @else
                <div class="transaction-table-wrap"><table class="transaction-table"><thead><tr><th>Nama</th><th>Jenis</th><th>Digunakan</th><th><span class="sr-only">Aksi</span></th></tr></thead><tbody>@foreach ($categories as $category)<tr><td><strong>{{ $category->nama_kategori }}</strong></td><td><span class="type-label type-{{ $category->jenis }}">{{ ucfirst($category->jenis) }}</span></td><td>{{ $category->transactions_count ?? $category->transactions()->count() }} transaksi</td><td class="action-cell"><div class="action-group"><a class="edit-action" href="{{ route('categories.edit', $category) }}">Edit</a><form method="post" action="{{ route('categories.destroy', $category) }}">@csrf @method('DELETE')<button class="delete-action" type="submit">Hapus</button></form></div></td></tr>@endforeach</tbody></table></div><div class="pagination-wrap">{{ $categories->links() }}</div>
            @endif
        </section>
    </div>
</x-layout>