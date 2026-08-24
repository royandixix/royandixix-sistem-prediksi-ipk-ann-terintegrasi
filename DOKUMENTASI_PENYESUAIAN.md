# Dokumentasi Penyesuaian Dataset Teknik Informatika

## Populasi penelitian

Populasi penelitian dibentuk dari `Akm20231.xlsx` dengan melakukan filter **Kode Prodi = 55201 (Teknik Informatika)**. Dari 746 mahasiswa seluruh program studi pada file tersebut, hasil filter adalah tepat **415 mahasiswa Teknik Informatika angkatan 2023**.

NIM awalan `232` dipakai hanya sebagai pemeriksaan tambahan. Aplikasi tidak lagi menggabungkan NIM `235`, karena data tersebut berasal dari kode prodi lain.

## Integrasi semester

Data 415 mahasiswa master digabung berdasarkan NIM dengan:

- `Akm20231.xlsx` → IPS Semester 1
- `Akm20232.xlsx` → IPS Semester 2
- `Data Mhs.xlsx` GANJIL2425 → IPS Semester 3
- `Data Mhs.xlsx` GENAP2425 → IPS Semester 4
- `Data Mhs.xlsx` GANJIL2526 → IPS Semester 5
- `Data Mhs.xlsx` GENAP2526 → target IPK kumulatif Semester 6

Ketersediaan data:

- IPS 1: 415 mahasiswa
- IPS 2: 414 mahasiswa
- IPS 3: 377 mahasiswa
- IPS 4: 365 mahasiswa
- IPS 5: 357 mahasiswa
- Target IPK Semester 6: 345 mahasiswa
- Lengkap IPS 1-5 + target: **340 mahasiswa**

Data yang tidak lengkap tidak diubah menjadi 0 dan tidak diganti dengan mahasiswa dari program studi lain.

## Training ANN

Dari 340 data lengkap, konfigurasi default 80:20 menghasilkan:

- Training: 272 mahasiswa
- Testing: 68 mahasiswa
- Random seed: 42

## Sinkronisasi

```bash
php artisan migrate
php artisan db:seed --class=ResearchDatasetSeeder --force
php artisan optimize:clear
```

Sinkronisasi akan membersihkan record penelitian lama yang bukan bagian dari hasil filter Kode Prodi 55201 dan menonaktifkan model lama yang terhubung dengan dataset versi sebelumnya.
