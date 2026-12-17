# Helpdesk TI Kampus

Aplikasi pelaporan masalah TI kampus (Wi-Fi, akun, proyektor, komputer lab) yang dibangun bertahap selama 10 pertemuan praktikum **Pemrograman Framework**. Pengguna masuk, membuat tiket, melihat dan mengubah tiket miliknya, mencari tiket, serta menghapus tiket. Pengguna lain tidak bisa membaca atau mengubah tiket yang bukan miliknya.

Proyek ini juga membandingkan tiga pola arsitektur:

| Pola | Lokasi | Keterangan |
|---|---|---|
| MVC | Laravel (route → controller → model → view Blade) | halaman `/tickets` |
| MVP | Backbone.js, presenter eksplisit | halaman `/mvp` |
| MVVM | Vue 3, state reaktif + `v-model` | halaman `/mvvm` |

![Daftar tiket](docs/tampilan/daftar-tiket.png)

## Prasyarat dan versi

| Komponen | Versi yang dipakai |
|---|---|
| PHP | 8.4.x (minimal 8.3), ekstensi `pdo_sqlite` aktif |
| Composer | 2.x |
| Laravel | 13.x |
| Database | SQLite (file `database/database.sqlite`) |
| Git | 2.x |
| Node.js / npm | tidak wajib untuk menjalankan aplikasi |

Library frontend sudah tersedia sebagai file lokal di `public/vendor` (beserta lisensinya di `public/vendor/licenses`):
jQuery 3.7.1, Underscore 1.13.7, Backbone 1.6.0, dan Vue 3.5.13 (global build). Aplikasi tidak memakai Vite atau bundling.

## Instalasi dari clone baru

Perintah dijalankan di PowerShell.

```powershell
git clone <URL-repository> helpdesk-demo
cd helpdesk-demo
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Pastikan `.env` berisi `DB_CONNECTION=sqlite` (baris `DB_DATABASE` tidak perlu diisi, default ke `database/database.sqlite`). Buat file database bila belum ada:

```powershell
if (-not (Test-Path "database\database.sqlite")) { New-Item -ItemType File -Path "database\database.sqlite" }
```

Lalu siapkan tabel dan data contoh:

```powershell
php artisan config:clear
php artisan migrate --seed
php artisan db:seed --class=TugasP02Seeder   # opsional: kategori "Layanan Akademik Digital" + 2 tiket
```

## Menjalankan aplikasi

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000`. Gunakan satu alamat secara konsisten (`127.0.0.1`, bukan `localhost`) agar session tidak tertukar.

### Akun demo lokal

Akun berikut dibuat oleh seeder dan **hanya untuk latihan di komputer lokal**. Jangan dipakai di server publik.

| Nama | Email | Password |
|---|---|---|
| Alya Demo | `alya@example.test` | `Latihan-123!` |
| Bima Demo | `bima@example.test` | `Latihan-123!` |

Seeder membuat 3 kategori dan 12 tiket (6 milik Alya, 6 milik Bima).

## Demo online (Render / Back4app)

