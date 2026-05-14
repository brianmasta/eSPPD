# PRD - eSPPD (Electronic Surat Perintah Perjalanan Dinas)

## 1. Informasi Dokumen

| Item | Detail |
|---|---|
| Nama Sistem | eSPPD |
| Kepanjangan | Electronic Surat Perintah Perjalanan Dinas |
| Versi PRD | 1.1 |
| Status Dokumen | Draft siap implementasi |
| Platform | Web, dengan opsi Desktop |
| Framework Backend | Laravel 12 |
| Framework Frontend | Livewire 3 |
| UI Framework | Bootstrap 5 + CoreUI |
| Database | MySQL untuk produksi, SQLite untuk pengembangan/testing |
| Developer | Combrof Digital Solution |

---

## 2. Latar Belakang

eSPPD merupakan sistem digital untuk pengelolaan administrasi perjalanan dinas pada instansi pemerintah secara terintegrasi.

Sistem ini dibuat untuk menggantikan proses manual menggunakan Microsoft Word dan Excel yang sering menyebabkan:

- Kesalahan input data.
- Nomor surat ganda.
- Arsip sulit dicari.
- Proses persetujuan lambat.
- Rekap anggaran tidak otomatis.
- Monitoring perjalanan dinas tidak realtime.
- Risiko kehilangan dokumen fisik atau file lokal.

Dengan eSPPD, seluruh proses perjalanan dinas dapat dilakukan secara digital mulai dari pembuatan surat tugas, SPPD, rincian biaya, approval, pencetakan dokumen, hingga penyimpanan arsip digital.

---

## 3. Tujuan Sistem

- Mempermudah pengelolaan perjalanan dinas.
- Mempercepat proses administrasi dan persetujuan.
- Mengotomatisasi nomor surat tugas dan nomor SPPD.
- Menyediakan arsip digital terpusat.
- Mempermudah monitoring anggaran perjalanan dinas.
- Mengurangi kesalahan input dan duplikasi data.
- Menyediakan laporan perjalanan dinas secara realtime.
- Menyediakan dokumen PDF yang konsisten dan siap cetak.
- Menyediakan validasi dokumen melalui QR Code.

---

## 4. Ruang Lingkup

### 4.1 Termasuk Dalam Sistem

- Manajemen user dan role.
- Manajemen data pegawai.
- Pembuatan dan pengelolaan surat tugas.
- Pembuatan dan pengelolaan SPPD.
- Pengelolaan rincian biaya perjalanan dinas.
- Approval bertahap oleh pimpinan dan bendahara.
- Upload dan pengelolaan lampiran/arsip digital.
- Cetak dokumen PDF.
- Pengaturan template surat tugas, SPPD, dan kwitansi.
- Upload kop surat siap pakai.
- QR Code untuk validasi dokumen.
- Laporan dan export data.
- Dashboard monitoring.

### 4.2 Tidak Termasuk Pada Versi Awal

- Integrasi dengan sistem keuangan eksternal.
- Tanda tangan elektronik tersertifikasi PSrE.
- Reimbursement otomatis ke rekening pegawai.
- Mobile app native Android/iOS.
- Integrasi absensi, kepegawaian nasional, atau SIMDA/SIPD.

---

## 5. Pengguna dan Hak Akses

| Role | Deskripsi |
|---|---|
| Admin | Mengelola konfigurasi sistem, user, role, data master, dan seluruh data transaksi. |
| Operator | Membuat surat tugas, SPPD, rincian biaya, dan mengelola arsip dokumen. |
| Pimpinan | Meninjau dan menyetujui/menolak pengajuan perjalanan dinas. |
| Bendahara | Memverifikasi rincian biaya dan menyetujui/menolak pembiayaan perjalanan dinas. |
| Pegawai | Melihat riwayat perjalanan dinas dan mengunduh dokumen miliknya. |

### 5.1 Matriks Hak Akses

