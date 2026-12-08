# ERD & Relasi Tabel
## SPK AHP — Dukcapil Kabupaten Agam

---

## Diagram ERD (Entity Relationship Diagram)

```
┌─────────────────┐
│     users       │
├─────────────────┤
│ PK id           │
│    username     │
│    password     │
│    nama_lengkap │
│    email        │
│    foto         │
│    created_at   │
│    updated_at   │
└────────┬────────┘
         │ 1
         │
         │ N
┌────────▼────────┐       ┌─────────────────┐
│   perhitungan   │       │    kriteria     │
├─────────────────┤       ├─────────────────┤
│ PK id           │       │ PK id           │
│ FK user_id      │       │    kode         │
│    judul        │       │    nama         │
│    tanggal      │       │    deskripsi    │
│    status       │       │    is_active    │
│    cr_kriteria  │       │    created_at   │
│    ci_kriteria  │       │    updated_at   │
│    lambda_max   │       └────────┬────────┘
│    is_konsisten │                │
│    created_at   │                │
│    updated_at   │                │
└────────┬────────┘                │
         │                         │
    ┌────┴────┬──────────────┬──────┴──────┬────────────────┐
    │         │              │             │                │
    │ N       │ N            │ N           │ N              │ N
┌───▼─────────▼──┐  ┌────────▼────────┐  ┌──▼───────────────▼──┐
│ perbandingan   │  │  bobot_kriteria │  │ perbandingan        │
│ _kriteria      │  ├─────────────────┤  │ _alternatif         │
├────────────────┤  │ PK id           │  ├─────────────────────┤
│ PK id          │  │ FK perhitungan  │  │ PK id               │
│ FK perhitungan │  │ FK kriteria_id  │  │ FK perhitungan_id   │
│ FK kriteria_1  │  │    bobot        │  │ FK kriteria_id      │
│ FK kriteria_2  │  │    priority_vec │  │ FK alternatif_1     │
│    nilai       │  └─────────────────┘  │ FK alternatif_2     │
└────────────────┘                     │    nilai            │
                                       └──────────┬──────────┘
                                                  │
         ┌─────────────────┐                      │
         │   alternatif    │                      │
         ├─────────────────┤           ┌──────────▼──────────┐
         │ PK id           │           │  bobot_alternatif   │
         │    kode         │           ├─────────────────────┤
         │    nama         │           │ PK id               │
         │    deskripsi    │           │ FK perhitungan_id   │
         │    is_active    │           │ FK kriteria_id      │
         │    created_at   │           │ FK alternatif_id    │
         │    updated_at   │           │    bobot            │
         └────────┬────────┘           └─────────────────────┘
                  │
                  │ N
         ┌────────▼────────┐
         │ hasil_ranking   │
         ├─────────────────┤
         │ PK id           │
         │ FK perhitungan  │
         │ FK alternatif   │
         │    skor_akhir   │
         │    ranking      │
         └─────────────────┘
```

---

## Penjelasan Entitas

### 1. `users`
Menyimpan data akun administrator sistem.

### 2. `kriteria`
Master data kriteria penilaian AHP (Tingkat Urgensi, Jumlah Pemohon, dll).

### 3. `alternatif`
Master data alternatif layanan (KTP-el, KK, Akta Kelahiran, dll).

### 4. `perhitungan`
Header/sesi setiap proses perhitungan AHP. Satu sesi = satu siklus lengkap (kriteria + alternatif + ranking).

### 5. `perbandingan_kriteria`
Nilai perbandingan berpasangan antar kriteria dalam satu sesi perhitungan.

### 6. `bobot_kriteria`
Hasil perhitungan bobot (priority vector) tiap kriteria setelah normalisasi.

### 7. `perbandingan_alternatif`
Nilai perbandingan berpasangan antar alternatif **per kriteria** dalam satu sesi.

### 8. `bobot_alternatif`
Bobot alternatif terhadap masing-masing kriteria.

### 9. `hasil_ranking`
Skor akhir dan urutan ranking alternatif per sesi perhitungan.

---

## Relasi Antar Tabel

| Relasi | Tipe | Keterangan |
|--------|------|------------|
| `users` → `perhitungan` | 1:N | Satu admin dapat membuat banyak sesi perhitungan |
| `perhitungan` → `perbandingan_kriteria` | 1:N | Satu sesi punya banyak pasangan perbandingan kriteria |
| `perhitungan` → `bobot_kriteria` | 1:N | Satu sesi punya bobot per kriteria |
| `perhitungan` → `perbandingan_alternatif` | 1:N | Satu sesi punya banyak perbandingan alternatif |
| `perhitungan` → `bobot_alternatif` | 1:N | Bobot alternatif per kriteria per sesi |
| `perhitungan` → `hasil_ranking` | 1:N | Hasil ranking per alternatif per sesi |
| `kriteria` → `perbandingan_kriteria` | N:M | Via `kriteria_1_id` dan `kriteria_2_id` |
| `kriteria` → `perbandingan_alternatif` | 1:N | Perbandingan alternatif dikelompokkan per kriteria |
| `alternatif` → `perbandingan_alternatif` | N:M | Via `alternatif_1_id` dan `alternatif_2_id` |
| `alternatif` → `hasil_ranking` | 1:N | Satu alternatif bisa muncul di banyak sesi |

---

## Cardinality Summary

```
users (1) ──────< (N) perhitungan
kriteria (N) ───< (N) perbandingan_kriteria >── (N) kriteria
alternatif (N) ─< (N) perbandingan_alternatif >── (N) alternatif
perhitungan (1) ─< (N) bobot_kriteria >── (1) kriteria
perhitungan (1) ─< (N) bobot_alternatif >── (1) kriteria + (1) alternatif
perhitungan (1) ─< (N) hasil_ranking >── (1) alternatif
```

---

## Index & Constraint

- Semua FK menggunakan `ON DELETE CASCADE` pada tabel transaksi (perhitungan dan turunannya)
- Master data (`kriteria`, `alternatif`) menggunakan `ON DELETE RESTRICT` agar tidak terhapus jika masih direferensi
- Unique constraint pada pasangan perbandingan untuk mencegah duplikasi
- Index pada kolom FK untuk performa query

---

*File SQL implementasi: `database/spk_ahp_dukcapil.sql`*
