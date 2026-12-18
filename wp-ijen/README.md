# Situs WordPress Paroki SPMdGK Katedral Ijen

| Bagian | Lokasi |
|---|---|
| Plugin struktur konten **paroki-ijen** (Pengumuman, Warta Mingguan, Katekese, Galeri/Album, Romo, Jadwal Misa, Lingkungan, peran user) | `Gereja/wordpress/plugins/paroki-ijen/`, di-link ke WordPress |
| Tema **ijen** | `wp-ijen/wp-content/themes/ijen/`, disalin ke `C:\xampp\htdocs\ijen-wp\wp-content\themes\ijen\` |
| Skrip migrasi konten lama | `wp-ijen/migrate/migrate.php` |
| WordPress lokal | `C:\xampp\htdocs\ijen-wp` → <http://localhost/ijen-wp/> (database `ijen_wp`) |
| Backup database sebelum migrasi | `OMK IJEN/_backup/ijen_wp_sebelum_migrasi.sql` |

## Menjalankan ulang migrasi

```powershell
C:\xampp\php\php.exe "C:\Users\carel\Desktop\OMK IJEN\Gereja\wp-ijen\migrate\migrate.php" C:\xampp\htdocs\ijen-wp "C:\Users\carel\Desktop\OMK IJEN\Gereja"
```

Skrip ini aman dijalankan berulang kali:
- Konten yang sudah ada (ditandai meta `_ijen_source`) tidak akan digandakan.
- Warta dan album lama akan diperbarui bila hasil konversinya berubah.

Setelah mengubah tema di `wp-ijen`, salin ulang ke WordPress:

```powershell
Copy-Item -Recurse -Force "C:\Users\carel\Desktop\OMK IJEN\Gereja\wp-ijen\wp-content\themes\ijen" "C:\xampp\htdocs\ijen-wp\wp-content\themes\"
```

## Hasil migrasi

| Konten | Jumlah |
|---|---|
| Berita (beserta foto) | 13 |
| Pengumuman (tanggal acara & kadaluarsa) | 28 |
| Warta Mingguan (nama Minggu liturgi & tanggal) | 49 |
| Katekese (*Mimbar Katekese* / *Dei Verbum*, masa liturgi) | 27 |
| Album galeri (62 foto) | 39 |
| Lingkungan dalam 12 wilayah | 32 |
| Romo (4 sedang berkarya, 6 riwayat) | 10 |
| Jadwal Misa | 7 |
| Halaman: Beranda, Berita, Sejarah, Visi & Misi, BPGDA & DPP, Jadwal Misa Malang Raya, Buku Dei Verbum (KWI) | 7 |
| Gambar di Media Library | 168 |

Selain itu skrip juga mengatur logo, foto beranda, banner Adven, Menu Utama & Footer, dan permalink `/%postname%/`.

**Tidak dipindahkan:**
- Akun user lama.
- Folder `titip/` dan `sementara/`.
- File `_old`.
- "Penjelasan Praktis", yang isinya panduan sistem admin lama.

## Pengaturan untuk pengurus

- **Jadwal Misa:** menu admin *Jadwal Misa*. Satu entri berisi satu tempat dan satu hari.
- **Romo:** menu *Romo & Rohaniwan*. Status "Sedang berkarya" tampil di beranda; urutan tampil diatur dengan kolom *Urutan*.
- **Alamat, telepon, WA, email, jam sekretariat, media sosial:** *Tampilan → Sesuaikan → Info Paroki*.
- **Foto besar beranda, teks sambutan, banner masa liturgi, catatan jadwal Misa:** *Tampilan → Sesuaikan → Beranda*.
- **Menu:** *Tampilan → Menu*.

## Keamanan login admin

Aturan keamanan login ada di `wp-content/mu-plugins/ijen-keamanan.php`. File ini adalah *must-use plugin*: selalu aktif dan tidak bisa dimatikan dari admin. Salin ke `C:\xampp\htdocs\ijen-wp\wp-content\mu-plugins\` setiap kali diubah.

- Setelah 5 kali gagal login dalam 15 menit, IP tersebut dikunci selama 30 menit.
- Pesan galat login dibuat umum, sehingga tidak membocorkan apakah nama pengguna terdaftar.
- XML-RPC dimatikan (`xmlrpc.php` menjawab 403).
- Nama pengguna disembunyikan dari pengunjung: `?author=` dan `/author/…` dialihkan ke beranda, `/wp-json/wp/v2/users` tidak tersedia, dan peta situs tidak memuat daftar penulis.
- Editor berkas tema/plugin di admin dimatikan (`DISALLOW_FILE_EDIT`).
- Kata sandi minimal 12 karakter.
- Versi WordPress disembunyikan, dan pilihan "Ingat saya" berlaku 7 hari.

**Kalau terkunci sendiri**, jalankan perintah ini di PowerShell untuk menghapus kunci:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root ijen_wp -e "DELETE FROM wp_options WHERE option_name LIKE '%ijen\_login\_%';"
```

**Saran sebelum online:**
- Buat akun administrator dengan nama selain `admin`, lalu hapus akun `admin` dan alihkan kontennya ke akun baru.
- Pasang plugin **Two Factor** (Plugin → Tambah Baru) untuk login dua langkah.
- Gunakan HTTPS dan tambahkan `define( 'FORCE_SSL_ADMIN', true );` di `wp-config.php` hosting.
- Beri pengurus peran **Editor (Komsos)** atau **Penulis**, bukan Administrator.

## Perlu dicek manual

- **Alamat:** situs lama menulis "Jl. Buring No. 60". Pastikan alamat, telepon, dan WA sudah benar.
- **Jadwal Misa harian:** di situs lama hanya tertulis "05.30" tanpa hari. Di sini sementara diisi "Senin – Sabtu".
- **BPGDA & DPP:** data masa kerja 2023–2026 masih mencantumkan RD Adam sebagai ketua.
- **Sejarah:** garis waktu romo paroki kini berupa daftar biasa dan perlu dirapikan.
- **Judul pengumuman lama:** beberapa kurang jelas, misalnya "Jadwal" dan "Pakah 2026" (salah ketik dari situs lama).
- **Profil lingkungan:** 27 dari 32 lingkungan belum punya profil.
- **Foto beranda:** foto bawaan lebarnya hanya 888px, jadi sebaiknya diganti foto resolusi tinggi.