| Fitur | Admin | Operator | Pimpinan | Bendahara | Pegawai |
|---|---:|---:|---:|---:|---:|
| Dashboard | Ya | Ya | Ya | Ya | Terbatas |
| Kelola User | Ya | Tidak | Tidak | Tidak | Tidak |
| Kelola Pegawai | Ya | Ya | Lihat | Lihat | Lihat diri sendiri |
| Buat Surat Tugas | Ya | Ya | Tidak | Tidak | Tidak |
| Edit Surat Tugas Draft | Ya | Ya | Tidak | Tidak | Tidak |
| Approval Pimpinan | Ya | Tidak | Ya | Tidak | Tidak |
| Buat SPPD | Ya | Ya | Tidak | Tidak | Tidak |
| Kelola Rincian Biaya | Ya | Ya | Lihat | Ya | Lihat milik sendiri |
| Approval Bendahara | Ya | Tidak | Tidak | Ya | Tidak |
| Upload Arsip | Ya | Ya | Tidak | Ya | Terbatas |
| Cetak PDF | Ya | Ya | Ya | Ya | Milik sendiri |
| Laporan | Ya | Ya | Ya | Ya | Terbatas |

---

## 6. Teknologi yang Digunakan

| Kebutuhan | Teknologi |
|---|---|
| Backend | Laravel 12 |
| Frontend interaktif | Livewire 3 |
| UI | Bootstrap 5 + CoreUI |
| Database produksi | MySQL |
| Database pengembangan/testing | SQLite |
| PDF Generator | Laravel DomPDF |
| QR Code | Endroid QRCode |
| Export Excel | Laravel Excel |
| Build tools | Vite |
| Opsi desktop | NativePHP + Electron |

Laravel digunakan untuk routing, authentication, authorization, ORM Eloquent, validation, file storage, queue/job, logging, dan security. Livewire digunakan untuk membangun antarmuka CRUD dan approval yang responsif tanpa JavaScript kompleks.

---

## 7. Arsitektur Sistem

```text
User
|-- Browser / Desktop Shell
    |-- Livewire 3 Components
    |-- Bootstrap 5 + CoreUI
        |-- Laravel 12 Application
            |-- Authentication & Authorization
            |-- Business Services
            |-- Eloquent Models
            |-- File Storage
            |-- PDF / QR / Excel Services
                |-- MySQL / SQLite Database
                |-- Local / Public / Private Storage
```

### 7.1 Prinsip Arsitektur

- Server-side rendering dan interaktivitas utama menggunakan Livewire.
- Setiap aksi penting divalidasi di backend.
- Hak akses menggunakan policy/gate Laravel.
- Dokumen yang sudah disetujui tidak boleh diubah tanpa mekanisme revisi.
- File arsip disimpan melalui Laravel Storage, bukan path manual.
- Nomor surat dan SPPD dibuat melalui service khusus agar tidak terjadi duplikasi.

---

## 8. Modul Sistem

### 8.1 Dashboard

Fitur:

- Menampilkan total surat tugas.
- Menampilkan total SPPD.
- Menampilkan total biaya perjalanan dinas.
- Menampilkan status pengajuan: draft, pending, disetujui, ditolak, selesai.
- Grafik perjalanan dinas per bulan.
- Daftar pengajuan terbaru.
- Daftar approval yang perlu ditindaklanjuti sesuai role.

Kriteria penerimaan:

- Data dashboard berubah sesuai data transaksi terbaru.
- User hanya melihat data sesuai hak aksesnya.
- Admin dapat melihat ringkasan seluruh instansi.

### 8.2 Master Pegawai

Fitur:

- Tambah, edit, hapus nonaktif, dan lihat detail pegawai.
- Pencarian berdasarkan nama, NIP, jabatan, dan unit kerja.
- Import pegawai dari Excel.
- Export data pegawai ke Excel/PDF.
- Relasi pegawai dengan akun user.

Data minimal:

- NIP.
- Nama.
- Pangkat/golongan.
- Jabatan.
- Unit kerja.
- Nomor telepon.
- Email.
- Status aktif/nonaktif.

Kriteria penerimaan:

- NIP harus unik.
- Pegawai nonaktif tidak dapat dipilih untuk pengajuan baru.
- Import Excel menampilkan ringkasan data berhasil dan gagal.

### 8.3 Surat Tugas

Fitur:

