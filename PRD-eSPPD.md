# PRD - eSPPD

## 1. Informasi Dokumen

| Item | Detail |
|---|---|
| Nama Sistem | eSPPD |
| Nama Tampilan | Sistem Informasi Perjalanan Dinas |
| Versi PRD | 2.0 |
| Status Dokumen | Sesuai implementasi berjalan |
| Platform | Web responsive desktop, tablet, dan smartphone |
| Backend | Laravel 12 |
| Frontend | Blade, Livewire 3, Bootstrap 5, CoreUI |
| Database | SQLite untuk pengembangan, MySQL/MariaDB untuk produksi |
| Developer | Combrof Digital Solution |

---

## 2. Ringkasan Produk

eSPPD adalah aplikasi administrasi perjalanan dinas untuk mengelola Surat Tugas/SPT, SPPD, rincian biaya, kwitansi, bukti perjalanan, laporan perjalanan, approval, audit log, dan dokumen cetak PDF dalam satu sistem.

Sistem menggantikan alur manual berbasis Word/Excel yang rawan nomor ganda, salah input, arsip tercecer, dan sulit dipantau. Aplikasi menyediakan workflow digital dari pembuatan pengajuan sampai pelaporan perjalanan dan pencetakan dokumen.

---

## 3. Tujuan

- Mempercepat pembuatan Surat Tugas, SPPD, dan Kwitansi.
- Mengurangi kesalahan input dan duplikasi nomor dokumen.
- Menyediakan rincian biaya dengan kalkulasi otomatis.
- Menyediakan master standar biaya sebagai acuan pengisian.
- Menyediakan dokumen PDF yang dapat direview dan dicetak.
- Menyediakan editor format surat penuh yang fleksibel.
- Menyimpan bukti perjalanan dan laporan perjalanan secara digital.
- Mencatat riwayat perubahan penting untuk kebutuhan audit.
- Menyediakan tampilan profesional dan responsif untuk desktop serta smartphone.

---

## 4. Ruang Lingkup

### 4.1 Termasuk

- Authentication dan role pengguna.
- Manajemen akun pengguna.
- Manajemen pegawai.
- Surat Tugas/SPT.
- SPPD.
- Rincian biaya.
- Master standar biaya.
- Approval pimpinan.
- Verifikasi bendahara.
- Kwitansi.
- Upload bukti perjalanan.
- Laporan perjalanan.
- Riwayat perubahan template/dokumen/master data.
- Pengaturan profil instansi.
- Pengaturan nomor dokumen.
- Upload logo dan kop surat jadi.
- Editor WYSIWYG untuk format penuh SPT, SPPD, dan Kwitansi.
- Preview format surat sebelum disimpan.
- Review dan cetak PDF dokumen.
- QR Code validasi.
- Dashboard.
- Laporan dan export Excel.
- Responsive layout smartphone.
- Branding aplikasi, favicon, dan powered by Combrof Digital Solution.

### 4.2 Tidak Termasuk Saat Ini

- Tanda tangan elektronik tersertifikasi PSrE.
- Integrasi SIPD/SIMDA atau sistem keuangan eksternal.
- Pembayaran otomatis ke rekening pegawai.
- Aplikasi native Android/iOS.
- Workflow disposisi bertingkat multi-unit.

---

## 5. Role dan Hak Akses

| Role | Deskripsi |
|---|---|
| Admin | Mengelola seluruh data, akun, setting, template, master biaya, dokumen, dan riwayat. |
| Operator | Membuat Surat Tugas, SPPD, rincian biaya, dan upload bukti. |
| Pimpinan | Melihat data, approval Surat Tugas, laporan, dan riwayat tertentu. |
| Bendahara | Mengelola/verifikasi rincian biaya, melihat bukti, dan laporan. |
| Pegawai | Melihat dokumen miliknya, upload bukti, dan mengisi laporan perjalanan. |

