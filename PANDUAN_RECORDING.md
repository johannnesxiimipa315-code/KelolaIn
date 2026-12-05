# Panduan Recording Presentasi KelolaUang

## Spesifikasi Recording
- **Durasi maksimal:** 10 menit
- **Face cam:** WAJIB (pembicara terlihat saat menjelaskan)
- **Audio & video:** jelas dan baik
- **Bahasa:** Indonesia

---

## 1. Tech Stack
| Komponen | Teknologi | Keterangan |
|----------|-----------|------------|
| Framework | Laravel 12.x | PHP framework backend |
| Bahasa | PHP 8.2+ | Backend logic |
| Frontend | Blade + Tailwind CSS 4 | UI responsive |
| Build asset | Vite 7 | Kompilasi CSS/JS |
| Database | MySQL / MariaDB | Port 3306 (lokal), 3309 (produksi) |
| HTTP Client | Axios | Request AJAX |
| Testing | PHPUnit | 17 test case |
| Deployment | Wasmer | kelolain.wasmer.app (PHP 8.3, Node 24) |
| Web server lokal | `php artisan serve` | http://127.0.0.1:8001 |

---

## 2. Fitur Utama
1. **Autentikasi** — Login, Register, Logout (middleware guest/auth)
2. **Dashboard** — Ringkasan saldo, total pemasukan & pengeluaran, grafik kosong-state
3. **Transaksi (CRUD)** — Tambah, lihat, edit, hapus transaksi pemasukan/pengeluaran
4. **Kategori (CRUD)** — Kelola kategori transaksi
5. **Analitik** — Donat chart gabungan pemasukan + pengeluaran (conic-gradient)
6. **Profil** — Lihat & update data profil, ganti password
7. **Responsive** — Tampilan nyaman di desktop & mobile
8. **Deployment** — Di-deploy ke Wasmer (kelolain.wasmer.app) dengan migration otomatis

---

## 3. Halaman & Route
| Route | Method | Fungsi |
|-------|--------|--------|
| `/` | GET | Welcome / redirect ke dashboard kalau sudah login |
| `/login` | GET/POST | Halaman login |
| `/register` | GET/POST | Halaman daftar akun |
| `/dashboard` | GET | Ringkasan keuangan |
| `/transaksi` | GET | Daftar transaksi |
| `/transaksi` | POST | Simpan transaksi baru |
| `/transaksi/{id}/edit` | GET | Form edit transaksi |
| `/transaksi/{id}` | PUT/DELETE | Update / hapus transaksi |
| `/kategori` | GET/POST | Daftar & simpan kategori |
| `/kategori/{id}/edit` | GET | Edit kategori |
| `/kategori/{id}` | PUT/DELETE | Update / hapus kategori |
| `/analitik` | GET | Grafik donat analitik |
| `/profil` | GET/PUT | Profil & update password |
| `/logout` | POST | Keluar dari akun |

---

## 4. Alur Demo (Direkomendasikan)
Waktu demo disarankan 5–6 menit dari total 10 menit.

1. **Buka halaman utama** (`http://127.0.0.1:8001` atau `https://kelolain.wasmer.app`)
2. **Register akun baru** → muncul halaman login
3. **Login** → diarahkan ke Dashboard, lihat ringkasan saldo
4. **Tambah kategori** (misal: Makanan, Transport, Gaji)
5. **Tambah transaksi pemasukan** → muncul di daftar & saldo bertambah
6. **Tambah transaksi pengeluaran** → saldo berkurang
7. **Edit transaksi** → ubah nominal/kategori
8. **Hapus transaksi** → data hilang dari daftar
9. **Buka Analitik** → donat chart pemasukan vs pengeluaran muncul
10. **Buka Profil** → update nama & ganti password
11. **Logout** → kembali ke halaman login

---

## 5. Naskah Presentasi (Total Maks 10 Menit)

### [0:00–1:00] Pengantar & Teknologi
- Salam & perkenalan diri (face cam nyala)
- Sebutkan nama aplikasi: **KelolaUang** — aplikasi pencatat keuangan pribadi
- Sebutkan tujuan: membantu pengguna mencatat pemasukan dan pengeluaran harian
- Teknologi: Laravel 12, PHP 8.2, MySQL, Tailwind CSS, Vite, di-deploy ke Wasmer

### [1:00–2:30] Fitur-fitur Utama
- Sebutkan fitur satu per sambil menunjukkan layar (screen share)
- Autentikasi, dashboard, transaksi CRUD, kategori CRUD, analitik donat chart, profil

### [2:30–7:30] Demo Langsung (Screen Share + Face Cam)
- Ikuti alur demo di bagian 4 di atas
- Bicarakan sambil menklik: "Saya mencoba menambahkan kategori Makanan..."
- Sertakan komentar singkat di setiap fitur, jangan hanya diam saat klik

### [7:30–9:00] Kelebihan & Deployment
- Responsive di mobile
- Analitik visual dengan donat chart
- Sudah di-deploy produksi di `kelolain.wasmer.app`
- CI/CD otomatis via Wasmer setelah push ke GitHub

### [9:00–10:00] Penutup
- Ringkasan singkat aplikasi dan manfaatnya
- Terima kasih & ajak pertanyaan (jika ada)

---

## 6. Tips Kualitas Suara & Video
- **Face cam:** Posisikan kamera sejajar mata, cahaya hadap ke wajah (hindari bayangan di belakang)
- **Audio:** Gunakan headset/mikrofon external, rekam di ruangan tenang, hindari berisik
- **Resolusi:** Minimal 1080p (1920x1080), 30 fps ke atas
- **Layar:** Gunakan screen share yang jelas, perbesar font browser jika perlu
- **Cek ulang:** Rekam tes 30 detik dulu, putar kembali untuk cek suara & gambar

---

## 7. Checklist Sebelum Record
- [ ] Face cam terpasang & wajah terlihat jelas
- [ ] Mikrofon berfungsi, suara tidak pecah
- [ ] Layar siap dibagikan (screen share)
- [ ] Browser sudah dibuka ke `http://127.0.0.1:8001` atau `https://kelolain.wasmer.app`
- [ ] Akun demo sudah siap (atau siap register baru saat recording)
- [ ] Notifikasi chat/email dimatikan agar tidak muncul saat record
- [ ] Waktu dilacak agar tidak melebihi 10 menit

---

## 8. Info Deployment (Bila Ditanya)
- Produksi: `https://kelolain.wasmer.app`
- Region: `fr-roub1`, tier Hobby
- Build: `composer install --no-dev --optimize-autoloader && npm install && npm run build`
- Start: `php -S 0.0.0.0:8080 -t public`
- After deploy: `php artisan migrate`
- Env: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://kelolain.wasmer.app`
