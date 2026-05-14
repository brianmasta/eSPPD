<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPerubahan;
use App\Models\Sppd;
use App\Models\StandarBiaya;
use Illuminate\Http\Request;

class SppdBiayaController extends Controller
{
    public function edit(Sppd $sppd)
    {
        $sppd->load('biaya', 'pegawai');

        return view('sppd.biaya', [
            'sppd' => $sppd,
            'standarBiayas' => StandarBiaya::query()->where('aktif', true)->orderBy('tujuan')->get(),
        ]);
    }

    public function update(Request $request, Sppd $sppd)
    {
        abort_unless(! $sppd->biaya || $sppd->biaya->status_verifikasi !== 'disetujui', 403, 'Biaya yang sudah diverifikasi tidak dapat diedit.');

        $oldStatus = $sppd->biaya?->status_verifikasi ?? 'draft';
        $data = $request->validate([
            'keperluan_1' => ['nullable', 'string', 'max:255'],
            'keperluan_2' => ['nullable', 'string', 'max:255'],
            'harga_tiket_pergi' => ['required', 'numeric', 'min:0'],
            'harga_tiket_pulang' => ['required', 'numeric', 'min:0'],
            'lama_menginap' => ['required', 'integer', 'min:0'],
            'harga_hotel_penginapan' => ['required', 'numeric', 'min:0'],
            'lama_lumsum' => ['required', 'integer', 'min:0'],
            'uang_harian_lumsum' => ['required', 'numeric', 'min:0'],
            'taxi_pergi' => ['required', 'numeric', 'min:0'],
            'taxi_pulang' => ['required', 'numeric', 'min:0'],
            'lama_representatif' => ['required', 'integer', 'min:0'],
            'representatif' => ['required', 'numeric', 'min:0'],
            'tanggal_kwitansi' => ['nullable', 'date'],
            'nama_hotel' => ['nullable', 'string', 'max:255'],
            'jenis_transportasi' => ['nullable', 'string', 'max:255'],
            'nama_maskapai_pergi' => ['nullable', 'string', 'max:255'],
            'nomor_tiket_pergi' => ['nullable', 'string', 'max:255'],
            'kode_booking_pergi' => ['nullable', 'string', 'max:255'],
            'nama_maskapai_pulang' => ['nullable', 'string', 'max:255'],
            'nomor_tiket_pulang' => ['nullable', 'string', 'max:255'],
            'kode_booking_pulang' => ['nullable', 'string', 'max:255'],
            'sub_kegiatan' => ['nullable', 'string', 'max:255'],
            'sumber_dana' => ['nullable', 'string', 'max:255'],
            'pptk' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $data['nomor_spm'] = null;
        $data['nomor_sp2d'] = null;
        $data['kode_sppd_depan'] = null;
        $data['kode_sppd_belakang'] = null;

        $data['tiket'] = (float) $data['harga_tiket_pergi'] + (float) $data['harga_tiket_pulang'];
        $data['total_penginapan'] = (int) $data['lama_menginap'] * (float) $data['harga_hotel_penginapan'];
        $data['penginapan'] = $data['total_penginapan'];
        $data['total_lumsum'] = (int) $data['lama_lumsum'] * (float) $data['uang_harian_lumsum'];
        $data['uang_harian'] = $data['total_lumsum'];
        $data['total_taxi'] = (float) $data['taxi_pergi'] + (float) $data['taxi_pulang'];
        $data['transport'] = $data['total_taxi'];
        $data['total_representatif'] = (int) $data['lama_representatif'] * (float) $data['representatif'];
        $data['biaya_lainnya'] = $data['total_representatif'];
        $data['nilai_total'] = $data['tiket'] + $data['total_penginapan'] + $data['total_lumsum'] + $data['total_taxi'] + $data['total_representatif'];
        $data['total_biaya'] = $data['nilai_total'];
        $data['status_verifikasi'] = 'diajukan';

        $before = $sppd->biaya?->toArray();
        $biaya = $sppd->biaya()->updateOrCreate(['sppd_id' => $sppd->id], $data);
        RiwayatPerubahan::catat('rincian_biaya', $before ? 'ubah' : 'buat', 'Menyimpan rincian biaya '.$sppd->nomor_sppd, $biaya, $before, $biaya->fresh()->toArray());
        $biaya->approvalLogs()->create([
            'user_id' => $request->user()->id,
            'role' => $request->user()->role,
            'aksi' => 'ajukan',
            'status_sebelum' => $oldStatus,
            'status_sesudah' => 'diajukan',
            'catatan' => 'Rincian biaya detail diajukan ke bendahara.',
        ]);

        return redirect()->route('sppd.show', $sppd)->with('success', 'Rincian biaya detail berhasil diajukan.');
    }
}
