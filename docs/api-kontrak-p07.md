# Kontrak Endpoint JSON Tiket (Pertemuan 7)

Endpoint berada di `routes/web.php` dalam grup middleware `auth`, memakai session login yang sama dengan halaman Blade.
Ini **bukan** API token/stateless. Frontend harus berada di origin yang sama (`http://127.0.0.1:8000`).

Header umum:

- `Accept: application/json` wajib, agar error autentikasi/validasi dikembalikan sebagai JSON (bukan redirect HTML).
- Untuk `POST`: `Content-Type: application/json` dan `X-CSRF-TOKEN` (diambil dari `<meta name="csrf-token">` di layout).

Bentuk satu tiket (serializer eksplisit, data pengguna tidak ikut):

```json
{"id": 21, "title": "Wi-Fi ruang praktikum terputus", "description": "Koneksi terputus saat latihan selama beberapa menit.",
 "priority": "high", "status": "open", "category_id": 1, "category": "Jaringan"}
```

## 1. GET /api/tickets

Daftar tiket **milik pengguna yang login**, 10 per halaman, urut terbaru.

| Parameter query | Aturan | Keterangan |
|---|---|---|
| `q` | opsional, string, maks 120 | dicari di judul **atau** deskripsi |
| `status` | opsional, `open` / `in_progress` / `resolved` | |
| `priority` | opsional, `low` / `medium` / `high` | |
| `page` | opsional, angka | halaman pagination |

Contoh sukses `GET /api/tickets?status=open&priority=high` → **200**

```json
{"data": [
   {"id": 23, "title": "Email kampus tidak menerima pesan", "priority": "high", "status": "open", "category_id": 3, "category": "Akun", "description": "..."},
   {"id": 21, "title": "Wi-Fi ruang praktikum terputus", "priority": "high", "status": "open", "category_id": 1, "category": "Jaringan", "description": "..."},
   {"id": 6, "title": "Gangguan fasilitas TI nomor 6", "priority": "high", "status": "open", "category_id": 3, "category": "Akun", "description": "..."}],
 "meta": {"current_page": 1, "last_page": 1, "total": 3}}
```

Contoh error:

| Request | Status | Respons |
|---|---|---|
| tanpa login + `Accept: application/json` | 401 | `{"message": "Unauthenticated."}` |
| `?status=closed` | 422 | `{"message": "Status hanya boleh open, in_progress, atau resolved.", "errors": {"status": [...]}}` |
| `?priority=urgent` | 422 | `{"errors": {"priority": ["Prioritas hanya boleh low, medium, atau high."]}}` |

## 2. POST /api/tickets

Membuat tiket baru. Pemilik diambil dari session, status selalu `open`.

| Field (JSON body) | Aturan |
|---|---|
| `title` | wajib, 5–120 karakter |
| `description` | wajib, 10–2000 karakter |
| `category_id` | wajib, ID kategori yang ada |
| `priority` | wajib, `low` / `medium` / `high` |

Contoh sukses → **201**

```json
{"data": {"id": 21, "title": "Wi-Fi ruang praktikum terputus", "description": "Koneksi terputus saat latihan selama beberapa menit.",
          "priority": "high", "status": "open", "category_id": 1, "category": "Jaringan"}}
```

Contoh error: judul `"abc"` → **422** `{"message": "Judul tiket minimal 5 karakter.", "errors": {"title": ["Judul tiket minimal 5 karakter."]}}`

## 3. GET /api/tickets/{id}

Detail satu tiket. Diperiksa dengan Gate `manage-ticket`.

| Kondisi | Status |
|---|---|
| tiket milik sendiri | 200, `{"data": {...}}` |
| tiket milik pengguna lain | 403, `{"message": "This action is unauthorized."}` |
| ID tidak ada | 404 |

Catatan: saat `APP_DEBUG=true` (lokal), respons 403/404 ikut membawa `exception`, `file`, dan `trace`. Di server publik `APP_DEBUG` wajib `false`.

## Bukti isolasi data

- Login Alya, `?q=Simulasi` → 6 tiket (#1–#6), semuanya milik Alya. Tidak ada tiket Bima (#7–#12, #14).
- `?status=open&priority=high` → #23, #21, #6 (milik Alya); tiket high Bima (#9, #12) tidak muncul.
- Jika `orWhere` tidak dikelompokkan, SQL menjadi `user_id = 2 AND title LIKE ? OR description LIKE ?` dan pencarian "Simulasi" mengembalikan 12 tiket termasuk milik Bima. Karena itu kondisi OR ditulis di dalam closure: `user_id = 2 AND (title LIKE ? OR description LIKE ?)`.
