<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $fillable = ['key', 'value', 'type'];

    public const DEFAULTS = [
        'nama_instansi' => 'SEKRETARIAT MAJELIS RAKYAT PAPUA',
        'nama_pemerintah' => 'PEMERINTAH PROVINSI PAPUA TENGAH',
        'alamat_instansi' => 'Jl. Mandala Kelurahan Bumi Wonorejo Nabire - Papua Tengah',
        'kota_terbit' => 'Nabire',
        'kode_instansi' => 'CDS',
        'format_surat_tugas' => 'ST/{nomor_urut}/{kode_instansi}/{bulan_romawi}/{tahun}',
        'format_sppd' => 'SPPD/{nomor_urut}/{kode_instansi}/{bulan_romawi}/{tahun}',
        'jabatan_penandatangan' => 'Plh. SEKRETARIS MRP',
        'nama_penandatangan' => 'ELIMELEK EDOWAI, S.Sos',
        'nip_penandatangan' => '19753061997121001',
        'jabatan_bendahara' => 'Bendahara',
        'nama_bendahara' => 'RONALD MUAL',
        'nip_bendahara' => '19800925 201503 1 002',
        'batas_upload_mb' => '5',
        'logo_instansi' => null,
        'kop_surat_jadi' => null,
        'margin_atas_mm' => '18',
        'margin_kanan_mm' => '14',
        'margin_bawah_mm' => '14',
        'margin_kiri_mm' => '14',
        'kop_logo_kiri_mm' => '8',
        'kop_logo_atas_mm' => '2',
        'kop_logo_lebar_mm' => '18',
        'kop_font_pemerintah_pt' => '14',
        'kop_font_instansi_pt' => '22',
        'kop_font_alamat_pt' => '9',
        'kop_garis_px' => '3',
        'judul_surat_tugas' => 'SURAT TUGAS',
        'teks_pembuka_surat_tugas' => 'Yang bertanda tangan di bawah ini:',
        'teks_perintah_surat_tugas' => 'Dengan ini menugaskan kepada:',
        'teks_penutup_surat_tugas' => 'Demikian surat tugas ini dibuat untuk dilaksanakan dengan penuh tanggung jawab.',
        'judul_sppd' => 'SURAT PERINTAH PERJALANAN DINAS',
        'teks_pemeriksaan_sppd' => 'Telah diperiksa dengan keterangan bahwa perjalanan tersebut atas perintahnya dan semata mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya.',
        'teks_perhatian_sppd' => 'Pejabat yang berwenang menerbitkan SPPD, pegawai yang melakukan perjalanan dinas, para pejabat yang mengesahkan tanggal berangkat/tiba, serta bendaharawan bertanggung jawab berdasarkan peraturan-peraturan Keuangan Negara apabila menderita rugi akibat kesalahan, kelalaian, dan kealpaannya. Lampiran VI Peraturan Menteri Keuangan Nomor 45/PMK.05/2007.',
        'judul_kwitansi' => 'KWITANSI',
        'kwitansi_terima_dari' => 'Bendahara Pengeluaran Sekretariat Majelis Rakyat Papua',
        'kwitansi_teks_pembayaran' => 'Biaya Perjalanan Dinas Ke {tujuan} Sesuai SPPD No. {nomor_sppd} tanggal {tanggal_sppd}, an.:',
        'template_surat_tugas' => <<<'HTML'
{kop_surat}
<div style="text-align: center; margin: 20px 0 30px;"><strong><u>{judul_surat_tugas}</u></strong><br>Nomor: {nomor_surat}</div>
{teks_pembuka_surat_tugas}
<table style="width: 76%; margin: 0 auto 24px; border-collapse: collapse;">
<tr><td style="width: 120px;">Nama</td><td style="width: 12px; text-align: center;">:</td><td>{nama_penandatangan}</td></tr>
<tr><td>NIP</td><td style="text-align: center;">:</td><td>{nip_penandatangan}</td></tr>
<tr><td>Jabatan</td><td style="text-align: center;">:</td><td>{jabatan_penandatangan}</td></tr>
<tr><td>Instansi</td><td style="text-align: center;">:</td><td>{nama_instansi}</td></tr>
</table>
{teks_perintah_surat_tugas}
{tabel_pegawai}
<table style="width: 100%; border-collapse: collapse; margin-top: 12px;">
<tr><td style="width: 155px;">Untuk</td><td style="width: 12px; text-align: center;">:</td><td>{maksud}</td></tr>
<tr><td>Tempat Berangkat</td><td style="text-align: center;">:</td><td>{tempat_berangkat}</td></tr>
<tr><td>Tempat Tujuan</td><td style="text-align: center;">:</td><td>{tujuan}</td></tr>
<tr><td>Tanggal Berangkat</td><td style="text-align: center;">:</td><td>{tanggal_berangkat}</td></tr>
<tr><td>Tanggal Kembali</td><td style="text-align: center;">:</td><td>{tanggal_kembali}</td></tr>
</table>
{teks_penutup_surat_tugas}
<table style="width: 100%; border-collapse: collapse; margin-top: 24px;"><tr><td style="width: 42%; vertical-align: top;">{qr_validasi}</td><td style="vertical-align: top;">{tanda_tangan_penandatangan}</td></tr></table>
HTML,
        'template_sppd' => <<<'HTML'
<table style="width: 48%; border-collapse: collapse; margin-bottom: 4px;">
<tr><td style="width: 80px;">Lampiran</td><td>: .................</td></tr>
<tr><td>Nomor</td><td>: {nomor_sppd}</td></tr>
</table>
<div style="text-align: center; font-weight: bold; text-decoration: underline;">{judul_sppd}</div>
<div style="text-align: center; font-weight: bold; margin-bottom: 6px;">(SPPD)</div>
{tanda_tangan_penandatangan_atas}
{tabel_sppd}
<div class="page-break"></div>
{catatan_perjalanan}
HTML,
        'template_kwitansi' => <<<'HTML'
{kop_surat}
<div style="border: 2px solid #333; padding: 9mm 10mm;">
<table style="width: 100%; border-collapse: collapse;">
<tr><td style="width: 155px;">Sudah terima dari</td><td style="width: 16px; text-align: center;">:</td><td>{kwitansi_terima_dari}</td></tr>
<tr><td>Jumlah Uang</td><td style="text-align: center;">:</td><td><strong>Rp <span style="display: inline-block; width: 190px; text-align: right;">{jumlah_uang}</span></strong></td></tr>
<tr><td>Terbilang</td><td style="text-align: center;">:</td><td><strong>{terbilang}</strong></td></tr>
<tr><td>Untuk Pembayaran</td><td style="text-align: center;">:</td><td>{teks_pembayaran_kwitansi}</td></tr>
</table>
<table style="width: 58%; margin: 26px 0 22px 210px; border-collapse: collapse;">
<tr><td style="width: 78px;">Nama</td><td style="width: 16px; text-align: center;">:</td><td><strong>{nama_pegawai_upper}</strong></td></tr>
<tr><td>NIP</td><td style="text-align: center;">:</td><td><strong>{nip}</strong></td></tr>
<tr><td>Jabatan</td><td style="text-align: center;">:</td><td><strong>{jabatan_pegawai_upper}</strong></td></tr>
</table>
<div style="margin: 18px 0 22px 210px;">Dengan rincian perjalanan sebagai berikut :</div>
<table style="width: 76%; margin-left: 210px; border-collapse: collapse;">
<tr><td style="width: 22px;">1.</td><td style="width: 205px;">Biaya Transportasi Pergi</td><td style="width: 205px; text-align: center;"></td><td style="width: 26px;"><strong>Rp</strong></td><td style="width: 112px; text-align: right;"><strong>{biaya_tiket_pergi}</strong></td></tr>
<tr><td>2.</td><td>Biaya Transportasi Pulang</td><td style="text-align: center;"></td><td><strong>Rp</strong></td><td style="text-align: right;"><strong>{biaya_tiket_pulang}</strong></td></tr>
<tr><td>3.</td><td>Biaya Penginapan Hotel</td><td style="text-align: center;">{formula_penginapan}</td><td><strong>Rp</strong></td><td style="text-align: right;"><strong>{biaya_penginapan}</strong></td></tr>
<tr><td>4.</td><td>Uang Harian/Lumpsum</td><td style="text-align: center;">{formula_lumsum}</td><td><strong>Rp</strong></td><td style="text-align: right;"><strong>{biaya_lumsum}</strong></td></tr>
<tr><td>5.</td><td>Biaya Taxi</td><td style="text-align: center;"></td><td><strong>Rp</strong></td><td style="text-align: right;"><strong>{biaya_taxi}</strong></td></tr>
<tr><td>6.</td><td>Representatif</td><td style="text-align: center;">{formula_representatif}</td><td><strong>Rp</strong></td><td style="text-align: right;"><strong>{biaya_representatif}</strong></td></tr>
<tr><td colspan="3" style="border-top: 2px solid #111;"></td><td style="border-top: 2px solid #111; text-align: right;"><strong>Jumlah Rp</strong></td><td style="border-top: 2px solid #111; text-align: right;"><strong>{nilai_total}</strong></td></tr>
</table>
<table style="width: 100%; margin-top: 70px; border-collapse: collapse;">
<tr><td style="width: 55%;"></td><td style="text-align: center;">{kota_terbit}, {tanggal_kwitansi_panjang}<br>Yang Menerima<br><br><br><br><strong><u>{nama_pegawai_upper}</u></strong></td></tr>
</table>
<table style="width: 100%; margin-top: 150px; text-align: center; border-collapse: collapse;">
<tr>
<td style="width: 50%;">Mengetahui :<br>{jabatan_penandatangan}<br>Provinsi Papua Tengah<br><br><br><br><strong><u>{nama_penandatangan}</u></strong><br>NIP. {nip_penandatangan}</td>
<td>{jabatan_bendahara}<br><br><br><br><strong><u>{nama_bendahara}</u></strong><br>NIP. {nip_bendahara}</td>
</tr>
</table>
</div>
HTML,
    ];

    public static function value(string $key, mixed $default = null): mixed
    {
        return static::query()->where('key', $key)->value('value') ?? $default ?? self::DEFAULTS[$key] ?? null;
    }

    public static function allSettings(): array
    {
        $settings = array_replace(
            self::DEFAULTS,
            static::query()->pluck('value', 'key')->all()
        );

        if (trim((string) ($settings['template_kwitansi'] ?? '')) === '{kwitansi_content}') {
            $settings['template_kwitansi'] = self::DEFAULTS['template_kwitansi'];
        }

        return $settings;
    }
}
