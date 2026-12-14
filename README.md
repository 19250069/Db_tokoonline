<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT). ----------
Berikut adalah penjelasan rinci dari setiap materi dan tugas yang telah dikerjakan dari **Minggu Ke-1** sampai **Minggu Ke-5** berdasarkan modul:

---

### 1. Minggu Ke-1: Instalasi & Dasar Framework Laravel
* **Tujuan:** Menyiapkan lingkungan pengembangan web berbasis Laravel 10 menggunakan PHP 8.1 dan web server lokal (Laragon/MySQL).
* **Konsep:**
  * Pengenalan konsep MVC (*Model-View-Controller*), Artisan CLI, dan konfigurasi environment (`.env`).
  * Menjalankan server aplikasi dengan perintah `php artisan serve`.

---

### 2. Minggu Ke-2: Mengenal Controller, Function, Route & View
Di minggu ini dipelajari bagaimana Laravel menangani sebuah alamat web (URL) melalui **Routing**, memproses logikanya di **Controller**, dan menampilkan hasilnya melalui template engine **Blade (View)**.

* **Alur & File yang Dibuat:**
  1. [`HelloWorldController.php`](file:///d:/Laragon/laragon/www/belajar_crud/app/Http/Controllers/HelloWorldController.php):
     * Method `index()`: Mengembalikan teks langsung `"Selamat Belajar Framework Laravel 10"`.
     * Method `ambilFile()`: Memanggil view template terpisah dengan `return view('ambilfile');`.
  2. [`ambilfile.blade.php`](file:///d:/Laragon/laragon/www/belajar_crud/resources/views/ambilfile.blade.php):
     * Berisi tag HTML heading `<h1>` sampai `<h6>` untuk memahami cara memanggil file view dari controller.
  3. [`HtmlController.php`](file:///d:/Laragon/laragon/www/belajar_crud/app/Http/Controllers/HtmlController.php) & [`getlorem.blade.php`](file:///d:/Laragon/laragon/www/belajar_crud/resources/views/v_html/getlorem.blade.php):
     * Mempelajari struktur folder view bersarang: folder `v_html/` dipanggil dengan notasi titik: `return view('v_html.getlorem');`.
     * Di dalam view ditampilkan contoh teks tebal (`<b>`), garis bawah (`<u>`), dan miring (`<i>`).
  4. **Studi Kasus Minggu 2:**
     * [`LatihanController.php`](file:///d:/Laragon/laragon/www/belajar_crud/app/Http/Controllers/LatihanController.php):
       * `getTabel()` $\rightarrow$ memanggil [`tabel.blade.php`](file:///d:/Laragon/laragon/www/belajar_crud/resources/views/v_latihan/tabel.blade.php) yang menampilkan tabel HTML data mahasiswa (kolom: No, NIM, Nama, Kelas).
       * `getForm()` $\rightarrow$ memanggil [`form.blade.php`](file:///d:/Laragon/laragon/www/belajar_crud/resources/views/v_latihan/form.blade.php) yang menampilkan formulir input mahasiswa (NIM, Nama Lengkap, Kelas, tombol Simpan).

---

### 3. Minggu Ke-3: Konfigurasi Basis Data, Migration, dan Seeders
Mempelajari pengelolaan struktur tabel basis data secara terprogram menggunakan **Migration** dan pengisian data awal menggunakan **Seeder**.

* **Alur & File yang Dibuat:**
  1. [`.env`](file:///d:/Laragon/laragon/www/belajar_crud/.env): Menghubungkan Laravel ke basis data MySQL (`db_tokoonline` / `db_crud`).
  2. **Migration:** [`create_anggota_table.php`](file:///d:/Laragon/laragon/www/belajar_crud/database/migrations/2026_10_05_040516_create_anggota_table.php):
     * Membuat skema tabel `anggota`: kolom `id` (bigint auto-increment), `nama` (string/varchar), `hp` (string maks 13 karakter), dan `timestamps` (`created_at`, `updated_at`).
  3. **Model Eloquent:** [`Anggota.php`](file:///d:/Laragon/laragon/www/belajar_crud/app/Models/Anggota.php):
     * Menghubungkan class PHP dengan tabel `anggota`.
     * Mengatur `protected $guarded = ['id'];` agar semua field selain `id` diizinkan untuk diisi secara massal (*mass assignment*).
  4. **Seeder:** [`DatabaseSeeder.php`](file:///d:/Laragon/laragon/www/belajar_crud/database/seeders/DatabaseSeeder.php):
     * Mengisi 3 record awal otomatis untuk anggota: `Sopian Aji`, `Husni Faqih`, dan `Rousyati`.

---

### 4. Minggu Ke-4: CRUD (Create, Read, Update, Delete)
Membangun operasi lengkap manipulasi data anggota menggunakan **Resource Controller** dan form HTML dengan validasi error.

* **Alur & File yang Dibuat:**
  1. [`AnggotaController.php`](file:///d:/Laragon/laragon/www/belajar_crud/app/Http/Controllers/AnggotaController.php):
     * **Read (`index`):** Mengambil semua data anggota dengan `Anggota::orderBy('id', 'desc')->get();` dan mengirimkannya ke view [`index.blade.php`](file:///d:/Laragon/laragon/www/belajar_crud/resources/views/v_anggota/index.blade.php).
     * **Create (`create` & `store`):** Menampilkan form [`create.blade.php`](file:///d:/Laragon/laragon/www/belajar_crud/resources/views/v_anggota/create.blade.php). Saat tombol Simpan ditekan, request divalidasi (`nama` wajib diisi & maks 255 karakter, `hp` wajib diisi & 10–13 karakter), lalu disimpan dengan `Anggota::create($validatedData);`.
     * **Update (`edit` & `update`):** Menampilkan form edit [`edit.blade.php`](file:///d:/Laragon/laragon/www/belajar_crud/resources/views/v_anggota/edit.blade.php) dengan data lama yang sudah terisi. Saat form disubmit (metode HTTP `PUT`), data diperbarui di database menggunakan `Anggota::where('id', $id)->update(...)`.
     * **Delete (`destroy`):** Mencari ID data dengan `Anggota::findOrFail($id)` lalu menghapusnya dengan `$anggota->delete()`.
  2. **Validasi & Invalid Feedback:**
     * Menggunakan directive Blade `@error('nama') ... @enderror` dan helper `old('nama')` agar jika ada isian yang salah atau kosong, nilai yang sudah diketik tidak hilang dan muncul pesan error merah di bawah input.
  3. **Routing Resource:**
     * `Route::resource('anggota', AnggotaController::class);` di [`routes/web.php`](file:///d:/Laragon/laragon/www/belajar_crud/routes/web.php) secara otomatis mendaftarkan 7 rute CRUD sekaligus (`GET /anggota`, `POST /anggota`, `GET /anggota/create`, `GET /anggota/{id}/edit`, `PUT /anggota/{id}`, `DELETE /anggota/{id}`).

---

### 5. Minggu Ke-5: Authenticate (Logika Login Manual) & Hak Akses
Membangun fitur autentikasi pengguna secara manual tanpa package tambahan (seperti Breeze/Jetstream) serta pembatasan hak akses berbasis peran (*role*).

* **Alur & File yang Dibuat:**
  1. **Migration User:** [`create_user_table.php`](file:///d:/Laragon/laragon/www/belajar_crud/database/migrations/2014_10_12_000000_create_user_table.php):
     * Membuat tabel `user` dengan kolom: `nama`, `email` (unique), `role` (`enum 0, 1, 2` di mana 0 = Admin, 1 = SuperAdmin, 2 = Customer), `status` (`boolean` 0 = Belum aktif, 1 = Aktif), `password`, `hp`, `foto`.
  2. **Model User:** [`User.php`](file:///d:/Laragon/laragon/www/belajar_crud/app/Models/User.php):
     * Menggunakan trait `Authenticatable`, enkripsi password (`'password' => 'hashed'`), dan menyembunyikan password saat serialisasi data.
  3. **Seeder Akun:**
     * Menambahkan user awal ke database melalui [`DatabaseSeeder.php`](file:///d:/Laragon/laragon/www/belajar_crud/database/seeders/DatabaseSeeder.php):
       * `admin@admin.com` (Role 1 / SuperAdmin, Status 1, Password `P@55word`)
       * `sopianaji@admin.com` (Role 0 / Admin, Status 1, Password `P@55word`)
  4. **Logika Login:** [`LoginController.php`](file:///d:/Laragon/laragon/www/belajar_crud/app/Http/Controllers/LoginController.php):
     * `loginBackend()`: Merender tampilan form login di [`login.blade.php`](file:///d:/Laragon/laragon/www/belajar_crud/resources/views/backend/v_login/login.blade.php).
     * `authenticateBackend(Request $request)`:
       * Memvalidasi format email dan password.
       * Menguji kecocokan kredensial dengan `Auth::attempt($credentials)`.
       * **Cek Status:** Jika status user adalah `0` (belum aktif), sistem otomatis logout dan mengirim pesan kembali: `"User belum aktif"`.
       * Jika valid dan aktif, sesi diregenerasi (`$request->session()->regenerate()`) dan diarahkan ke rute beranda backend.
     * `logoutBackend()`: Menghapus sesi login dan mengarahkan kembali pengguna ke form login.
  5. **Layout Utama & Yield:** [`app.blade.php`](file:///d:/Laragon/laragon/www/belajar_crud/resources/views/backend/v_layouts/app.blade.php):
     * Menggunakan `@yield('content')` sebagai kerangka utama halaman backend sehingga header navigasi (`Beranda | User | Keluar`) dipakai bersama oleh halaman lain.
  6. **Halaman Beranda Backend:** [`BerandaController.php`](file:///d:/Laragon/laragon/www/belajar_crud/app/Http/Controllers/BerandaController.php) & [`index.blade.php`](file:///d:/Laragon/laragon/www/belajar_crud/resources/views/backend/v_beranda/index.blade.php):
     * Dilindungi middleware `auth` (jika belum login, tidak bisa masuk).
     * Menampilkan nama user yang sedang login dengan `Auth::user()->nama`.
     * Menggunakan kondisi percabangan `@if(Auth::user()->role == 1) Super Admin @elseif(...) Admin @endif` untuk membedakan teks peran yang tampil di layar.
  7. **Middleware Redirect:** [`Authenticate.php`](file:///d:/Laragon/laragon/www/belajar_crud/app/Http/Middleware/Authenticate.php):
     * Jika ada pengguna yang belum login mencoba mengakses alamat berawalan `backend/*`, middleware akan otomatis mengarahkannya ke halaman login `backend.login`.

     harus sampai muncul untuk gambar adminnya