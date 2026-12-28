# Portofolio Naufal

Situs portofolio Naufal Rashendria Syairianto, mahasiswa Politeknik Elektronika Negeri Surabaya (PENS) dan lulusan TKJ SMKN 1 Kota Kediri yang membangun aplikasi web dengan Laravel dan aplikasi Android dengan Python.

![Tampilan situs portofolio](public/images/projects/portofolio.webp)

## Proyek

| Proyek | Teknologi | Keterangan |
| --- | --- | --- |
| [TangkisKu](public/images/projects/tangkisku.webp) | Laravel, Midtrans, SQLite | Sistem sewa lapangan badminton dengan pembayaran online, e-tiket QR, dan dashboard pengelola (hanya gambar) |
| [POS Naufal App](https://github.com/naufalrashendria/projek-aplikasi) | Python, Kivy, Firebase | Kasir Android dengan stok produk, scan barcode, dan cetak struk |
| [Flex Mansion](public/images/projects/flexmansion.webp) | Aplikasi web internal | Sistem pengelolaan toko, HR, dan keuangan perusahaan (hanya gambar) |
| Portofolio ini | Laravel, Tailwind, WebGL | Situs satu halaman dengan foto yang digambar ulang dari partikel WebGL |

## Teknologi situs ini

- Laravel 13 (PHP 8.3+)
- Tailwind CSS 4 dan Vite
- React 19 untuk latar animasi
- Lenis untuk smooth scroll

## Menjalankan di komputer sendiri

Butuh PHP 8.3+, Composer, dan Node.js 20.19+ atau 22.12+.

```bash
git clone https://github.com/naufalrashendria/porto-naufal.git
cd porto-naufal
composer setup
php artisan serve
```

Buka http://localhost:8000. `composer setup` memasang dependensi, membuat `.env` dan database SQLite, lalu mem-build aset.

Pesan dari form kontak dikirim lewat email. Bawaannya (`MAIL_MAILER=log`) pesan hanya ditulis ke `storage/logs/laravel.log`; isi pengaturan `MAIL_*` di `.env` dengan akun SMTP supaya benar-benar terkirim.

Komentar pengunjung langsung tampil dan disimpan di database. Hapus yang tidak pantas dengan `php artisan comment:delete`.

Isi halaman (data diri, proyek, pengalaman, skill) ada di bagian atas `resources/views/welcome.blade.php`.

## Kontak

- Email: naufalrashendria@gmail.com
- GitHub: [@naufalrashendria](https://github.com/naufalrashendria)