| Fitur | Admin | Operator | Pimpinan | Bendahara | Pegawai |
|---|---:|---:|---:|---:|---:|
| Dashboard | Ya | Ya | Ya | Ya | Terbatas |
| Akun Pengguna | Ya | Tidak | Tidak | Tidak | Tidak |
| Pegawai | Ya | Ya | Lihat | Lihat | Lihat terbatas |
| Surat Tugas | Ya | Ya | Approval | Lihat | Lihat milik sendiri |
| SPPD | Ya | Ya | Lihat | Lihat | Lihat milik sendiri |
| Rincian Biaya | Ya | Ya | Lihat | Ya | Lihat milik sendiri |
| Master Standar Biaya | Ya | Ya | Tidak | Ya | Tidak |
| Upload Bukti | Ya | Ya | Lihat | Ya | Milik sendiri |
| Laporan Perjalanan | Ya | Ya | Lihat | Lihat | Milik sendiri |
| Setting/Template | Ya | Tidak | Tidak | Tidak | Tidak |
| Riwayat Perubahan | Ya | Tidak | Ya | Tidak | Tidak |
| Cetak PDF | Ya | Ya | Ya | Ya | Milik sendiri |

---

## 6. Modul Sistem

### 6.1 Dashboard

Fitur:

- Total Surat Tugas.
- Total SPPD.
- Total biaya.
- Status Surat Tugas.
- Pengajuan terbaru.
- Approval tertunda.
- Tampilan kartu metrik dengan ikon.

Kriteria:

- Data sesuai role.
- Pegawai hanya melihat data miliknya.
- Tampilan responsif.

### 6.2 Akun Pengguna

Fitur:

- Daftar akun.
- Tambah akun.
- Edit akun.
- Hapus akun.
- Pilih role.
- Relasi akun dengan pegawai.
- Password wajib saat tambah dan opsional saat edit.

Aturan:

- Admin terakhir tidak boleh dihapus.
- User tidak boleh menghapus akun yang sedang dipakai.
- Role pegawai wajib dihubungkan dengan data pegawai.
- Email harus unik.

### 6.3 Pegawai

Fitur:

- CRUD pegawai.
- Data NIP, nama, pangkat, golongan, jabatan, unit kerja, telepon, email, status.
- Relasi pegawai ke akun pengguna.

Aturan:

- NIP unik.
- Pegawai nonaktif tidak direkomendasikan untuk pengajuan baru.

### 6.4 Surat Tugas/SPT

Fitur:

- Buat draft Surat Tugas.
- Generate nomor surat otomatis.
- Pilih pegawai yang ditugaskan.
- Ajukan ke pimpinan.
- Approval/penolakan pimpinan.
- Review dan cetak PDF SPT.
- QR Code validasi.

Aturan:

- Tanggal kembali tidak boleh lebih awal dari tanggal berangkat.
- Nomor surat unik.
- Surat Tugas yang sudah disetujui menjadi dasar pembuatan SPPD.

### 6.5 SPPD

Fitur:

- Buat SPPD dari Surat Tugas yang disetujui.
- Generate nomor SPPD otomatis.
- Data pegawai, tujuan, alat angkut, tanggal, dan pejabat terkait.
- Review dan cetak PDF SPPD sesuai format master.
- QR Code validasi.

Aturan:

- SPPD hanya dibuat dari Surat Tugas yang disetujui.
- Satu pegawai hanya memiliki satu SPPD untuk satu Surat Tugas.

### 6.6 Rincian Biaya

Fitur:

- Input biaya tiket pergi/pulang.
- Input hotel/penginapan.
- Input uang harian/lumpsum.
- Input taxi pergi/pulang.
- Input representatif.
- Input tanggal kwitansi, hotel, transportasi, maskapai, nomor tiket, booking, sub kegiatan, sumber dana, PPTK, dan keterangan.
- Tampilan dipisah per kategori.
- Kalkulasi realtime di halaman.
- Hitung ulang otomatis di backend.
- Verifikasi bendahara.

Aturan:

- Biaya tidak boleh negatif.
- Total dihitung dari komponen.
- Biaya yang sudah disetujui tidak dapat diedit.
- Nomor SPM, Nomor SP2D, Kode SPPD Depan, dan Kode SPPD Belakang tidak ditampilkan di halaman rincian biaya.

### 6.7 Master Standar Biaya

Fitur:

- Tambah, edit, hapus standar biaya.
- Data tujuan, provinsi, kategori, uang harian, hotel, taxi, representatif, tiket, sumber dana, dan sub kegiatan.
- Status aktif/nonaktif.
- Dapat diterapkan ke form rincian biaya.

Kriteria:

- Standar aktif muncul sebagai pilihan pada rincian biaya.
- Saat diterapkan, nilai biaya mengisi form dan kalkulasi realtime berjalan.

### 6.8 Kwitansi