- Membuat surat tugas.
- Generate nomor surat otomatis.
- Memilih satu atau beberapa pegawai yang ditugaskan.
- Mengisi maksud perjalanan, tujuan, tanggal berangkat, dan tanggal kembali.
- Simpan sebagai draft.
- Ajukan ke pimpinan.
- Cetak PDF setelah disetujui.
- QR Code validasi dokumen.

Aturan bisnis:

- Tanggal kembali tidak boleh lebih awal dari tanggal berangkat.
- Nomor surat tidak boleh ganda.
- Surat tugas yang sudah diajukan tidak dapat diedit kecuali dikembalikan/ditolak.
- Surat tugas yang sudah disetujui menjadi dasar pembuatan SPPD.

Kriteria penerimaan:

- Sistem dapat membuat nomor surat otomatis berdasarkan format yang dikonfigurasi.
- PDF surat tugas menampilkan data pegawai, tujuan, tanggal, dan QR Code.
- Status berubah sesuai proses approval.

### 8.4 SPPD

Fitur:

- Membuat SPPD dari surat tugas yang disetujui.
- Generate nomor SPPD otomatis.
- Mengisi detail perjalanan, alat angkut, tempat berangkat, tempat tujuan, tanggal, dan pejabat terkait.
- Cetak PDF SPPD.
- QR Code validasi dokumen.

Aturan bisnis:

- SPPD hanya dapat dibuat dari surat tugas yang sudah disetujui.
- Satu surat tugas dapat memiliki beberapa SPPD jika terdapat beberapa pegawai.
- Setiap pegawai dalam surat tugas dapat memiliki satu SPPD utama.
- Tanggal SPPD harus berada dalam rentang tanggal surat tugas, kecuali admin mengizinkan pengecualian.

Kriteria penerimaan:

- Nomor SPPD unik.
- Data SPPD otomatis mengambil data dasar dari surat tugas.
- PDF SPPD dapat dicetak setelah status valid.

### 8.5 Rincian Biaya

Fitur:

- Input uang harian.
- Input transport lokal.
- Input tiket.
- Input penginapan.
- Input biaya lainnya.
- Hitung total biaya otomatis.
- Verifikasi oleh bendahara.
- Cetak rincian biaya.
- Cetak kwitansi pembayaran/perjalanan dinas.

Aturan bisnis:

- Total biaya dihitung otomatis dari seluruh komponen biaya.
- Nilai biaya tidak boleh negatif.
- Rincian biaya yang sudah diverifikasi tidak dapat diedit oleh operator tanpa pembukaan revisi.
- Bendahara dapat menyetujui atau menolak rincian biaya dengan catatan.
- Kwitansi hanya dapat dicetak setelah rincian biaya diverifikasi atau sesuai hak khusus admin/bendahara.

Kriteria penerimaan:

- Total biaya selalu konsisten dengan item biaya.
- Perubahan biaya terekam pada log aktivitas.
- Bendahara melihat daftar biaya yang menunggu verifikasi.
- PDF kwitansi menggunakan template teks kwitansi dan kop surat yang aktif.

### 8.6 Approval

Alur utama:

```text
Draft -> Diajukan -> Disetujui Pimpinan -> Diverifikasi Bendahara -> Selesai
                 \-> Ditolak
```

Fitur:

- Approval pimpinan untuk surat tugas.
- Approval/verifikasi bendahara untuk rincian biaya.
- Catatan persetujuan atau penolakan.
- Riwayat approval.
- Filter daftar approval berdasarkan status.

Aturan bisnis:

- Operator membuat draft dan mengajukan dokumen.
- Pimpinan dapat menyetujui atau menolak surat tugas.
- Bendahara memverifikasi biaya setelah surat tugas disetujui.
- Dokumen yang ditolak dapat direvisi oleh operator dan diajukan ulang.
- Semua aksi approval harus menyimpan waktu, user, status, dan catatan.

Kriteria penerimaan:

- User tidak dapat melakukan approval di luar rolenya.
- Riwayat approval terlihat di detail pengajuan.
- Status dokumen berubah otomatis setelah approval.

### 8.7 Arsip Digital

Fitur:

- Upload lampiran pendukung.
- Preview dokumen PDF/gambar.
- Download dokumen.
- Kategori dokumen: surat tugas, SPPD, kuitansi, tiket, hotel, laporan perjalanan, dan lainnya.
- Pengaturan visibilitas dokumen sesuai role.

