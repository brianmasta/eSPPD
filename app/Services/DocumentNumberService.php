<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\Sppd;
use App\Models\SuratTugas;
use Illuminate\Support\Facades\DB;

class DocumentNumberService
{
    public function suratTugasNumber(?string $date = null): string
    {
        return $this->generate('ST', SuratTugas::class, 'nomor_surat', $date);
    }

    public function sppdNumber(?string $date = null): string
    {
        return $this->generate('SPPD', Sppd::class, 'nomor_sppd', $date);
    }

    private function generate(string $prefix, string $model, string $column, ?string $date = null): string
    {
        $timestamp = $date ? strtotime($date) : time();
        $year = (int) date('Y', $timestamp);
        $month = (int) date('n', $timestamp);
        $roman = $this->romanMonth($month);
        $formatKey = $prefix === 'ST' ? 'format_surat_tugas' : 'format_sppd';
        $format = SystemSetting::value($formatKey, $prefix.'/{nomor_urut}/{kode_instansi}/{bulan_romawi}/{tahun}');
        $kodeInstansi = SystemSetting::value('kode_instansi', 'CDS');

        return DB::transaction(function () use ($model, $column, $year, $roman, $format, $kodeInstansi) {
            $count = $model::query()
                ->whereYear('created_at', $year)
                ->lockForUpdate()
                ->count() + 1;

            do {
                $number = strtr($format, [
                    '{nomor_urut}' => sprintf('%03d', $count),
                    '{kode_instansi}' => $kodeInstansi,
                    '{bulan_romawi}' => $roman,
                    '{tahun}' => (string) $year,
                ]);
                $exists = $model::query()->where($column, $number)->exists();
                $count++;
            } while ($exists);

            return $number;
        });
    }

    private function romanMonth(int $month): string
    {
        return [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ][$month];
    }
}