Fitur:

- Preview kwitansi di browser.
- Cetak/PDF kwitansi.
- Format penuh kwitansi dapat diedit dari WYSIWYG.
- Tabel, posisi tanda tangan, dan rincian biaya dapat diatur dari editor.
- Terbilang otomatis.

Kriteria:

- Kwitansi mengikuti data SPPD dan rincian biaya.
- Placeholder biaya diganti otomatis saat cetak.

### 6.9 Upload Bukti Perjalanan

Fitur:

- Upload tiket.
- Upload boarding pass.
- Upload invoice hotel.
- Upload bukti taxi.
- Upload foto kegiatan.
- Upload laporan/dokumen pendukung.
- Lihat, buka, dan hapus bukti sesuai izin.

Aturan:

- Format file: PDF, JPG, JPEG, PNG, DOC, DOCX, XLS, XLSX.
- Ukuran maksimal 5 MB untuk bukti perjalanan.
- File disimpan melalui Laravel Storage.

### 6.10 Laporan Perjalanan

Fitur:

- Isi tanggal laporan.
- Isi hasil kegiatan.
- Isi kendala.
- Isi tindak lanjut.
- Isi catatan.
- Status draft, diajukan, selesai.
- Ringkasan laporan tampil di detail SPPD.

Aturan:

- Pegawai dapat mengisi laporan untuk SPPD miliknya.
- Admin/operator/bendahara/pimpinan dapat melihat sesuai role.

### 6.11 Riwayat Perubahan

Fitur:

- Mencatat perubahan pengaturan.
- Mencatat perubahan template.
- Mencatat pembuatan/perubahan/pembatalan SPT.
- Mencatat pembuatan/perubahan/status SPPD.
- Mencatat rincian biaya dan verifikasi.
- Mencatat master biaya.
- Mencatat upload/hapus bukti.
- Mencatat laporan perjalanan.
- Mencatat akun pengguna.

Data log:

- User.
- Kategori.
- Aksi.
- Ringkasan.
- Data sebelum.
- Data sesudah.
- Waktu.

### 6.12 Pengaturan Sistem

Kategori setting:

- Profil.
- Surat & Nomor.
- Format Penuh.
- Cetak & Posisi.
- Kwitansi.
- Upload.

Fitur:

- Profil instansi.
- Logo instansi.
- Upload kop surat jadi.
- Format nomor Surat Tugas.
- Format nomor SPPD.
- Pejabat penandatangan.
- Bendahara kwitansi.
- Margin dan posisi cetak.
- Font kop otomatis.
- Batas upload.
- Editor format penuh SPT.
- Editor format penuh SPPD.
- Editor format penuh Kwitansi.
- Review format SPT/SPPD/Kwitansi sebelum simpan.

### 6.13 Editor Format Penuh

Editor menggunakan TinyMCE dan mendukung:

- Teks.
- Bold, italic, underline.
- Alignment.
- Bullet/numbering.
- Tabel.
- Kode HTML terbatas.
- Placeholder data dinamis.

Placeholder utama:

- `{kop_surat}`
- `{nomor_surat}`
- `{nomor_sppd}`
- `{tanggal_surat}`
- `{tanggal_sppd}`
- `{nama_pegawai}`
- `{nama_pegawai_upper}`
- `{nip}`
- `{jabatan_pegawai}`
- `{unit_kerja}`
- `{tujuan}`
- `{maksud}`
- `{tanggal_berangkat}`
- `{tanggal_kembali}`
- `{tabel_pegawai}`
- `{tabel_sppd}`
- `{catatan_perjalanan}`
- `{tanda_tangan_penandatangan}`
- `{tanda_tangan_penandatangan_atas}`
- `{kwitansi_terima_dari}`
- `{jumlah_uang}`
- `{terbilang}`
- `{teks_pembayaran_kwitansi}`
- `{biaya_tiket_pergi}`
- `{biaya_tiket_pulang}`
- `{formula_penginapan}`
- `{biaya_penginapan}`
- `{formula_lumsum}`
- `{biaya_lumsum}`
- `{biaya_taxi}`
- `{formula_representatif}`
- `{biaya_representatif}`
- `{nilai_total}`
- `{tanggal_kwitansi_panjang}`

---

## 7. Alur Bisnis

### 7.1 Surat Tugas sampai SPPD

