# eSPPD

Sistem Informasi Perjalanan Dinas untuk mengelola Surat Tugas, SPPD, rincian biaya, kwitansi, bukti perjalanan, laporan perjalanan, approval, dan arsip dokumen secara digital.

Dikembangkan oleh **Combrof Digital Solution**.

## Fitur Utama

- Dashboard monitoring Surat Tugas, SPPD, total biaya, status, pengajuan terbaru, dan approval tertunda.
- Manajemen akun pengguna: tambah, edit, hapus, role, dan relasi akun ke pegawai.
- Manajemen data pegawai.
- Surat Tugas/SPT dengan approval pimpinan dan PDF siap cetak.
- SPPD dari Surat Tugas yang sudah disetujui.
- Rincian biaya dengan kalkulasi otomatis realtime.
- Master Standar Biaya sebagai acuan tiket, hotel, uang harian, taxi, representatif, sumber dana, dan sub kegiatan.
- Kwitansi perjalanan dinas dengan format penuh yang bisa diedit.
- Upload bukti perjalanan: tiket, boarding pass, hotel, taxi, foto kegiatan, laporan, dan dokumen lain.
- Laporan perjalanan setelah pegawai kembali.
- Riwayat perubahan untuk template, pengaturan, SPT, SPPD, biaya, bukti, laporan, akun, dan master biaya.
- Setting sistem berbasis kategori: Profil, Surat & Nomor, Format Penuh, Cetak & Posisi, Kwitansi, dan Upload.
- Editor WYSIWYG TinyMCE untuk format penuh SPT, SPPD, dan Kwitansi.
- Preview format surat sebelum disimpan.
- Upload kop surat jadi.
- Review dan cetak PDF SPT, SPPD, dan Kwitansi.
- QR Code validasi dokumen.
- Laporan dan export Excel.
- Tampilan responsif untuk desktop, tablet, dan smartphone.
- Sidebar sticky di desktop dan menu geser di mobile.
- Branding aplikasi dengan ikon eSPPD dan teks Powered by Combrof Digital Solution.

## Role Pengguna

| Role | Akses Utama |
|---|---|
| Admin | Semua fitur, pengaturan, akun, master data, template, riwayat |
| Operator | Pegawai, Surat Tugas, SPPD, rincian biaya, upload bukti |
| Pimpinan | Review/approval Surat Tugas, laporan, riwayat tertentu |
| Bendahara | Rincian biaya, verifikasi biaya, bukti, laporan |
| Pegawai | Melihat dokumen miliknya, upload bukti, laporan perjalanan |

## Teknologi

- Laravel 12
- Livewire 3
- Bootstrap 5
- CoreUI
- DomPDF
- Endroid QRCode
- Laravel Excel
- TinyMCE
- SQLite untuk pengembangan
- MySQL direkomendasikan untuk produksi

## Persyaratan

- PHP sesuai kebutuhan Laravel 12
- Composer
- Node.js dan npm
- SQLite untuk development lokal, atau MySQL/MariaDB untuk produksi

## Instalasi Lokal

1. Install dependency PHP:

```bash
composer install
```

2. Salin file environment:

```bash
copy .env.example .env
```

3. Generate app key:

```bash
php artisan key:generate
```

4. Siapkan database sesuai `.env`.

Untuk SQLite, buat file database jika belum ada:

```bash
type nul > database\database.sqlite
```

5. Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

6. Buat storage link:

```bash
php artisan storage:link
```

7. Jalankan aplikasi:

```bash
php artisan serve
```

8. Buka aplikasi:

```text
http://127.0.0.1:8000
```

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@esppd.test | password |
| Operator | operator@esppd.test | password |
| Pimpinan | pimpinan@esppd.test | password |
| Bendahara | bendahara@esppd.test | password |
| Pegawai | pegawai@esppd.test | password |

## Alur Kerja Utama

1. Admin/operator mengisi data pegawai.
2. Admin/operator membuat Surat Tugas.
3. Surat Tugas diajukan ke pimpinan.
4. Pimpinan menyetujui atau menolak.
5. Jika disetujui, admin/operator membuat SPPD.
6. Admin/operator/bendahara mengisi rincian biaya.
7. Bendahara memverifikasi biaya.
8. SPT, SPPD, dan Kwitansi dapat direview dan dicetak.
9. Bukti perjalanan diupload ke detail SPPD.
10. Pegawai/admin mengisi laporan perjalanan.
11. Riwayat perubahan tercatat otomatis.

## Format Surat dan Kwitansi

Format dokumen dapat diedit melalui **Pengaturan > Format Penuh**.

Editor mendukung:

- Format teks dasar.
- Tabel.
- Alignment.
- Placeholder data dinamis.
- Preview PDF sebelum disimpan.

Contoh placeholder:

- `{kop_surat}`
- `{nomor_surat}`
- `{nomor_sppd}`
- `{nama_pegawai}`
- `{nip}`
- `{jabatan_pegawai}`
- `{tujuan}`
- `{tanggal_berangkat}`
- `{tanggal_kembali}`
- `{tabel_pegawai}`
- `{tabel_sppd}`
- `{catatan_perjalanan}`
- `{nilai_total}`
- `{terbilang}`
- `{tanggal_kwitansi_panjang}`

## Upload File

Fitur upload digunakan untuk:

- Logo instansi.
- Kop surat jadi.
- Bukti perjalanan.
- Lampiran pendukung.

File publik disimpan melalui Laravel Storage dan membutuhkan:

```bash
php artisan storage:link
```

## Pengujian

Jalankan test:

```bash
php artisan test
```

## Catatan Produksi

Sebelum dipakai di produksi:

- Gunakan database MySQL/MariaDB.
- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Gunakan web server seperti Nginx/Apache.
- Jalankan queue jika export besar atau proses berat ditambahkan.
- Atur backup database dan storage secara berkala.
- Pastikan permission folder `storage` dan `bootstrap/cache` benar.

## Struktur Modul

- `Pegawai`
- `Users/Akun`
- `Surat Tugas`
- `SPPD`
- `Rincian Biaya`
- `Master Standar Biaya`
- `Bukti Perjalanan`
- `Laporan Perjalanan`
- `Dokumen PDF`
- `Setting`
- `Riwayat Perubahan`
- `Laporan/Export`

## Status Implementasi

Versi saat ini sudah mencakup modul inti dan beberapa fitur lanjutan operasional, termasuk editor format penuh dokumen, upload bukti, laporan perjalanan, audit log, manajemen akun, responsive mobile, dan branding aplikasi.

