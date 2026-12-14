<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Validator;
use App\Models\Magang;
use App\Models\NilaiDosen;

/** Input nilai dosen. Aturannya sama dengan assets/js/dosen/nilai.js. */
final class NilaiDosenService
{
    private const BOBOT_LAPORAN = 6;   // 60%
    private const BOBOT_KEAKTIFAN = 4; // 40%
    private const MAKS_CATATAN = 500;

    /** @return array{akhir?: float, errors?: array<string,string>} */
    public static function simpan(int $dosenId, array $in): array
    {
        $teks = fn(string $k): string => is_string($in[$k] ?? null) ? trim($in[$k]) : '';
        $errors = [];

        $magangId = (int) $teks('magang_id');
        $magang = $magangId > 0 ? Magang::cari($magangId) : null;
        if (!$magang || $magang['dosen_id'] !== $dosenId) {
            $errors['magang_id'] = 'Pilih mahasiswa bimbingan Anda.';
        }

        $nilai = [];
        foreach (['nilai_laporan' => 'Nilai laporan', 'nilai_keaktifan' => 'Nilai keaktifan'] as $kolom => $label) {
            $isi = str_replace(',', '.', $teks($kolom));
            if ($isi === '') {
                $errors[$kolom] = $label . ' wajib diisi.';
            } elseif (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $isi) || (float) $isi > 100) {
                $errors[$kolom] = $label . ' harus angka 0 sampai 100, maksimal 2 desimal.';
            } else {
                $nilai[$kolom] = (float) $isi;
            }
        }

        // samakan baris baru agar hitungan karakternya sama dengan di browser
        $catatan = str_replace("\r\n", "\n", $teks('catatan'));
        if (Validator::panjang($catatan) > self::MAKS_CATATAN) {
            $errors['catatan'] = 'Catatan maksimal ' . self::MAKS_CATATAN . ' karakter.';
        }

        if ($errors) {
            return ['errors' => $errors];
        }

        $akhir = self::nilaiAkhir($nilai['nilai_laporan'], $nilai['nilai_keaktifan']);
        NilaiDosen::simpan($magangId, $dosenId, $nilai['nilai_laporan'], $nilai['nilai_keaktifan'], $akhir, $catatan);
        return ['akhir' => $akhir];
    }

    /** Dihitung dalam per-seratus (bilangan bulat) agar pembulatannya sama dengan JavaScript. */
    public static function nilaiAkhir(float $laporan, float $keaktifan): float
    {
        $total = (int) round($laporan * 100) * self::BOBOT_LAPORAN
               + (int) round($keaktifan * 100) * self::BOBOT_KEAKTIFAN;
        return round($total / 10) / 100;
    }
}