Aplikasi juga di-deploy ke [Render](https://render.com) memakai `Dockerfile` (PHP 8.4 + Apache, document root ke `public/`) dan blueprint `render.yaml`.

- Server menjalankan `docker/start.sh`: membuat database SQLite, `migrate`, seed, lalu menyalakan Apache. `php artisan serve` tidak dipakai.
- Setelan produksi: `APP_ENV=production`, `APP_DEBUG=false`, cookie session hanya lewat HTTPS.
- Password akun demo online **berbeda** dari password lokal dan diisi lewat environment `DEMO_PASSWORD` di dashboard Render (tidak tersimpan di repository). Server menolak menyala jika `APP_KEY` atau `DEMO_PASSWORD` kosong.
- Paket gratis Render: server tidur bila 15 menit tidak dibuka, dan saat dibuka lagi perlu menunggu sekitar 1 menit. Disk tidak permanen, jadi **data kembali ke data seed setiap server menyala ulang**.

Environment yang diisi manual di Render: `APP_KEY` (hasil `php artisan key:generate --show`), `DEMO_PASSWORD`, dan `APP_URL` (alamat `https://...onrender.com`).

Dockerfile yang sama juga bisa dipakai di Back4app Containers (port 80, tanpa variabel `PORT`) dengan environment yang sama.

## Menjalankan test

```powershell
php artisan test
```

Test memakai SQLite in-memory (diatur di `phpunit.xml`), sehingga database latihan tidak tersentuh. Isi `tests/Feature/TicketFeatureTest.php`:

| Test | Yang dibuktikan |
|---|---|
| guest is redirected from web list | tamu diarahkan ke `/login` |
| guest api gets unauthorized json | tamu di API mendapat 401 |
| owner is set by server even if input is forged | `user_id` palsu dari browser diabaikan |
| short title is rejected without insert | validasi server menolak judul pendek |
| non owner cannot read update or delete | bukan pemilik mendapat 403 |
| api list does not leak other users ticket | API hanya berisi tiket milik sendiri |
| api create and invalid input | API create 201, input tidak valid 422 |
| owner can update then delete | pemilik bisa mengubah dan menghapus |
| api detail of other users ticket is forbidden | detail API milik orang lain 403 |
| api search in description does not leak other users ticket | pencarian judul/deskripsi tetap dibatasi pemilik |

## Arsitektur singkat

```
Browser ──► routes/web.php ──► TicketController ──► Ticket (Eloquent) ──► SQLite
                │                     │
                │                     └──► resources/views/tickets/*.blade.php
                │
                └──► /api/tickets ──► TicketApiController ──► JSON
                                           ▲            ▲
                         public/js/mvp.js ─┘            └─ public/js/mvvm.js
                       (Backbone: View → Presenter       (Vue: state, computed,
                        → Repository)                     v-model)
```

- Relasi: User 1–N Ticket, Category 1–N Ticket ([diagram](docs/diagram-relasi-p02.png)).
- Alur MVP: [diagram](docs/diagram-mvp-p08.png).
- Otorisasi: Gate `manage-ticket` di `AppServiceProvider` (pemilik saja), dipanggil di `show`, `edit`, `update`, dan `destroy`.
- Aturan validasi dan pesan bahasa Indonesia ada di trait `app/Http/Controllers/Concerns/ValidatesTickets.php`, dipakai controller web dan API.

## Halaman dan endpoint

| Method | URL | Keterangan |
|---|---|---|
| GET | `/login` | form masuk (khusus tamu) |
| POST | `/logout` | keluar |
| GET | `/tickets` | daftar tiket milik sendiri, cari `q`, filter `category_id`, 5 per halaman |
| GET/POST | `/tickets/create`, `/tickets` | form dan simpan tiket |
| GET | `/tickets/{id}` | detail tiket |
| GET/PUT | `/tickets/{id}/edit`, `/tickets/{id}` | form dan simpan perubahan |
| DELETE | `/tickets/{id}` | hapus tiket |
| GET | `/profil-pelapor` | profil pelapor |
| GET | `/mvp` | panel Backbone (MVP) |
| GET | `/mvvm` | panel Vue (MVVM) |
| GET | `/api/tickets` | JSON daftar tiket, filter `q`, `status`, `priority`, 10 per halaman |
| POST | `/api/tickets` | JSON buat tiket (perlu header `X-CSRF-TOKEN`) |
| GET | `/api/tickets/{id}` | JSON detail tiket |

Kontrak lengkap endpoint JSON: [docs/api-kontrak-p07.md](docs/api-kontrak-p07.md).

## Catatan keamanan

- File `.env`, `vendor/`, `node_modules/`, dan `database/database.sqlite` tidak di-commit.
- Endpoint JSON memakai session yang sama dengan halaman web (bukan API token), sehingga request yang mengubah data tetap butuh token CSRF atau origin yang sama.
- Untuk server publik: `APP_ENV=production`, `APP_DEBUG=false`, document root ke folder `public/`, dan jangan memakai akun demo. `php artisan serve` hanya untuk pengembangan, bukan server produksi.

## Dokumen pendukung

- [docs/matriks-otorisasi-p06.md](docs/matriks-otorisasi-p06.md) — matriks otorisasi dua pengguna
- [docs/matriks-uji-manual-p10.md](docs/matriks-uji-manual-p10.md) — matriks uji manual M01–M16
- [docs/fake-view-test-p08.js](docs/fake-view-test-p08.js) — uji presenter MVP tanpa DOM
- [docs/perbandingan-mvp-mvvm-p09.md](docs/perbandingan-mvp-mvvm-p09.md) — perbandingan MVP dan MVVM
- [docs/tampilan/](docs/tampilan/) — screenshot tampilan