Aturan bisnis:

- File harus memiliki tipe yang diizinkan.
- Ukuran file maksimal mengikuti konfigurasi sistem.
- File arsip tidak boleh diakses tanpa izin.
- Penghapusan arsip penting menggunakan soft delete.

Kriteria penerimaan:

- File berhasil tersimpan dan dapat diunduh oleh user berwenang.
- Preview tampil untuk PDF dan gambar.
- Sistem menolak file yang tidak sesuai format/ukuran.

### 8.8 Laporan

Fitur:

- Rekap perjalanan dinas berdasarkan periode.
- Rekap biaya berdasarkan periode.
- Rekap perjalanan per pegawai.
- Rekap perjalanan per unit kerja.
- Rekap status approval.
- Export Excel.
- Export PDF.

Filter minimal:

- Periode tanggal.
- Pegawai.
- Unit kerja.
- Status.
- Tujuan.

Kriteria penerimaan:

- Hasil laporan sesuai filter.
- Export Excel dan PDF menghasilkan data yang sama dengan tampilan.
- User hanya dapat mengekspor data sesuai hak aksesnya.

### 8.9 Pengaturan Sistem

Fitur:

- Profil instansi.
- Format nomor surat tugas.
- Format nomor SPPD.
- Format nomor kwitansi.
- Pejabat penandatangan.
- Batas ukuran upload.
- Logo instansi.
- Upload kop surat siap pakai.
- Template teks surat tugas.
- Template teks SPPD.
- Template teks kwitansi.

Template teks surat tugas minimal:

- Judul Surat Tugas.
- Kalimat Pembuka.
- Kalimat Penugasan.
- Kalimat Penutup.

Template teks SPPD minimal:

- Judul SPPD.
- Teks Pemeriksaan SPPD.
- Teks Perhatian SPPD.

Template teks kwitansi minimal:

- Judul Kwitansi.
- Kalimat penerimaan pembayaran.
- Kalimat uraian pembayaran.
- Kalimat penutup/validasi kwitansi.

Aturan kop surat:

- Admin dapat mengupload kop surat yang sudah jadi sebagai gambar atau PDF/image hasil desain.
- Kop surat digunakan sebagai header dokumen PDF resmi.
- Sistem tidak perlu membangun ulang kop surat dari logo dan teks instansi jika file kop sudah tersedia.
- Template dokumen tetap dapat menggunakan profil instansi untuk kebutuhan data dinamis di isi dokumen.

Kriteria penerimaan:

- Perubahan konfigurasi langsung digunakan pada dokumen baru.
- Dokumen lama tetap mempertahankan nomor dan data saat dibuat.
- Admin dapat mengubah teks template tanpa mengubah kode aplikasi.
- Preview template menampilkan hasil sesuai kop surat dan teks yang tersimpan.
- Upload kop surat menolak file yang tidak sesuai tipe dan ukuran konfigurasi.

---

## 9. Alur Proses Bisnis

### 9.1 Pembuatan Surat Tugas

1. Operator membuat draft surat tugas.
2. Operator memilih pegawai yang ditugaskan.
3. Operator mengisi detail perjalanan.
4. Sistem membuat nomor surat atau menyimpan nomor saat pengajuan, sesuai konfigurasi.
5. Operator mengajukan surat tugas.
6. Pimpinan menyetujui atau menolak.
7. Jika disetujui, surat tugas dapat dicetak dan digunakan untuk membuat SPPD.
8. Jika ditolak, operator dapat merevisi dan mengajukan ulang.

### 9.2 Pembuatan SPPD dan Biaya

1. Operator memilih surat tugas yang sudah disetujui.
2. Sistem membuat SPPD untuk pegawai yang dipilih.
3. Operator melengkapi detail perjalanan.
4. Operator mengisi rincian biaya.
5. Bendahara memverifikasi rincian biaya.
6. Jika disetujui bendahara, status SPPD menjadi selesai.
7. Dokumen dapat dicetak dan disimpan sebagai arsip.

---

## 10. Status Dokumen

