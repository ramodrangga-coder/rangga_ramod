# 📝 Sistem Manajemen Tugas Kuliah (Custom MVC)

Proyek ini dibangun secara mandiri menggunakan arsitektur **MVC PHP Native** murni tanpa framework eksternal untuk memenuhi syarat kelulusan UAS pemrograman.

## 👥 Profil Kelompok
- **Rangga** (Backend, Routing Engine, Database, Authentication)
- **Ramod** (Frontend, UI Templating Bootstrap, File Upload & Validation)

## ⚙️ Fitur Utama
1. **Routing Clean URL** dengan satu gerbang di `index.php`.
2. **Koneksi Database PDO** aman menggunakan *Prepared Statements*.
3. **Sistem Login** terenkripsi menggunakan algoritma `password_hash()`.
4. **Role Based Access Control (RBAC)**:
   - **Admin**: Akses CRUD penuh & manajemen lampiran.
   - **User/Member**: Hanya bisa melihat tugas yang terhubung dengan akun mereka (tanpa tombol manipulasi data).
5. **Proteksi URL Backend**: Memblokir paksa bypass URL dari luar level otorisasi.
6. **Validasi Server-Side**: Validasi form isian, ukuran file upload (Maks 2MB), dan jenis ekstensi berkas (PDF/Gambar).

## 🚀 Panduan Instalasi Lokal
1. **Clone** atau unduh repositori ini ke dalam folder `xampp/htdocs/`.
2. Pastikan nama folder proyek adalah `manajemen_tugas`.
3. Aktifkan modul **Apache** dan **MySQL** di XAMPP.
4. Buat database baru bernama `db_manajemen_tugas` di phpMyAdmin, lalu import berkas `database.sql`.
5. Buka peramban (browser) Anda dan akses alamat:
   `http://localhost/manajemen_tugas`

## 🔑 Akun Uji Coba (Ready to Use)
- **Akun Admin**:
  - Username: `rangga`
  - Password: `password123`
- **Akun User biasa**:
  - Username: `ramod`
  - Password: `password123`