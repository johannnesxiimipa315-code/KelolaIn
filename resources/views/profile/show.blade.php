<x-layout title="Profil | KelolaIn">
    <div class="dashboard-page profile-page">
        <div class="dashboard-topbar">
            <div><p class="eyebrow">Pengaturan akun</p><h1>Profil.</h1><p class="page-lead">Kelola informasi akun dan keamanan akses Anda di satu halaman. Perbarui nama tampilan dan alamat email yang terdaftar. Ganti kata sandi secara berkala untuk menjaga keamanan data keuangan.</p></div>
            <a class="secondary-action" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
        </div>

        @if (session('status'))
            <div class="status-box" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="error-box" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <section class="panel profile-form-panel">
            <div class="panel-heading"><div><span class="panel-label">Informasi akun</span><h2>Detail profil</h2></div></div>
            <form class="profile-form" method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <label><span>Nama</span><input type="text" name="nama" value="{{ $user->nama }}" max="100" required></label>
                <label><span>Email</span><input type="email" name="email" value="{{ $user->email }}" max="150" required></label>
                <button class="primary-action" type="submit">Simpan perubahan</button>
            </form>
        </section>

        <section class="panel profile-password-panel">
            <div class="panel-heading"><div><span class="panel-label">Keamanan</span><h2>Ubah password</h2></div></div>
            <form class="profile-form" method="post" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')
                <label><span>Password saat ini</span><input type="password" name="current_password" required></label>
                <label><span>Password baru</span><input type="password" name="password" min="8" required></label>
                <label><span>Konfirmasi password baru</span><input type="password" name="password_confirmation" min="8" required></label>
                <button class="primary-action" type="submit">Ubah password</button>
            </form>
        </section>

        
    </div>
</x-layout>