| Status | Keterangan |
|---|---|
| draft | Dokumen masih disusun dan belum diajukan. |
| diajukan | Dokumen menunggu approval. |
| disetujui_pimpinan | Surat tugas sudah disetujui pimpinan. |
| ditolak | Dokumen ditolak dan perlu revisi jika akan diajukan ulang. |
| diverifikasi_bendahara | Biaya sudah diverifikasi bendahara. |
| selesai | Proses perjalanan dinas selesai secara administrasi. |
| dibatalkan | Dokumen dibatalkan oleh user berwenang. |

---

## 11. Format Nomor Dokumen

Format nomor disarankan dapat dikonfigurasi oleh admin.

Contoh format surat tugas:

```text
ST/{nomor_urut}/{kode_instansi}/{bulan_romawi}/{tahun}
```

Contoh format SPPD:

```text
SPPD/{nomor_urut}/{kode_instansi}/{bulan_romawi}/{tahun}
```

Aturan:

- Nomor urut reset per tahun atau per bulan sesuai konfigurasi.
- Nomor harus unik.
- Nomor final sebaiknya dikunci saat dokumen diajukan agar tidak berubah.
- Sistem harus menangani pembuatan nomor secara aman saat ada beberapa user membuat dokumen bersamaan.

---

## 12. Struktur Database

Struktur berikut adalah rancangan awal dan dapat disesuaikan saat implementasi migration Laravel.

### 12.1 Tabel `users`

```sql
id BIGINT PRIMARY KEY
name VARCHAR(255)
email VARCHAR(255) UNIQUE
password VARCHAR(255)
role ENUM('admin','operator','pimpinan','bendahara','pegawai')
pegawai_id BIGINT NULL
email_verified_at TIMESTAMP NULL
remember_token VARCHAR(100) NULL
created_at TIMESTAMP
updated_at TIMESTAMP
```

### 12.2 Tabel `pegawais`

```sql
id BIGINT PRIMARY KEY
nip VARCHAR(50) UNIQUE
nama VARCHAR(255)
pangkat VARCHAR(100) NULL
golongan VARCHAR(50) NULL
jabatan VARCHAR(255)
unit_kerja VARCHAR(255)
no_telepon VARCHAR(50) NULL
email VARCHAR(255) NULL
status ENUM('aktif','nonaktif') DEFAULT 'aktif'
created_at TIMESTAMP
updated_at TIMESTAMP
deleted_at TIMESTAMP NULL
```

### 12.3 Tabel `surat_tugas`

```sql
id BIGINT PRIMARY KEY
nomor_surat VARCHAR(255) UNIQUE
tanggal_surat DATE
maksud_perjalanan TEXT
tempat_berangkat VARCHAR(255) NULL
tempat_tujuan VARCHAR(255)
tanggal_berangkat DATE
tanggal_kembali DATE
status VARCHAR(50)
created_by BIGINT
approved_by BIGINT NULL
approved_at TIMESTAMP NULL
rejected_by BIGINT NULL
rejected_at TIMESTAMP NULL
catatan TEXT NULL
created_at TIMESTAMP
updated_at TIMESTAMP
deleted_at TIMESTAMP NULL
```

### 12.4 Tabel `surat_tugas_pegawai`

```sql
id BIGINT PRIMARY KEY
surat_tugas_id BIGINT
pegawai_id BIGINT
peran VARCHAR(100) NULL
created_at TIMESTAMP
updated_at TIMESTAMP
```

### 12.5 Tabel `sppds`

```sql
id BIGINT PRIMARY KEY
surat_tugas_id BIGINT
pegawai_id BIGINT
nomor_sppd VARCHAR(255) UNIQUE
tanggal_sppd DATE
maksud_perjalanan TEXT
alat_angkut VARCHAR(255)
tempat_berangkat VARCHAR(255) NULL
tempat_tujuan VARCHAR(255)
tanggal_berangkat DATE
tanggal_kembali DATE
status VARCHAR(50)
created_by BIGINT
created_at TIMESTAMP
updated_at TIMESTAMP
deleted_at TIMESTAMP NULL
```

### 12.6 Tabel `sppd_biayas`

