<x-layout title="Edit Transaksi | KelolaIn">
    <div class="dashboard-page transaction-page">
        <div class="dashboard-topbar">
            <div><p class="eyebrow">Catatan transaksi</p><h1>Edit transaksi.</h1><p class="page-lead">Perbarui informasi transaksi yang dipilih sesuai kebutuhan. Anda dapat mengubah kategori, jumlah, tanggal, dan keterangan. Perubahan akan langsung tercermin pada ringkasan dan analitik.</p></div>
            <a class="secondary-action" href="{{ route('transactions.index', ['month' => $transaction->tanggal->month, 'year' => $transaction->tanggal->year]) }}">Kembali ke daftar</a>
        </div>

        @if ($errors->any())
            <div class="error-box" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <section class="transaction-form-panel panel">
            <div class="panel-heading"><div><span class="panel-label">Catatan</span><h2>Edit transaksi</h2></div><span class="panel-period">Data tersimpan di akunmu</span></div>
            <form class="transaction-form" method="post" action="{{ route('transactions.update', $transaction) }}">
                @csrf
                @method('PUT')
                <label><span>Jenis dan kategori</span><select name="kategori_id" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id_kategori }}" {{ $category->id_kategori === $transaction->kategori_id ? 'selected' : '' }}>{{ ucfirst($category->jenis) }} · {{ $category->nama_kategori }}</option>@endforeach</select></label>
                <label><span>Jumlah</span><input type="number" name="jumlah" min="1" step="0.01" value="{{ $transaction->jumlah }}" placeholder="Contoh: 50000" required></label>
                <label><span>Tanggal</span><input type="date" name="tanggal" value="{{ $transaction->tanggal->format('Y-m-d') }}" required></label>
                <label class="wide-field"><span>Keterangan <small>(opsional)</small></span><input type="text" name="keterangan" value="{{ $transaction->keterangan }}" maxlength="255" placeholder="Contoh: Makan siang bersama teman"></label>
                <button class="primary-action" type="submit">Simpan perubahan</button>
            </form>
        </section>
    </div>
</x-layout>