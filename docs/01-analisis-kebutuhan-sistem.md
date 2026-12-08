# Analisis Kebutuhan Sistem
## SPK Prioritas Layanan Administrasi Kependudukan — Metode AHP
### Dinas Kependudukan dan Pencatatan Sipil Kabupaten Agam

---

## 1. Latar Belakang Masalah

Dinas Dukcapil Kabupaten Agam melayani berbagai jenis layanan administrasi kependudukan. Keterbatasan sumber daya manusia dan waktu mendorong kebutuhan sistem yang objektif dalam menentukan **prioritas layanan** berdasarkan kriteria tertentu.

## 2. Tujuan Sistem

| No | Tujuan |
|----|--------|
| 1  | Menyediakan aplikasi web untuk pengelolaan data kriteria dan alternatif layanan |
| 2  | Memfasilitasi perbandingan berpasangan (pairwise comparison) sesuai metode AHP |
| 3  | Menghitung bobot kriteria, bobot alternatif, skor akhir, dan ranking otomatis |
| 4  | Memvalidasi konsistensi penilaian (CR ≤ 0,1) |
| 5  | Menyajikan hasil perhitungan, laporan, cetak PDF, dan export Excel |

## 3. Ruang Lingkup

### 3.1 Kriteria Penilaian
1. **Tingkat Urgensi** — Seberapa mendesak layanan tersebut perlu diprioritaskan
2. **Jumlah Pemohon** — Volume permintaan masyarakat
3. **Waktu Penyelesaian** — Estimasi durasi penyelesaian layanan
4. **Dampak Pelayanan** — Dampak terhadap kepuasan dan kebutuhan masyarakat

### 3.2 Alternatif Layanan
- KTP-el
- Kartu Keluarga
- Akta Kelahiran
- Akta Kematian
- Surat Keterangan Pindah

## 4. Aktor Sistem

| Aktor | Deskripsi |
|-------|-----------|
| **Admin** | Pengguna tunggal yang mengelola master data, menjalankan perhitungan AHP, dan melihat laporan |

> Sistem dirancang single-role (Admin) untuk kesederhanaan skripsi. Dapat dikembangkan menjadi multi-role di masa depan.

## 5. Kebutuhan Fungsional

### 5.1 Autentikasi
- Login admin dengan username & password
- Session management
- Logout
- Ganti password

### 5.2 Dashboard
- Statistik: jumlah kriteria, alternatif, penilaian/perhitungan, ranking terbaru
- Grafik Chart.js (distribusi skor, ranking)
- Ringkasan perhitungan terakhir

### 5.3 Master Data
- CRUD Kriteria (Create, Read, Update, Delete)
- CRUD Alternatif
- CRUD User (Admin)

### 5.4 Proses AHP — Kriteria
- Input matriks perbandingan berpasangan (skala Saaty 1–9)
- Perhitungan: matriks, normalisasi, priority vector, eigen value
- Consistency Index (CI) dan Consistency Ratio (CR)
- Validasi: CR harus ≤ 0,1 agar diterima

### 5.5 Proses AHP — Alternatif
- Matriks perbandingan alternatif **per kriteria**
- Normalisasi dan bobot alternatif per kriteria
- Skor akhir = Σ (bobot kriteria × bobot alternatif)
- Ranking otomatis (descending)

### 5.6 Hasil & Laporan
- Tampilan ranking final
- Detail langkah perhitungan
- Cetak PDF
- Export Excel
- Laporan kriteria, alternatif, dan ranking

### 5.7 Profil
- Lihat & edit profil admin
- Ganti password

## 6. Kebutuhan Non-Fungsional

| Aspek | Spesifikasi |
|-------|-------------|
| **Platform** | Web browser (Chrome, Firefox, Edge) |
| **Backend** | PHP Native 8.x |
| **Database** | MySQL 8.x / MariaDB |
| **Frontend** | Bootstrap 5, Font Awesome, DataTables, SweetAlert2, Chart.js |
| **Keamanan** | Prepared Statement (PDO), password hashing (bcrypt), session, validasi input |
| **Arsitektur** | MVC sederhana |
| **Responsif** | Mobile-friendly (Bootstrap grid) |

## 7. Alur Proses AHP

```
[Master Data] → [Buat Sesi Perhitungan]
       ↓
[Input Matriks Kriteria] → [Hitung Bobot Kriteria + CR]
       ↓ (CR ≤ 0,1?)
[Input Matriks Alternatif per Kriteria] → [Hitung Bobot Alternatif]
       ↓
[Hitung Skor Akhir & Ranking] → [Simpan Hasil]
       ↓
[Laporan / PDF / Excel]
```

## 8. Skala Perbandingan Saaty

| Nilai | Arti |
|-------|------|
| 1 | Sama penting |
| 2 | Sedikit lebih penting (intermediate) |
| 3 | Sedikit lebih penting |
| 4 | Lebih penting (intermediate) |
| 5 | Lebih penting |
| 6 | Sangat lebih penting (intermediate) |
| 7 | Sangat lebih penting |
| 8 | Mutlak lebih penting (intermediate) |
| 9 | Mutlak lebih penting |

Reciprocal: jika A dibanding B = n, maka B dibanding A = 1/n

## 9. Rumus AHP (Ringkas)

- **Normalisasi kolom:** `a_ij_norm = a_ij / Σ(a_kj)`
- **Priority Vector:** rata-rata baris matriks ternormalisasi
- **λ max:** rata-rata dari (Σ kolom matriks × bobot kriteria)
- **CI:** `(λ_max - n) / (n - 1)`
- **CR:** `CI / RI` (RI dari tabel random index)
- **Skor alternatif:** `Σ (w_kriteria × w_alternatif_k)`

## 10. Random Index (RI)

| n | RI |
|---|-----|
| 1 | 0.00 |
| 2 | 0.00 |
| 3 | 0.58 |
| 4 | 0.90 |
| 5 | 1.12 |
| 6 | 1.24 |
| 7 | 1.32 |
| 8 | 1.41 |
| 9 | 1.45 |
| 10 | 1.49 |

---

*Dokumen ini menjadi acuan pengembangan tahap berikutnya.*
