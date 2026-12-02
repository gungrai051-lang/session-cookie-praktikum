# Praktikum Session dan Cookie (PHP)

Proyek ini merupakan implementasi latihan dari materi **Session dan Cookie**. Dibuat dengan PHP 8+ dan SQLite (PDO), tanpa framework.

## Fitur dan pemetaan latihan

| Materi/Latihan | Implementasi |
|---|---|
| Latihan 1 – Temukan cookie session | Buka aplikasi, tekan F12 → Application/Storage → Cookies → `PHPSESSID`. Catat nilai dan Expires dari browser yang digunakan. Nilai cookie berbeda pada setiap perangkat/session, jadi tidak ditetapkan di source code. |
| Latihan 1 – Klasifikasi data | Tema gelap: cookie; keranjang: session untuk tamu dan dapat dipindah ke database bila ingin persisten; password: database dalam bentuk hash; jumlah kunjungan: session; role: session yang sumbernya dari database. |
| Latihan 1 – Keranjang tamu | Session cookie mengidentifikasi session. Saat browser ditutup session dapat berakhir; setelah login keranjang pada proyek ini masih berbasis session. Agar bertahan lintas perangkat/kunjungan, implementasi lanjutan harus menyimpan cart ke database berdasarkan user ID. |
| Latihan 2 – Counter kunjungan | `counter.php` memakai `$_SESSION` dan tombol reset. |
| Latihan 2 – Keranjang belanja | `cart.php` memakai `$_SESSION['cart']`, array ID produk dan jumlah, serta menghitung total harga. |
| Latihan 2 – Flash message | `$_SESSION['flash']` ditampilkan satu kali melalui `flashMessage()` lalu dihapus. |
| Latihan 3 – Pilihan tema | `theme.php`, cookie 30 hari, tampilan berubah pada halaman lain, tombol reset. |
| Latihan 3 – Sapaan pengunjung | `visitor.php`, cookie nama dan `htmlspecialchars` melalui helper `e()`. |
| Latihan 3 – Banner persetujuan | `consent.php`, banner muncul bila cookie belum ada; tombol Setuju menyimpan cookie satu tahun. |
| Latihan 4 – Manipulasi DevTools | Ubah atau hapus `PHPSESSID` di DevTools. ID yang tidak cocok biasanya membuat session baru/tidak terautentikasi; hapus cookie membuat browser tidak mengirim ID session lama. Jangan mengubah cookie milik situs lain. |
| Latihan 4 – Idle timeout | `bootstrap.php` mengakhiri session setelah 120 detik tidak aktif dan mengarahkan ke login dengan pesan. |
| Latihan 4 – Fingerprint User-Agent | `bootstrap.php` menyimpan hash User-Agent dan membandingkan pada request. Ini hanya pemeriksaan tambahan, bukan identitas yang kuat. |
| Latihan 5 – Audit keamanan | Penjelasan celah dan perbaikan tersedia di bagian “Audit keamanan” di bawah. |
| RBAC | `admin.php`, `editor.php`, `crud.php` dan `auth.php` membatasi akses berdasarkan role. Viewer hanya dapat membuka beranda. |
| Counter login cookie | Setelah login, cookie `login_count` bertambah dan berlaku 30 hari. Database juga menyimpan jumlah login per akun agar dapat dibandingkan. |
| Tugas mandiri | Aplikasi CRUD dilengkapi login, role, session regenerate, timeout, dan logout. |

## Menjalankan aplikasi

1. Install PHP 8 atau lebih baru dengan ekstensi `pdo_sqlite` aktif. XAMPP/Laragon dapat digunakan.
2. Salin folder proyek ke folder web server, misalnya `C:\laragon\www\session-cookie-praktikum`.
3. Jalankan Apache/Nginx melalui Laragon/XAMPP.
4. Buka `http://localhost/session-cookie-praktikum/`.
5. Database SQLite dan akun demo dibuat otomatis saat aplikasi pertama kali dibuka.

### Akun demo

