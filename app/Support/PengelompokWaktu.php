<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class PengelompokWaktu
{
    /**
     * Kelompokkan item (sudah urut terbaru) ke:
     * [opsional grup atas mis. "Belum dibaca"] -> Hari ini -> Minggu ini -> Bulan ini -> Per bulan (12 bln terakhir) -> Terdahulu.
     *
     * @param  iterable<int, mixed>  $items
     * @param  callable(mixed): CarbonInterface  $ambilWaktu
     * @param  null|callable(mixed): bool  $masukGrupAtas
     * @return array<string, array<int, mixed>>
     */
    public static function kelompokkan(
        iterable $items,
        callable $ambilWaktu,
        ?callable $masukGrupAtas = null,
        string $labelGrupAtas = 'Belum dibaca',
    ): array {
        $sekarang = now();
        $batasMinggu = $sekarang->copy()->subDays(6)->startOfDay();
        $batasSetahun = $sekarang->copy()->subYear()->startOfMonth();

        $grupAtas = [];
        $grupWaktu = [];

        foreach ($items as $item) {
            if ($masukGrupAtas !== null && $masukGrupAtas($item)) {
                $grupAtas[] = $item;
                continue;
            }

            $waktu = $ambilWaktu($item);

            $label = match (true) {
                $waktu->isToday() => 'Hari ini',
                $waktu->greaterThanOrEqualTo($batasMinggu) => 'Minggu ini',
                $waktu->isSameMonth($sekarang) => 'Bulan ini',
                $waktu->greaterThanOrEqualTo($batasSetahun) => $waktu->translatedFormat('F Y'),
                default => 'Terdahulu',
            };

            $grupWaktu[$label][] = $item;
        }

        if ($grupAtas !== []) {
            return [$labelGrupAtas => $grupAtas] + $grupWaktu;
        }

        return $grupWaktu;
    }

    /**
     * Terapkan filter rentang waktu standar ke query Eloquent.
     */
    public static function terapkanFilter($query, string $rentang, string $kolom = 'created_at')
    {
        return match ($rentang) {
            'hari_ini' => $query->where($kolom, '>=', now()->startOfDay()),
            '7_hari' => $query->where($kolom, '>=', now()->subDays(6)->startOfDay()),
            '30_hari' => $query->where($kolom, '>=', now()->subDays(29)->startOfDay()),
            'tahun_ini' => $query->where($kolom, '>=', now()->startOfYear()),
            default => $query,
        };
    }

    public static function normalisasiRentang(string $rentang): string
    {
        return in_array($rentang, ['hari_ini', '7_hari', '30_hari', 'tahun_ini'], true)
            ? $rentang
            : '';
    }
}
