# WEBSITE PT TRANS ANUGRAH NUSANTARA (PT TAN)

Starter website company profile dan kemitraan menggunakan PHP Native + MySQL.

## Kebutuhan
- XAMPP (Apache, PHP 8.0+ dan MySQL/MariaDB)
- phpMyAdmin
- Sublime Text atau editor teks lain
- Browser modern (untuk instalasi PWA pada domain publik wajib HTTPS; localhost dapat dipakai untuk pengujian)

## Instalasi lokal
1. Ekstrak folder `pt_tan_website` ke `C:/xampp/htdocs/`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Buat/impor database dengan memilih menu Import dan file `database/pt_tan_db.sql`.
5. Buka `config.php`, sesuaikan `DB_NAME`, `DB_USER`, `DB_PASS`. Untuk XAMPP standar: database `pt_tan_db`, user `root`, password kosong.
6. Pastikan `BASE_URL` pada `config.php` bernilai `/pt_tan_website` untuk instalasi lokal dalam folder htdocs. Jika dipasang pada document root domain, ubah menjadi string kosong `''`.
7. Buat password hash admin. Buka Command Prompt pada folder proyek dan jalankan:
   `C:\xampp\php\php.exe -r "echo password_hash('GantiPasswordKuat!', PASSWORD_DEFAULT);"`
8. Salin hasil hash, lalu jalankan SQL berikut di phpMyAdmin (ganti HASH):
   `INSERT INTO admins(username,password_hash,name) VALUES ('admin','HASH','Administrator PT TAN');`
9. Buka `http://localhost/pt_tan_website/`.
10. Login admin di `http://localhost/pt_tan_website/admin/login.php`.

## PWA / Aplikasi yang dapat dipasang di HP
- Website dilengkapi `manifest.webmanifest`, ikon aplikasi 192/512 px, dan `sw.js` untuk cache dasar/offline fallback.
- Android/Chrome: buka website, pilih tombol “Pasang Aplikasi PT TAN” bila tersedia atau menu browser > Install app.
- iPhone/iPad: buka melalui Safari > Share > Add to Home Screen.
- Untuk instalasi dari domain publik wajib menggunakan HTTPS; service worker tidak berjalan di HTTP biasa selain localhost.
- Tampilan responsif untuk layar ponsel, tablet, dan desktop; navigasi mobile menggunakan menu hamburger.

## Halaman
- `index.php` beranda
- `about.php` profil
- `services.php` layanan
- `fleet.php` armada
- `legal.php` legalitas
- `partners.php` rekanan
- `partnership.php` formulir kemitraan
- `admin/` dashboard dan pengelolaan permohonan

## Catatan penting sebelum online
- Ganti password admin awal dengan password kuat.
- Aktifkan HTTPS, backup database, dan batasi akses admin.
- Foto hero khusus dibuat sebagai ilustrasi visual operasional pengangkutan Limbah B3; sebelum publikasi, sebaiknya ganti/imbangi dengan dokumentasi asli armada dan kegiatan PT TAN agar tidak disalahartikan sebagai foto dokumentasi aktual.
- Pastikan persetujuan publikasi nama rekanan sebelum menampilkan logo/nama perusahaan pihak ketiga.
- Periksa ulang seluruh legalitas, masa berlaku, ruang lingkup limbah, tujuan/penerima, dan klaim operasional sebelum ditayangkan.
- Modul penawaran/invoice/pajak di paket ini masih berupa fondasi database dan tampilan daftar. Jangan gunakan untuk menerbitkan dokumen pajak resmi sebelum aturan DPP, tarif, jenis transaksi, nomor dokumen, dan alur Faktur Pajak diverifikasi oleh bagian pajak perusahaan.
- PPN tidak selalu cukup dihitung dengan mengalikan satu tarif tetap. Implementasikan sesuai jenis transaksi dan dasar pengenaan pajak yang berlaku.

## Struktur
`assets/` CSS, JavaScript dan media; `includes/` header/footer; `admin/` panel admin; `database/` skema SQL.

## Pembaruan desain visual
- Semua halaman publik menggunakan satu identitas visual navy, putih, dan merah khas TAN.
- Header memiliki menu lengkap: Beranda, Profil, Layanan, Armada, Legalitas, Rekanan, dan Ajukan Kerja Sama.
- Logo TAN pada header menggunakan simbol yang diekstrak dari Company Profile PT TAN 2026.
- Beranda memiliki slider gambar aktivitas operasional, tombol CTA, ikon layanan, dan panel keunggulan.
- Halaman Profil, Layanan, Armada, Legalitas, Rekanan, dan Ajukan Kerja Sama memiliki banner bergambar, kartu visual, ikon, gradasi, dan animasi scroll.
- Foto armada pada halaman Armada diambil dari dokumentasi kendaraan pada Company Profile 2026; gambar aktivitas hero dan rapat kemitraan adalah ilustrasi buatan AI, bukan bukti dokumentasi kegiatan aktual.
- Untuk tampilan ikon Font Awesome dan font Manrope secara online, browser memerlukan koneksi internet. Foto utama dan foto armada tersedia lokal di folder `assets/img/`.