1. Operator/admin membuat Surat Tugas.
2. Operator/admin mengajukan Surat Tugas.
3. Pimpinan menyetujui atau menolak.
4. Jika disetujui, operator/admin membuat SPPD.
5. SPPD dapat direview dan dicetak.

### 7.2 Rincian Biaya dan Kwitansi

1. Operator/admin/bendahara membuka rincian biaya SPPD.
2. Jika tersedia, pilih master standar biaya.
3. Sistem mengisi nilai acuan ke form.
4. User melengkapi detail biaya.
5. Sistem menghitung total realtime dan backend.
6. Biaya diajukan.
7. Bendahara memverifikasi.
8. Kwitansi dapat direview dan dicetak.

### 7.3 Bukti dan Laporan

1. User mengupload bukti perjalanan pada detail SPPD.
2. Pegawai/admin mengisi laporan perjalanan.
3. Ringkasan laporan tampil di detail SPPD.
4. Riwayat perubahan tercatat otomatis.

---

## 8. Status Dokumen

| Status | Keterangan |
|---|---|
| draft | Dokumen masih disusun. |
| diajukan | Dokumen menunggu approval/verifikasi. |
| disetujui_pimpinan | Surat Tugas sudah disetujui pimpinan. |
| ditolak | Dokumen ditolak. |
| disetujui | Rincian biaya disetujui bendahara. |
| selesai | Proses administrasi selesai. |
| dibatalkan | Dokumen dibatalkan. |

---

## 9. Struktur Data Utama

### 9.1 `users`

- `id`
- `name`
- `email`
- `password`
- `role`
- `pegawai_id`
- timestamps

### 9.2 `pegawais`

- `id`
- `nip`
- `nama`
- `pangkat`
- `golongan`
- `jabatan`
- `unit_kerja`
- `no_telepon`
- `email`
- `status`
- soft deletes

### 9.3 `surat_tugas`

- `id`
- `nomor_surat`
- `tanggal_surat`
- `maksud_perjalanan`
- `tempat_berangkat`
- `tempat_tujuan`
- `tanggal_berangkat`
- `tanggal_kembali`
- `status`
- approval fields
- soft deletes

### 9.4 `sppds`

- `id`
- `surat_tugas_id`
- `pegawai_id`
- `nomor_sppd`
- `tanggal_sppd`
- `maksud_perjalanan`
- `alat_angkut`
- `tempat_berangkat`
- `tempat_tujuan`
- `tanggal_berangkat`
- `tanggal_kembali`
- `pejabat_pembuat_komitmen`
- `pejabat_pengesah`
- `status`
- soft deletes

### 9.5 `sppd_biayas`

- Detail tiket.
- Detail hotel.
- Detail uang harian/lumpsum.
- Detail taxi.
- Detail representatif.
- Total per kategori.
- Total akhir.
- Data kwitansi.
- Data transport/maskapai.
- Sub kegiatan, sumber dana, PPTK.
- Status verifikasi.

### 9.6 `standar_biayas`

- `tujuan`
- `provinsi`
- `kategori`
- `uang_harian`
- `hotel`
- `taxi_pergi`
- `taxi_pulang`
- `representatif`
- `tiket_pergi`
- `tiket_pulang`
- `sumber_dana`
- `sub_kegiatan`
- `aktif`

### 9.7 `sppd_buktis`

- `sppd_id`
- `jenis`
- `judul`
- `file_path`
- `file_name`
- `mime_type`
- `file_size`
- `catatan`
- `uploaded_by`

### 9.8 `sppd_laporans`

- `sppd_id`
- `tanggal_laporan`
- `hasil_kegiatan`
- `kendala`
- `tindak_lanjut`
- `catatan`
- `status`
- `submitted_by`
- `submitted_at`

### 9.9 `riwayat_perubahans`

- `user_id`
- `subject_type`
- `subject_id`
- `kategori`
- `aksi`
- `ringkasan`
- `data_sebelum`
- `data_sesudah`
- timestamps

### 9.10 `system_settings`

- `key`
- `value`
- `type`

---

## 10. Dokumen PDF

Dokumen yang tersedia:

- Surat Tugas/SPT.
- SPPD.
- Kwitansi.

Fitur dokumen:

- Review sebelum cetak.
- Cetak PDF.
- Kop surat otomatis atau kop surat jadi.
- Template penuh dari setting.
- QR Code validasi.
- Posisi dan margin dapat diatur.