```sql
id BIGINT PRIMARY KEY
sppd_id BIGINT
uang_harian DECIMAL(15,2) DEFAULT 0
transport DECIMAL(15,2) DEFAULT 0
penginapan DECIMAL(15,2) DEFAULT 0
tiket DECIMAL(15,2) DEFAULT 0
biaya_lainnya DECIMAL(15,2) DEFAULT 0
total_biaya DECIMAL(15,2) DEFAULT 0
status_verifikasi VARCHAR(50) DEFAULT 'draft'
verified_by BIGINT NULL
verified_at TIMESTAMP NULL
catatan_verifikasi TEXT NULL
created_at TIMESTAMP
updated_at TIMESTAMP
```

### 12.7 Tabel `approval_logs`

```sql
id BIGINT PRIMARY KEY
approvable_type VARCHAR(255)
approvable_id BIGINT
user_id BIGINT
role VARCHAR(50)
aksi ENUM('ajukan','setujui','tolak','revisi','batalkan')
status_sebelum VARCHAR(50) NULL
status_sesudah VARCHAR(50)
catatan TEXT NULL
created_at TIMESTAMP
updated_at TIMESTAMP
```

### 12.8 Tabel `arsip_dokumens`

```sql
id BIGINT PRIMARY KEY
arsipable_type VARCHAR(255)
arsipable_id BIGINT
kategori VARCHAR(100)
nama_file VARCHAR(255)
path_file VARCHAR(500)
mime_type VARCHAR(100)
ukuran_file BIGINT
uploaded_by BIGINT
created_at TIMESTAMP
updated_at TIMESTAMP
deleted_at TIMESTAMP NULL
```

### 12.9 Tabel `system_settings`

```sql
id BIGINT PRIMARY KEY
key VARCHAR(255) UNIQUE
value TEXT NULL
type VARCHAR(50) DEFAULT 'string'
created_at TIMESTAMP
updated_at TIMESTAMP
```

### 12.10 Tabel `document_templates`

```sql
id BIGINT PRIMARY KEY
kode VARCHAR(100) UNIQUE
nama VARCHAR(255)
jenis ENUM('surat_tugas','sppd','kwitansi')
konten JSON
is_active BOOLEAN DEFAULT TRUE
created_by BIGINT NULL
updated_by BIGINT NULL
created_at TIMESTAMP
updated_at TIMESTAMP
```

Contoh struktur `konten` untuk surat tugas:

```json
{
  "judul": "SURAT TUGAS",
  "kalimat_pembuka": "...",
  "kalimat_penugasan": "...",
  "kalimat_penutup": "..."
}
```

Contoh struktur `konten` untuk SPPD:

```json
{
  "judul": "SURAT PERINTAH PERJALANAN DINAS",
  "teks_pemeriksaan": "...",
  "teks_perhatian": "..."
}
```

Contoh struktur `konten` untuk kwitansi:

```json
{
  "judul": "KWITANSI",
  "kalimat_penerimaan": "...",
  "kalimat_uraian": "...",
  "kalimat_penutup": "..."
}
```

### 12.11 Tabel `document_assets`

```sql
id BIGINT PRIMARY KEY
jenis ENUM('kop_surat','logo','stempel','tanda_tangan')
nama VARCHAR(255)
path_file VARCHAR(500)
mime_type VARCHAR(100)
ukuran_file BIGINT
is_active BOOLEAN DEFAULT TRUE
uploaded_by BIGINT
created_at TIMESTAMP
updated_at TIMESTAMP
deleted_at TIMESTAMP NULL
```

---

## 13. Relasi Data Utama

- `users.pegawai_id` berelasi opsional ke `pegawais.id`.
- `surat_tugas` memiliki banyak `pegawai` melalui `surat_tugas_pegawai`.
- `surat_tugas` memiliki banyak `sppds`.
- `sppds` dimiliki oleh satu `surat_tugas` dan satu `pegawai`.
- `sppds` memiliki satu `sppd_biayas`.
- `approval_logs` bersifat polymorphic agar dapat mencatat approval surat tugas dan biaya.
- `arsip_dokumens` bersifat polymorphic agar dapat menyimpan lampiran untuk surat tugas, SPPD, atau biaya.
- `document_templates` menyimpan template teks dinamis untuk surat tugas, SPPD, dan kwitansi.
- `document_assets` menyimpan kop surat siap pakai dan aset dokumen lain yang digunakan saat cetak PDF.

---

