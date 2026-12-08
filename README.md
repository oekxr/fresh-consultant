# Tema WordPress Fresh Consultant

## Cara install
1. Siapkan WordPress 6.x dengan PHP 7.4+ (lokal: LocalWP atau XAMPP).
2. Buka Tampilan > Tema > Tambah Baru > Unggah Tema, pilih `fresh-consultant.zip`, lalu Aktifkan.
3. Saat aktivasi, tema membuat halaman Daftar, Tentang Kami, Artikel, Aktivitas, Kontak, serta 3 contoh pelatihan.
4. Buka Pengaturan > Permalink, pilih "Nama tulisan", Simpan.
5. Jika beranda belum menampilkan daftar pelatihan, pastikan tema sudah aktif (`front-page.php` dipakai otomatis).

## Penggunaan
- Daftar pelatihan: beranda (pencarian, filter, urutan, paginasi).
- Detail pelatihan: klik kartu. Isi data lewat menu admin **Pelatihan** (kotak "Detail Pelatihan").
- Form 3 langkah: `/daftar/`.
- Data masuk: menu admin **Pendaftaran**. Notifikasi email memakai `wp_mail` (di lokal perlu plugin SMTP).
- Menu (termasuk dropdown): Tampilan > Menu, lokasi "Menu Utama".

## Efek tambahan
Animasi hero dan pergantian langkah, hover kartu, tab aktif saat scroll, validasi form (browser dan server), notifikasi sukses/gagal, nonce dan honeypot.

## Penjelasan penggunaan AI
- Alat yang digunakan: Claude (Anthropic), dengan memberikan tiga gambar desain sebagai referensi visual serta instruksi tugas sebagai dasar pengembangan tema WordPress.
- Pekerjaan yang dibantu AI: Pembuatan struktur tema WordPress, penulisan kode PHP, CSS, dan JavaScript, pengolahan aset visual berdasarkan gambar desain, serta penyusunan draf README.
- Pekerjaan yang dilakukan secara mandiri: Melakukan pemeriksaan, pengujian, dan debugging terhadap kode yang dihasilkan AI. Salah satu perbaikan yang dilakukan adalah mengatasi kesalahan pada tombol Kembali di halaman pendaftaran pelatihan. Sebelumnya, tombol tersebut menyebabkan halaman mengalami error ketika digunakan pada tahap pertama. Untuk mengatasinya, dilakukan penyesuaian logika navigasi dengan menyembunyikan tombol Kembali ketika pengguna berada pada tahap pertama, sehingga kesalahan tersebut tidak lagi terjadi.

