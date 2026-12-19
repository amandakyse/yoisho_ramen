<?php

namespace App\Services;

use App\Models\Menu;

class FuzzyTsukamotoService
{
    public function hitungKapasitas(Menu $menu): int
    {
        $menu->load('resep.bahanBaku');

        if ($menu->resep->isEmpty()) {
            return 0;
        }

        $kapasitas = [];

        foreach ($menu->resep as $resep) {
            $bahan = $resep->bahanBaku;
            $jumlahBahan = (float) $resep->jumlah_bahan;

            if (!$bahan || $jumlahBahan <= 0) {
                continue;
            }

            $kapasitas[] = (int) floor(
                (float) $bahan->stok / $jumlahBahan
            );
        }

        return empty($kapasitas) ? 0 : min($kapasitas);
    }

    // FUZZIFIKASI KAPASITAS PRODUKSI

    private function kapasitasRendah(float $x): float
    {
        if ($x <= 20) return 1;
        if ($x >= 50) return 0;

        return (50 - $x) / 30;
    }

    private function kapasitasSedang(float $x): float
    {
        if ($x <= 20 || $x >= 80) return 0;
        if ($x <= 50) return ($x - 20) / 30;

        return (80 - $x) / 30;
    }

    private function kapasitasTinggi(float $x): float
    {
        if ($x <= 50) return 0;
        if ($x >= 80) return 1;

        return ($x - 50) / 30;
    }

    // FUZZIFIKASI ESTIMASI PERMINTAAN

    private function permintaanRendah(float $x): float
    {
        if ($x <= 40) return 1;
        if ($x >= 100) return 0;

        return (100 - $x) / 60;
    }

    private function permintaanSedang(float $x): float
    {
        if ($x <= 40 || $x >= 160) return 0;
        if ($x <= 100) return ($x - 40) / 60;

        return (160 - $x) / 60;
    }

    private function permintaanTinggi(float $x): float
    {
        if ($x <= 100) return 0;
        if ($x >= 160) return 1;

        return ($x - 100) / 60;
    }

    // FUNGSI KONSEKUEN MONOTON TSUKAMOTO

    private function zTidakTersedia(float $alpha): float
    {
        return 40 * (1 - $alpha);
    }

    private function zTerbatas(float $alpha): float
    {
        return 40 + (30 * $alpha);
    }

    private function zTersedia(float $alpha): float
    {
        return 70 + (30 * $alpha);
    }

    // INFERENSI DAN DEFUZZIFIKASI

    public function hitung(
        float $kapasitas,
        float $permintaan
    ): array {

        $kapasitas = max(0, min(100, $kapasitas));
        $permintaan = max(0, min(200, $permintaan));

        if ($permintaan == 0) {
            return [
                'kapasitas_produksi' => $kapasitas,
                'estimasi_permintaan' => $permintaan,
                'indeks_ketersediaan' => 100,
                'status_ketersediaan' => 'tersedia',
            ];
        }

        // FUZZIFIKASI

        $kr = $this->kapasitasRendah($kapasitas);
        $ks = $this->kapasitasSedang($kapasitas);
        $kt = $this->kapasitasTinggi($kapasitas);

        $pr = $this->permintaanRendah($permintaan);
        $ps = $this->permintaanSedang($permintaan);
        $pt = $this->permintaanTinggi($permintaan);

        // 9 ATURAN FUZZY

        // R1: Kapasitas rendah, permintaan rendah
        $a1 = min($kr, $pr);
        $z1 = $this->zTidakTersedia($a1);

        // R2: Kapasitas rendah, permintaan sedang
        $a2 = min($kr, $ps);
        $z2 = $this->zTidakTersedia($a2);

        // R3: Kapasitas rendah, permintaan tinggi
        $a3 = min($kr, $pt);
        $z3 = $this->zTidakTersedia($a3);

        // R4: Kapasitas sedang, permintaan rendah
        $a4 = min($ks, $pr);
        $z4 = $this->zTersedia($a4);

        // R5: Kapasitas sedang, permintaan sedang
        $a5 = min($ks, $ps);
        $z5 = $this->zTerbatas($a5);

        // R6: Kapasitas sedang, permintaan tinggi
        $a6 = min($ks, $pt);
        $z6 = $this->zTidakTersedia($a6);

        // R7: Kapasitas tinggi, permintaan rendah
        $a7 = min($kt, $pr);
        $z7 = $this->zTersedia($a7);

        // R8: Kapasitas tinggi, permintaan sedang
        $a8 = min($kt, $ps);
        $z8 = $this->zTersedia($a8);

        // R9: Kapasitas tinggi, permintaan tinggi
        $a9 = min($kt, $pt);
        $z9 = $this->zTerbatas($a9);

        // DEFUZZIFIKASI RATA-RATA TERBOBOT

        $totalAlphaZ =
            ($a1 * $z1) +
            ($a2 * $z2) +
            ($a3 * $z3) +
            ($a4 * $z4) +
            ($a5 * $z5) +
            ($a6 * $z6) +
            ($a7 * $z7) +
            ($a8 * $z8) +
            ($a9 * $z9);

        $totalAlpha =
            $a1 + $a2 + $a3 +
            $a4 + $a5 + $a6 +
            $a7 + $a8 + $a9;

        $indeks = $totalAlpha > 0
            ? $totalAlphaZ / $totalAlpha
            : 0;

        $indeks = round($indeks, 2);

        // PENENTUAN STATUS

        if ($indeks < 40) {
            $status = 'tidak_tersedia';
        } elseif ($indeks <= 70) {
            $status = 'terbatas';
        } else {
            $status = 'tersedia';
        }

        return [
            'kapasitas_produksi' => $kapasitas,
            'estimasi_permintaan' => $permintaan,
            'indeks_ketersediaan' => $indeks,
            'status_ketersediaan' => $status,
        ];
    }
}
