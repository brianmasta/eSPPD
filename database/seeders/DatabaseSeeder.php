<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use App\Models\Sppd;
use App\Models\SppdBiaya;
use App\Models\SuratTugas;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\DocumentNumberService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pegawais = collect([
            ['nip' => '198701012010011001', 'nama' => 'Andi Pratama', 'pangkat' => 'Penata', 'golongan' => 'III/c', 'jabatan' => 'Analis Kebijakan', 'unit_kerja' => 'Sekretariat', 'no_telepon' => '081234567001', 'email' => 'andi@esppd.test', 'status' => 'aktif'],
            ['nip' => '199002142014032002', 'nama' => 'Siti Rahma', 'pangkat' => 'Penata Muda', 'golongan' => 'III/a', 'jabatan' => 'Bendahara Pengeluaran', 'unit_kerja' => 'Keuangan', 'no_telepon' => '081234567002', 'email' => 'siti@esppd.test', 'status' => 'aktif'],
            ['nip' => '197905052006041003', 'nama' => 'Budi Santoso', 'pangkat' => 'Pembina', 'golongan' => 'IV/a', 'jabatan' => 'Kepala Bagian', 'unit_kerja' => 'Pimpinan', 'no_telepon' => '081234567003', 'email' => 'budi@esppd.test', 'status' => 'aktif'],
            ['nip' => '199506202020121004', 'nama' => 'Maria Wulandari', 'pangkat' => 'Pengatur', 'golongan' => 'II/c', 'jabatan' => 'Staf Administrasi', 'unit_kerja' => 'Umum', 'no_telepon' => '081234567004', 'email' => 'maria@esppd.test', 'status' => 'aktif'],
        ])->map(fn ($data) => Pegawai::create($data));

        User::create(['name' => 'Admin eSPPD', 'email' => 'admin@esppd.test', 'password' => Hash::make('password'), 'role' => 'admin']);
        User::create(['name' => 'Operator eSPPD', 'email' => 'operator@esppd.test', 'password' => Hash::make('password'), 'role' => 'operator']);
        User::create(['name' => 'Pimpinan', 'email' => 'pimpinan@esppd.test', 'password' => Hash::make('password'), 'role' => 'pimpinan', 'pegawai_id' => $pegawais[2]->id]);
        User::create(['name' => 'Bendahara', 'email' => 'bendahara@esppd.test', 'password' => Hash::make('password'), 'role' => 'bendahara', 'pegawai_id' => $pegawais[1]->id]);
        User::create(['name' => 'Pegawai', 'email' => 'pegawai@esppd.test', 'password' => Hash::make('password'), 'role' => 'pegawai', 'pegawai_id' => $pegawais[0]->id]);

        foreach (SystemSetting::DEFAULTS as $key => $value) {
            if ($value === null) {
                continue;
            }

            SystemSetting::create([
                'key' => $key,
                'value' => $value,
                'type' => $key === 'batas_upload_mb' ? 'integer' : 'string',
            ]);
        }

        $numbers = app(DocumentNumberService::class);
        $admin = User::where('role', 'admin')->first();
        $pimpinan = User::where('role', 'pimpinan')->first();

        $suratTugas = SuratTugas::create([
            'nomor_surat' => $numbers->suratTugasNumber(),
            'tanggal_surat' => now()->toDateString(),
            'maksud_perjalanan' => 'Koordinasi pelaksanaan program kerja dan monitoring kegiatan lapangan.',
            'tempat_berangkat' => 'Jayapura',
            'tempat_tujuan' => 'Sentani',
            'tanggal_berangkat' => now()->addDays(2)->toDateString(),
            'tanggal_kembali' => now()->addDays(4)->toDateString(),
            'status' => 'disetujui_pimpinan',
            'created_by' => $admin->id,
            'approved_by' => $pimpinan->id,
            'approved_at' => now(),
        ]);
        $suratTugas->pegawais()->sync([$pegawais[0]->id => ['peran' => 'Ketua'], $pegawais[3]->id => ['peran' => 'Anggota']]);

        $sppd = Sppd::create([
            'surat_tugas_id' => $suratTugas->id,
            'pegawai_id' => $pegawais[0]->id,
            'nomor_sppd' => $numbers->sppdNumber(),
            'tanggal_sppd' => now()->toDateString(),
            'maksud_perjalanan' => $suratTugas->maksud_perjalanan,
            'alat_angkut' => 'Kendaraan dinas',
            'tempat_berangkat' => $suratTugas->tempat_berangkat,
            'tempat_tujuan' => $suratTugas->tempat_tujuan,
            'tanggal_berangkat' => $suratTugas->tanggal_berangkat,
            'tanggal_kembali' => $suratTugas->tanggal_kembali,
            'pejabat_pembuat_komitmen' => 'Siti Rahma',
            'pejabat_pengesah' => 'Budi Santoso',
            'status' => 'selesai',
            'created_by' => $admin->id,
        ]);

        SppdBiaya::create([
            'sppd_id' => $sppd->id,
            'keperluan_1' => 'Koordinasi program kerja',
            'keperluan_2' => 'Monitoring kegiatan lapangan',
            'harga_tiket_pergi' => 0,
            'harga_tiket_pulang' => 0,
            'lama_menginap' => 2,
            'harga_hotel_penginapan' => 375000,
            'total_penginapan' => 750000,
            'lama_lumsum' => 3,
            'uang_harian_lumsum' => 200000,
            'total_lumsum' => 600000,
            'taxi_pergi' => 125000,
            'taxi_pulang' => 125000,
            'total_taxi' => 250000,
            'lama_representatif' => 1,
            'representatif' => 150000,
            'total_representatif' => 150000,
            'nilai_total' => 1750000,
            'tanggal_kwitansi' => now()->toDateString(),
            'nama_hotel' => 'Hotel Sentani Indah',
            'jenis_transportasi' => 'Kendaraan dinas',
            'sub_kegiatan' => 'Koordinasi dan monitoring',
            'sumber_dana' => 'APBD',
            'pptk' => 'Siti Rahma',
            'kode_sppd_depan' => 'SPPD',
            'kode_sppd_belakang' => 'CDS',
            'keterangan' => 'Data contoh rincian biaya detail.',
            'uang_harian' => 600000,
            'transport' => 250000,
            'penginapan' => 750000,
            'tiket' => 0,
            'biaya_lainnya' => 150000,
            'total_biaya' => 1750000,
            'status_verifikasi' => 'disetujui',
            'verified_by' => User::where('role', 'bendahara')->first()->id,
            'verified_at' => now(),
        ]);
    }
}