---

## 11. UI/UX

Karakter tampilan:

- Profesional.
- Bersih.
- Cocok untuk aplikasi administrasi kantor.
- Sidebar sticky di desktop.
- Topbar sticky.
- Sidebar mobile berupa menu geser.
- User tampil di topbar dekat tombol keluar.
- Branding aplikasi memakai ikon eSPPD.
- Login menampilkan "Sistem Informasi Perjalanan Dinas".
- Footer login dan sidebar menampilkan "Powered by Combrof Digital Solution".

---

## 12. Teknologi

| Kebutuhan | Teknologi |
|---|---|
| Backend | Laravel 12 |
| Frontend | Blade + Livewire 3 |
| UI | Bootstrap 5 + CoreUI |
| Editor | TinyMCE |
| PDF | DomPDF |
| QR Code | Endroid QRCode |
| Excel | Laravel Excel |
| Database Dev | SQLite |
| Database Produksi | MySQL/MariaDB |
| Storage | Laravel Storage |

---

## 13. Kebutuhan Non-Fungsional

### 13.1 Keamanan

- Authentication wajib untuk fitur internal.
- Role-based authorization.
- Password hashed.
- CSRF aktif.
- Validasi upload.
- File disimpan lewat Storage.
- Audit log untuk aksi penting.

### 13.2 Performa

- Pagination pada daftar.
- Query dibatasi sesuai filter.
- Export Excel untuk laporan.
- File upload dibatasi ukuran.

### 13.3 Responsivitas

- Desktop dengan sidebar tetap.
- Tablet dan smartphone dengan sidebar geser.
- Topbar tetap terlihat.
- Tabel menggunakan wrapper responsif.

### 13.4 Audit

- Perubahan data penting dicatat.
- Riwayat menyimpan user, kategori, aksi, ringkasan, data sebelum, dan data sesudah.

---

## 14. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Nomor dokumen ganda | Dokumen tidak valid | Unique constraint dan service nomor dokumen |
| Format surat rusak saat diedit | PDF tidak rapi | Preview sebelum simpan dan sanitasi HTML |
| File upload tidak sesuai | Risiko keamanan | Validasi mime dan ukuran |
| Biaya tidak konsisten | Laporan salah | Kalkulasi realtime dan hitung ulang backend |
| User salah akses | Data bocor | Role middleware dan pembatasan pegawai |
| Perubahan tidak terlacak | Sulit audit | Riwayat perubahan |

---

## 15. Status Implementasi

Sudah diimplementasikan:

- Authentication.
- Role pengguna.
- Dashboard.
- Manajemen akun.
- Manajemen pegawai.
- Surat Tugas.
- Approval pimpinan.
- SPPD.
- Rincian biaya detail.
- Master standar biaya.
- Verifikasi bendahara.
- Kwitansi.
- Review/cetak SPT, SPPD, Kwitansi.
- Editor format penuh.
- Preview format sebelum simpan.
- Upload kop surat jadi.
- Upload bukti perjalanan.
- Laporan perjalanan.
- Riwayat perubahan.
- Laporan dan export Excel.
- QR Code validasi.
- Branding dan ikon aplikasi.
- Responsive mobile.

Belum termasuk:

- Tanda tangan elektronik tersertifikasi.
- Integrasi sistem eksternal.
- Mobile app native.
- Versioning template yang dapat dipilih ulang sebagai arsip versi.

---

## 16. Kriteria Sukses

- Admin dapat mengelola akun dan setting.
- Operator dapat membuat SPT dan SPPD.
- Pimpinan dapat approval digital.
- Bendahara dapat verifikasi biaya.
- Pegawai dapat melihat dokumen dan mengisi laporan miliknya.
- Template surat dan kwitansi bisa diedit tanpa kode.
- Dokumen bisa direview sebelum dicetak.
- Bukti perjalanan tersimpan digital.
- Riwayat perubahan tercatat.
- Aplikasi nyaman digunakan di desktop dan smartphone.

---

## 17. Penutup

PRD ini menjadi acuan produk eSPPD sesuai kondisi implementasi saat ini. Pengembangan lanjutan dapat difokuskan pada integrasi eksternal, tanda tangan elektronik, versioning template lanjutan, dan fitur backup/restore operasional.

---

## Dikembangkan Oleh

**Combrof Digital Solution**

