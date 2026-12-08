# Tema WordPress Fresh Consultant

## Cara Instalasi
1. **Unduh file tema.** Klik tombol **Code**, kemudian pilih **Download ZIP** untuk mengunduh file tema.
2. Siapkan WordPress versi 6.x dengan PHP 7.4 atau lebih baru. WordPress dapat dijalankan secara lokal menggunakan LocalWP atau XAMPP.
3. Buka Dashboard WordPress, pilih **Tampilan > Tema > Tambah Tema > Unggah Tema**, kemudian pilih file `fresh-consultant.zip` dan klik **Instal Sekarang**. Setelah instalasi selesai, klik **Aktifkan**.
4. Saat tema diaktifkan, sistem akan membuat beberapa halaman secara otomatis, yaitu Daftar, Tentang Kami, Artikel, Aktivitas, dan Kontak, serta menambahkan tiga contoh data pelatihan.
5. Buka **Pengaturan > Permalink**, pilih opsi **Nama tulisan**, kemudian klik **Simpan Perubahan**.
6. Jika halaman beranda belum menampilkan daftar pelatihan, pastikan tema Fresh Consultant sudah aktif. Template `front-page.php` akan digunakan secara otomatis sebagai halaman beranda.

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

