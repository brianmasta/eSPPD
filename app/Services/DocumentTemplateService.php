<?php

namespace App\Services;

use App\Models\Sppd;
use App\Models\SuratTugas;

class DocumentTemplateService
{
    public function suratTugas(string $template, SuratTugas $suratTugas, array $settings, bool $escapeValues = false): string
    {
        $firstPegawai = $suratTugas->pegawais->first();

        return $this->render($template, array_merge($this->settingPlaceholders($settings), [
            'nomor_surat' => $suratTugas->nomor_surat,
            'tanggal_surat' => $suratTugas->tanggal_surat?->format('d/m/Y') ?? '',
            'maksud' => $suratTugas->maksud_perjalanan,
            'tujuan' => $suratTugas->tempat_tujuan,
            'tempat_berangkat' => $suratTugas->tempat_berangkat ?: '',
            'tanggal_berangkat' => $suratTugas->tanggal_berangkat?->format('d/m/Y') ?? '',
            'tanggal_kembali' => $suratTugas->tanggal_kembali?->format('d/m/Y') ?? '',
            'nama_pegawai' => $firstPegawai?->nama ?? '',
            'nip' => $firstPegawai?->nip ?? '',
            'jabatan_pegawai' => $firstPegawai?->jabatan ?? '',
            'unit_kerja' => $firstPegawai?->unit_kerja ?? '',
        ]), $escapeValues);
    }

    public function sppd(string $template, Sppd $sppd, array $settings, bool $escapeValues = false): string
    {
        $lama = $sppd->tanggal_berangkat && $sppd->tanggal_kembali
            ? $sppd->tanggal_berangkat->diffInDays($sppd->tanggal_kembali) + 1
            : null;

        return $this->render($template, array_merge($this->settingPlaceholders($settings), [
            'nomor_sppd' => $sppd->nomor_sppd,
            'tanggal_sppd' => $sppd->tanggal_sppd?->format('d/m/Y') ?? '',
            'maksud' => $sppd->maksud_perjalanan,
            'tujuan' => $sppd->tempat_tujuan,
            'tempat_berangkat' => $sppd->tempat_berangkat ?: '',
            'tanggal_berangkat' => $sppd->tanggal_berangkat?->format('d/m/Y') ?? '',
            'tanggal_kembali' => $sppd->tanggal_kembali?->format('d/m/Y') ?? '',
            'lama_penugasan' => $lama ? $lama.' hari' : '',
            'alat_angkut' => $sppd->alat_angkut,
            'nilai_total' => $sppd->biaya?->total_biaya ?? 0,
            'nama_pegawai' => $sppd->pegawai?->nama ?? '',
            'nip' => $sppd->pegawai?->nip ?? '',
            'jabatan_pegawai' => $sppd->pegawai?->jabatan ?? '',
            'unit_kerja' => $sppd->pegawai?->unit_kerja ?? '',
        ]), $escapeValues);
    }

    private function render(string $template, array $values, bool $escapeValues = false): string
    {
        $replace = [];
        foreach ($values as $key => $value) {
            $replace['{'.$key.'}'] = $escapeValues ? e((string) $value) : (string) $value;
        }

        return strtr($template, $replace);
    }

    private function settingPlaceholders(array $settings): array
    {
        return [
            'nama_pemerintah' => $settings['nama_pemerintah'] ?? '',
            'nama_instansi' => $settings['nama_instansi'] ?? '',
            'alamat_instansi' => $settings['alamat_instansi'] ?? '',
            'kota_terbit' => $settings['kota_terbit'] ?? '',
            'kode_instansi' => $settings['kode_instansi'] ?? '',
            'jabatan_penandatangan' => $settings['jabatan_penandatangan'] ?? '',
            'nama_penandatangan' => $settings['nama_penandatangan'] ?? '',
            'nip_penandatangan' => $settings['nip_penandatangan'] ?? '',
        ];
    }
}
