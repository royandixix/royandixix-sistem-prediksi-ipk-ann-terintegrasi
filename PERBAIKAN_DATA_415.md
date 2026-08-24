# Perbaikan Data 415 Mahasiswa Teknik Informatika

Dataset penelitian sekarang memakai **filter program studi**, bukan lagi gabungan awalan NIM.

## Filter yang digunakan

- File master: `Akm20231.xlsx`
- Kode Prodi: `55201`
- Program Studi: Teknik Informatika
- Hasil filter: **415 mahasiswa**
- Pemeriksaan tambahan NIM: awalan `232`

Mahasiswa dari kode prodi lain tidak dipakai untuk memenuhi jumlah 415. Jika seorang mahasiswa Teknik Informatika tidak memiliki data pada semester berikutnya, mahasiswa tersebut tetap dipertahankan sebagai anggota populasi dan nilainya dibiarkan `NULL` pada semester yang tidak tersedia.

## Pemetaan variabel ANN

| Variabel | Sumber |
|---|---|
| IPS Semester 1 | `Akm20231.xlsx` → IP Semester |
| IPS Semester 2 | `Akm20232.xlsx` → IP Semester |
| IPS Semester 3 | `Data Mhs.xlsx` → IPS GANJIL2425 |
| IPS Semester 4 | `Data Mhs.xlsx` → IPS GENAP2425 |
| IPS Semester 5 | `Data Mhs.xlsx` → IPS GANJIL2526 |
| Target | `Data Mhs.xlsx` → IPK GENAP2526 |

Hasil integrasi saat ini:

- Populasi: **415** mahasiswa
- Data lengkap untuk training ANN: **340** mahasiswa
- Data belum lengkap: **75** mahasiswa
- Split default 80:20: **272 training** dan **68 testing**

## Terapkan pada database yang sekarang

```bash
php artisan migrate
php artisan db:seed --class=ResearchDatasetSeeder --force
php artisan optimize:clear
```

Atau cukup jalankan `php artisan thesis:setup` jika ingin migrasi, sinkronisasi dataset, dan training model dilakukan melalui perintah setup aplikasi.
