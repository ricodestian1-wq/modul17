# 📰 Portal Berita — Upload Gambar dengan PHP
**Modul 17 - Tugas Mandiri | Rekayasa Perangkat Lunak**

---

## Struktur Folder

```
upload_gambar/
├── upload/              ← Folder penyimpanan gambar (harus ada, writable)
├── koneksi.php          ← Koneksi database MySQL
├── auth.php             ← Helper autentikasi & session
├── navbar.php           ← Komponen navigasi (reusable)
├── login.php            ← Halaman login
├── logout.php           ← Proses logout (session destroy)
├── index.php            ← Daftar berita (semua user)
├── detail.php           ← Detail berita (semua user)
├── form_upload.php      ← Form tambah berita (admin only)
├── proses_upload.php    ← Proses upload & simpan DB (admin only)
├── edit.php             ← Form edit berita (admin only)
├── proses_edit.php      ← Proses update berita (admin only)
├── hapus.php            ← Proses hapus berita (admin only)
├── tampil.php           ← Alias → index.php
└── database.sql         ← Script database
```

---

## Cara Instalasi

### 1. Persiapan Database
Buka phpMyAdmin atau MySQL CLI, jalankan:
```sql
-- Jalankan isi file database.sql
```
Atau copy-paste isi `database.sql` ke phpMyAdmin > SQL tab.

### 2. Letakkan di XAMPP
Copy folder `upload_gambar/` ke:
```
C:\xampp\htdocs\upload_gambar\
```

### 3. Pastikan folder `upload/` writable
Di Linux/Mac:
```bash
chmod 755 upload/
```

### 4. Buka di Browser
```
http://localhost/upload_gambar/login.php
```

---

## Akun Default

| Username | Password   | Level |
|----------|------------|-------|
| admin    | password   | Admin |
| user1    | password   | User  |

> ⚠️ **Ganti password** setelah instalasi untuk keamanan!

---

## Fitur

### 🔐 Autentikasi Session
- Login/Logout dengan PHP Session
- Password di-hash menggunakan `password_hash()` (bcrypt)
- Session guard: halaman terlindungi cek login otomatis

### 👤 Level Akses
| Fitur           | Admin | User |
|-----------------|:-----:|:----:|
| Lihat Daftar    | ✅    | ✅   |
| Baca Detail     | ✅    | ✅   |
| Tambah Berita   | ✅    | ❌   |
| Edit Berita     | ✅    | ❌   |
| Hapus Berita    | ✅    | ❌   |

### 📸 Upload Gambar
- Validasi ekstensi (jpg, jpeg, png, gif)
- Validasi ukuran file (maks 2MB)
- Validasi MIME type (keamanan)
- Nama file unik dengan timestamp (`time()_namafile.ext`)
- Drag & drop support
- Preview sebelum upload
- Gambar lama otomatis dihapus saat edit

### 🎨 Tampilan
- Desain responsif dengan Bootstrap 5
- Dark navbar dengan tema editorial
- Grid view & table view dengan toggle
- Pencarian berita (judul & author)
- Navigasi prev/next di halaman detail
- Animasi card saat load

---

## Keamanan yang Diterapkan

1. **Prepared Statements** — mencegah SQL Injection
2. **htmlspecialchars()** — mencegah XSS
3. **password_hash() / password_verify()** — enkripsi password bcrypt
4. **Session authentication** — halaman sensitif terlindungi
5. **Validasi file upload** — ekstensi + MIME type + ukuran
6. **Nama file unik** — timestamp mencegah overwrite
7. **Tipe ENUM di database** — level hanya bisa 'admin' atau 'user'

---

© 2025 Modul DDK — Rekayasa Perangkat Lunak
