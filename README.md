# SPK AHP — Dukcapil Kabupaten Agam

Sistem Pendukung Keputusan Penentuan Prioritas Layanan Administrasi Kependudukan menggunakan metode **Analytical Hierarchy Process (AHP)**.

## Tech Stack

- PHP Native 8.x
- MySQL 8.x
- Bootstrap 5
- JavaScript
- Font Awesome
- Chart.js
- DataTables
- SweetAlert2

## Struktur Folder

```
dukcapil-ahp/
├── config/              # Konfigurasi aplikasi & database
│   ├── app.php          # Konstanta aplikasi (base URL, nama app)
│   └── database.php     # Koneksi PDO MySQL
├── controllers/         # Logika bisnis & routing handler
├── models/              # Query database (Prepared Statement)
├── views/               # Tampilan HTML/PHP
│   ├── layouts/         # Template header, sidebar, footer
│   ├── auth/            # Login, logout
│   ├── dashboard/       # Halaman dashboard
│   ├── kriteria/        # CRUD kriteria
│   ├── alternatif/      # CRUD alternatif
│   ├── user/            # CRUD user
│   ├── ahp/             # Modul perhitungan AHP
│   ├── hasil/           # Ranking & detail hasil
│   ├── laporan/         # Laporan
│   └── profile/         # Profil admin
├── helpers/             # Fungsi bantu (session, validasi, AHP)
├── assets/
│   ├── css/             # Custom CSS
│   ├── js/              # Custom JavaScript
│   └── img/             # Gambar & logo
├── uploads/             # Upload foto profil
├── database/            # Script SQL
│   └── spk_ahp_dukcapil.sql
├── docs/                # Dokumentasi analisis & ERD
└── index.php            # Front controller / entry point
```

## Instalasi Database

1. Import file SQL:
   ```bash
   mysql -u root -p < database/spk_ahp_dukcapil.sql
   ```
2. Atau via phpMyAdmin: import `database/spk_ahp_dukcapil.sql`

## Kredensial Default

| Field    | Value     |
|----------|-----------|
| Username | admin     |
| Password | admin123  |

## Progress Pengembangan

- [x] Analisis kebutuhan sistem
- [x] Struktur folder
- [x] ERD & relasi tabel
- [x] Database MySQL
- [x] Login & Session
- [x] Dashboard
- [ ] CRUD Kriteria
- [ ] CRUD Alternatif
- [ ] Modul AHP
- [ ] Ranking
- [ ] Laporan
- [ ] Cetak PDF

## Dokumentasi

- [Analisis Kebutuhan](docs/01-analisis-kebutuhan-sistem.md)
- [ERD & Relasi Tabel](docs/02-erd-dan-relasi-tabel.md)
