# Matriks Otorisasi Pertemuan 6

Akun uji (data seeder, hanya untuk latihan lokal): Alya Demo (`alya@example.test`, 8 tiket) dan Bima Demo (`bima@example.test`, 7 tiket).
Tiket uji: #1 milik Alya, #7 milik Bima. Pengujian dijalankan bergantian: login, uji, lalu logout.

## Akses ke tiket milik sendiri

| Pengguna | Daftar | Detail | Update | Delete |
|---|---|---|---|---|
| Alya | hanya 8 tiket miliknya | #1 → 200 | #19 → 302 (berhasil) | #19 → 302, lalu detail 404 |
| Bima | hanya 7 tiket miliknya | #7 → 200 | #20 → 302 (berhasil) | #20 → 302, lalu detail 404 |

Tiket #19 dan #20 adalah tiket sementara yang dibuat untuk uji update dan hapus, lalu dihapus.

## Akses ke tiket milik pengguna lain

| Pengguna | Target | Daftar / pencarian | Detail | Update (PUT) | Delete |
|---|---|---|---|---|---|
| Alya | #7 milik Bima | tidak muncul | 403 | 403 | 403 |
| Bima | #1 milik Alya | tidak muncul (cari "nomor 1" hanya 10, 11, 12) | 403 | 403 | 403 |

Setelah percobaan update dan delete lintas pemilik, tiket #1 dan #7 tetap utuh (judul dan status tidak berubah).
ID yang tidak ada (#999) menghasilkan 404. Tamu tanpa login diarahkan ke `/login`.

## Uji user_id palsu

Alya membuat tiket dari form create yang ditambah `<input type="hidden" name="user_id" value="3">` (id Bima) lewat DevTools.
Hasil: tiket #19 tersimpan dengan `user_id = 2` (Alya). Nilai `user_id` dari browser diabaikan.

## Risiko IDOR dan pencegahannya

IDOR (Insecure Direct Object Reference) terjadi jika aplikasi mengambil data hanya berdasarkan ID di URL tanpa memeriksa pemiliknya,
misalnya pengguna mengganti `/tickets/1` menjadi `/tickets/7`. Pencegahan di server:

- `TicketController@index`: query dimulai dari `$request->user()->tickets()`, sehingga daftar, pencarian, dan ringkasan hanya berisi tiket pemilik.
- `TicketController@show/edit/update/destroy`: `Gate::authorize('manage-ticket', $ticket);` di baris pertama setiap method.
- `AppServiceProvider@boot`: `Gate::define('manage-ticket', fn ($user, Ticket $ticket) => (int) $user->id === (int) $ticket->user_id);`
- `TicketController@store`: `$request->user()->tickets()->create($data)` dengan `$data` hasil validasi, sehingga pemilik selalu dari session.
