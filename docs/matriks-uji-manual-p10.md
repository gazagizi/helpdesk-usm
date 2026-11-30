# Matriks Uji Manual Akhir (Lampiran E.2)

Akun uji: Alya Demo dan Bima Demo (data seeder, lokal). Kolom "Diuji pada" menunjukkan pertemuan saat skenario diuji di browser;
skenario bertanda (*) diuji ulang setelah perubahan tampilan.

| ID | Skenario | Ekspektasi | Aktual / bukti | Diuji pada | Status |
|---|---|---|---|---|---|
| M01 | Tamu membuka /tickets | redirect login | diarahkan ke /login; /tickets/1 dan /profil-pelapor juga diarahkan | P6, P10 (*) | Lulus |
| M02 | Login password salah | pesan generik, tetap tamu | "Email atau password tidak sesuai.", email tetap terisi, password dikosongkan | P6 | Lulus |
| M03 | Login benar lalu logout | session login berakhir | setelah Keluar, /tickets kembali diarahkan ke /login | P6, P10 (*) | Lulus |
| M04 | Create valid | satu record, pemilik dari session | form dengan user_id palsu (milik Bima) tetap tersimpan milik Alya (#19) | P4, P6 | Lulus |
| M05 | Create judul pendek | gagal, tidak ada record baru | ditolak "Judul tiket minimal 5 karakter.", jumlah tiket tetap 15 | P4 | Lulus |
| M06 | category_id tidak ada | gagal validasi | web: "Kategori yang dipilih tidak ditemukan."; Vue/API: 422 | P4, P9 | Lulus |
| M07 | Update status valid | record yang sama berubah | #18 open → in_progress → resolved → open, ID tetap 18, jumlah tetap | P5 | Lulus |
| M08 | Delete milik sendiri | record hilang | #16 terhapus (jumlah 16 → 15), detail #16 menjadi 404 | P5, P6 | Lulus |
| M09 | Detail/edit/update/delete milik lain | semua ditolak | Alya ke #7 dan Bima ke #1: 403 untuk keempat aksi, data tidak berubah | P6, P10 (*) | Lulus |
| M10 | GET API tanpa login + Accept JSON | 401 JSON | 401 {"message":"Unauthenticated."} | P7 | Lulus |
| M11 | GET API filter + login | hanya tiket milik session | status=open&priority=high → #23, #21, #6 (milik Alya); tiket high Bima tidak muncul | P7 | Lulus |
| M12 | POST API invalid | 422 + errors | judul "abc" → 422 errors.title | P7 | Lulus |
| M13 | MVP filter + jaringan gagal | filter tepat, error terlihat | open+high 3 tiket; server dimatikan → pesan error dan daftar dikosongkan | P8 | Lulus |
| M14 | Vue create + computed | UI reaktif, simpan satu kali | pencarian/filter tanpa reload; simpan valid → #24 tersimpan satu kali, form reset | P9 | Lulus |
| M15 | Judul mengandung tag/script | tampil sebagai teks | `<script>alert(1)</script><b>Uji XSS</b>` tampil sebagai teks, tidak ada elemen script | P3 | Lulus |
| M16 | Proteksi mutasi request pada browser | request tidak sah ditolak | POST tanpa token dengan Sec-Fetch-Site cross-site → 419; request dari halaman sendiri diterima karena origin sama | P4 | Lulus |