| Username | Password | Role |
|---|---|---|
| admin | admin123 | admin |
| editor | editor123 | editor |
| viewer | viewer123 | viewer |

Ganti seluruh password demo sebelum aplikasi dipakai di lingkungan nyata. Untuk HTTPS, atribut `Secure` akan aktif otomatis. Pada localhost HTTP, `Secure` nonaktif agar cookie dapat diuji.

## Pengujian RBAC

- Login `admin`: dapat membuka `admin.php`, `editor.php`, dan CRUD; dapat menambah dan menghapus data.
- Login `editor`: dapat membuka `editor.php` dan CRUD; dapat menambah tetapi tidak menghapus data.
- Login `viewer`: hanya dapat melihat beranda; halaman admin/editor/CRUD akan menolak akses.

## Latihan 1 – Catatan observasi browser

Hasil nama cookie session umumnya `PHPSESSID`. Nilai dan waktu Expires harus dicatat langsung dari browser masing-masing karena dibuat secara acak dan berbeda untuk setiap session. Contoh format laporan:

- Nama cookie: PHPSESSID
- Value: (salin dari DevTools saat aplikasi dijalankan)
- Expires: Session
- Path: /
- HttpOnly: aktif
- Secure: aktif bila situs dibuka melalui HTTPS
- SameSite: Lax

## Latihan 4 – Pembahasan eksperimen

- Mengganti nilai PHPSESSID dengan ID yang tidak valid membuat server tidak menemukan data login yang sesuai sehingga pengguna diperlakukan sebagai session baru/belum login.
- Menghapus PHPSESSID membuat browser berhenti mengirim ID session sebelumnya. Ketika halaman dibuka kembali, server membuat session baru.
- Idle timeout dihitung dari aktivitas terakhir, bukan dari waktu login. Setelah lebih dari 120 detik tanpa request, pengguna diarahkan kembali ke login.
- Fingerprint User-Agent memiliki kelemahan: beberapa pengguna dapat memiliki User-Agent sama, browser dapat memperbarui nilainya, dan nilai tersebut dapat dipalsukan. Karena itu fingerprint bukan pengganti autentikasi atau session ID yang aman.

## Latihan 5 – Audit keamanan

| Celah pada contoh rentan | Ancaman | Perbaikan pada proyek |
|---|---|---|
| Username/password ditulis langsung di kode | Kredensial mudah diketahui dan sulit dikelola | Data akun disimpan di tabel `users`. |
| Password dibandingkan sebagai plaintext | Jika database bocor, password langsung terbaca | `password_hash()` dan `password_verify()`. |
| Tidak memvalidasi keberadaan input POST | Undefined index dan input tidak sesuai | Menggunakan `??`, `trim()`, dan validasi. |
| Tidak mengganti session ID setelah login | Session fixation | `session_regenerate_id(true)` setelah autentikasi berhasil. |
| Role disimpan dalam cookie | Pengguna dapat mengubah nilai role di browser | Role diambil dari database dan disimpan di `$_SESSION`. |
| Cookie tidak diberi atribut keamanan | Risiko akses JavaScript/penyadapan pada koneksi tidak aman | HttpOnly, Secure pada HTTPS, dan SameSite. |
| Data GET langsung ditampilkan | Cross-Site Scripting (XSS) | Output di-escape dengan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. |

## Catatan batasan dan keamanan

- Cookie `login_count` hanya demonstrasi sesuai latihan. Pengguna dapat mengubah/menghapus cookie sehingga bukan sumber hitungan yang tepercaya. Jumlah di database lebih akurat per akun.
- Keranjang pada latihan ini disimpan di session, bukan disinkronkan ke database setelah login. Persistensi keranjang lintas kunjungan memerlukan tabel cart yang terhubung ke user.
- Fitur Remember Me dengan token selector/validator dan hash di database dijelaskan di materi, tetapi tidak diaktifkan sebagai autentikasi otomatis pada proyek demo ini.
- Gunakan HTTPS, password unik, pembatasan percobaan login, CSRF token pada form yang mengubah data, serta konfigurasi server yang benar sebelum deployment.