## 14. Kebutuhan Non-Fungsional

### 14.1 Keamanan

- Authentication wajib untuk seluruh fitur internal.
- Password disimpan menggunakan hashing Laravel.
- Authorization menggunakan role, policy, atau gate.
- Proteksi CSRF aktif.
- Validasi file upload berdasarkan mime type dan ukuran.
- File privat tidak boleh diakses langsung tanpa pengecekan izin.
- Aktivitas penting dicatat pada log.

### 14.2 Performa

- Halaman daftar menggunakan pagination.
- Pencarian dan filter tidak memuat semua data sekaligus.
- Kolom yang sering difilter perlu index database.
- Export besar sebaiknya dapat dijalankan melalui job/queue pada fase lanjutan.

### 14.3 Audit dan Jejak Aktivitas

- Sistem mencatat pembuatan, perubahan, pengajuan, approval, penolakan, verifikasi, upload, dan download dokumen penting.
- Log minimal menyimpan user, waktu, aksi, data terkait, dan catatan.

### 14.4 Backup dan Retensi

- Database perlu mekanisme backup berkala.
- File arsip perlu disimpan dalam struktur folder yang konsisten.
- Dokumen yang sudah selesai tidak boleh dihapus permanen oleh user biasa.

### 14.5 Kompatibilitas

- Mendukung browser modern: Chrome, Edge, Firefox.
- Tampilan responsif untuk desktop, tablet, dan laptop.
- Opsi NativePHP + Electron dapat dipertimbangkan setelah versi web stabil.

---

## 15. Template Dokumen PDF

Dokumen PDF minimal:

- Surat Tugas.
- SPPD.
- Rincian Biaya.
- Kwitansi.
- Rekap Laporan.

Elemen wajib:

- Kop surat siap pakai dari file upload aktif.
- Nomor dokumen.
- Tanggal dokumen.
- Data pegawai.
- Tujuan perjalanan.
- Tanggal perjalanan.
- Pejabat penandatangan.
- QR Code validasi.

QR Code diarahkan ke halaman validasi publik/terbatas yang menampilkan status keaslian dokumen, nomor dokumen, tanggal, dan ringkasan data non-sensitif.

### 15.1 Editor Template Dokumen

Sistem menyediakan editor template dokumen agar admin dapat mengubah teks resmi tanpa perlu mengubah kode aplikasi.

Field template Surat Tugas:

- Judul Surat Tugas.
- Kalimat Pembuka.
- Kalimat Penugasan.
- Kalimat Penutup.

Field template SPPD:

- Judul SPPD.
- Teks Pemeriksaan SPPD.
- Teks Perhatian SPPD.

Field template Kwitansi:

- Judul Kwitansi.
- Kalimat Penerimaan Pembayaran.
- Kalimat Uraian Pembayaran.
- Kalimat Penutup Kwitansi.

Editor template perlu mendukung placeholder data dinamis, misalnya:

```text
{nama_pegawai}
{nip}
{jabatan}
{unit_kerja}
{nomor_surat}
{nomor_sppd}
{nomor_kwitansi}
{tanggal_surat}
{tanggal_berangkat}
{tanggal_kembali}
{tempat_tujuan}
{maksud_perjalanan}
{total_biaya}
{terbilang_total_biaya}
{nama_pejabat}
```

Aturan editor:

- Admin dapat menyimpan perubahan template.
- Template aktif digunakan untuk dokumen baru.
- Dokumen lama menyimpan snapshot teks agar isi PDF lama tidak berubah ketika template diubah.
- Sistem menyediakan preview sebelum template dipakai.
- Placeholder yang tidak dikenal harus ditandai pada preview atau ditolak saat penyimpanan.

### 15.2 Upload Kop Surat

Kop surat tidak dibuat manual dari field logo/nama instansi, tetapi dapat diupload sebagai desain kop yang sudah jadi.

Aturan upload kop surat:

- Format yang disarankan: PNG atau JPG resolusi tinggi.
- PDF dapat diterima jika proses render PDF mendukung penggunaannya dengan stabil.
- Admin dapat memilih satu kop surat aktif.
- Kop surat aktif digunakan pada Surat Tugas, SPPD, Kwitansi, dan dokumen resmi lain.
- Sistem menyimpan file kop surat di storage dan tidak mengekspos path langsung ke publik.

