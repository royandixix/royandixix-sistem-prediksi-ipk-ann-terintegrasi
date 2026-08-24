# Hasil Pengerjaan Integrasi Dataset

## Status

Aplikasi telah disesuaikan agar dataset penelitian difilter khusus **Teknik Informatika** menggunakan **Kode Prodi 55201**.

## Integrasi yang selesai

- Master populasi berasal dari `Akm20231.xlsx` dan menghasilkan tepat **415 mahasiswa** setelah filter Kode Prodi 55201.
- `Akm20232.xlsx` digunakan untuk IPS Semester 2.
- `Data Mhs.xlsx` digunakan untuk IPS Semester 3-5 dan target IPK Semester 6.
- Integrasi dilakukan berdasarkan NIM tanpa mengganti mahasiswa yang datanya hilang dengan mahasiswa dari prodi lain.
- IPS Semester 1 dan 2 sekarang berasal dari data asli, bukan estimasi.
- Tersedia **340 data lengkap** untuk training ANN; 75 data lainnya tetap tercatat sebagai populasi tetapi tidak digunakan untuk training.
- Default split ANN: 272 training dan 68 testing (80:20, seed 42).
- Nilai akademik disimpan dengan presisi hingga 8 angka desimal agar lebih sesuai dengan file sumber.
- Halaman Dataset menampilkan filter prodi, kelengkapan setiap variabel, jumlah data training/testing, dan berkas audit.

## Menjalankan pembaruan

```bash
php artisan migrate
php artisan db:seed --class=ResearchDatasetSeeder --force
php artisan optimize:clear
```

Jika ingin sekaligus melatih model:

```bash
php artisan thesis:setup
```