---

## 16. Import dan Export

### 16.1 Import Pegawai

Kolom minimal:

- NIP.
- Nama.
- Pangkat.
- Golongan.
- Jabatan.
- Unit kerja.
- Nomor telepon.
- Email.

Aturan:

- NIP wajib dan unik.
- Baris invalid tidak boleh menghentikan seluruh proses import.
- Sistem menampilkan ringkasan hasil import.

### 16.2 Export

Format export:

- Excel untuk data tabular.
- PDF untuk dokumen resmi dan laporan siap cetak.

---

## 17. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Nomor surat ganda | Dokumen tidak valid | Gunakan unique constraint dan service generator nomor dengan transaksi database. |
| File arsip bocor | Data sensitif terbuka | Gunakan private storage dan authorization saat download. |
| Data biaya tidak konsisten | Laporan salah | Hitung total dari komponen biaya dan validasi di backend. |
| Approval dilewati | Proses tidak sesuai SOP | Gunakan state/status yang jelas dan policy per role. |
| Import data pegawai berantakan | Data master kotor | Validasi per baris dan tampilkan error import. |
| Dokumen lama berubah akibat setting baru | Arsip tidak konsisten | Simpan snapshot data penting saat dokumen dibuat. |

---

## 18. Prioritas Implementasi

### 18.1 MVP

1. Authentication dan role dasar.
2. Master pegawai.
3. Surat tugas.
4. Approval pimpinan.
5. SPPD.
6. Rincian biaya.
7. Verifikasi bendahara.
8. Cetak PDF surat tugas dan SPPD.
9. Cetak kwitansi.
10. Pengaturan template teks dokumen.
11. Upload kop surat.
12. Dashboard ringkas.
13. Laporan dasar.

### 18.2 Fase Lanjutan

1. QR Code validasi dokumen.
2. Import/export Excel lengkap.
3. Arsip digital dengan preview.
4. Audit log lengkap.
5. Versi template dokumen dan riwayat perubahan template.
6. Desktop app dengan NativePHP + Electron.
7. Queue untuk export besar dan proses berat.

---

## 19. Kriteria Sukses

- Operator dapat membuat surat tugas dan SPPD tanpa dokumen manual.
- Pimpinan dapat melakukan approval secara digital.
- Bendahara dapat memverifikasi biaya secara digital.
- Pegawai dapat melihat riwayat perjalanan dinasnya.
- Dokumen PDF dapat dicetak dengan format konsisten.
- Admin dapat mengubah teks Surat Tugas, SPPD, dan Kwitansi dari editor template.
- Admin dapat mengupload kop surat siap pakai untuk dokumen resmi.
- Tidak ada nomor surat/SPPD ganda.
- Laporan perjalanan dan biaya dapat difilter dan diekspor.
- Arsip digital dapat ditemukan kembali dengan cepat.

---

## 20. Catatan Review PRD

Dokumen awal sudah memiliki fondasi yang tepat, terutama pada pilihan teknologi, role pengguna, modul utama, dan struktur data dasar. Bagian yang sebelumnya masih perlu dilengkapi adalah:

- Ruang lingkup dan batasan versi awal.
- Matriks hak akses per role.
- Detail workflow bisnis.
- Aturan status dokumen.
- Aturan nomor surat dan nomor SPPD.
- Kriteria penerimaan per modul.
- Rancangan tabel relasi untuk pegawai pada surat tugas.
- Audit log approval.
- Arsip dokumen.
- Pengaturan sistem.
- Editor template teks untuk Surat Tugas, SPPD, dan Kwitansi.
- Upload kop surat siap pakai.
- Kebutuhan non-fungsional.
- Risiko dan mitigasi.
- Prioritas MVP dan fase lanjutan.

---

## 21. Penutup

eSPPD diharapkan menjadi solusi digital administrasi perjalanan dinas yang cepat, aman, modern, dan terintegrasi untuk instansi pemerintah. PRD versi ini dapat digunakan sebagai acuan awal untuk menyusun migration database, backlog fitur, desain UI, dan rencana implementasi bertahap.

---

## Dikembangkan Oleh

Combrof Digital Solution
