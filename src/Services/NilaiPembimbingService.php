<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Validator;
use App\Models\Magang;
use App\Models\NilaiPembimbing;
use App\Models\Notifikasi;
use App\Models\User;

/** Input nilai pembimbing magang (F-15, SRS Bab 4.3.7 & 5.2.4). */
final class NilaiPembimbingService
{
    private const MAKS_CATATAN = 500;

    private const KOMPONEN = [
        'nilai_disiplin'         => 'Nilai kedisiplinan',
        'nilai_kerja_sama'       => 'Nilai kerja sama',
        'nilai_kemampuan_teknis' => 'Nilai kemampuan teknis',
        'nilai_inisiatif'        => 'Nilai inisiatif',
    ];

    /** @return array{akhir?: float, errors?: array<string,string>} */
    public static function simpan(int $pembimbingId, array $in): array
    {
        $teks = fn(string $k): string => is_string($in[$k] ?? null) ? trim($in[$k]) : '';
        $errors = [];

        $magangId = (int) $teks('magang_id');
        $magang = $magangId > 0 ? Magang::cari($magangId) : null;
        if (!$magang || $magang['pembimbing_id'] !== $pembimbingId) {
            $errors['magang_id'] = 'Pilih mahasiswa bimbingan Anda.';
        }

        $nilai = [];
        foreach (self::KOMPONEN as $kolom => $label) {
            $isi = str_replace(',', '.', $teks($kolom));
            if ($isi === '') {
                $errors[$kolom] = $label . ' wajib diisi.';
            } elseif (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $isi) || (float) $isi > 100) {
                $errors[$kolom] = $label . ' harus angka 0 sampai 100, maksimal 2 desimal.';
            } else {
                $nilai[$kolom] = (float) $isi;
            }
        }

        $catatan = str_replace("\r\n", "\n", $teks('catatan'));
        if (Validator::panjang($catatan) > self::MAKS_CATATAN) {
            $errors['catatan'] = 'Catatan maksimal ' . self::MAKS_CATATAN . ' karakter.';
        }

        if ($errors) {
            return ['errors' => $errors];
        }

        $akhir = self::nilaiAkhir(
            $nilai['nilai_disiplin'],
            $nilai['nilai_kerja_sama'],
            $nilai['nilai_kemampuan_teknis'],
            $nilai['nilai_inisiatif']
        );

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            NilaiPembimbing::simpan(
                $magangId,
                $pembimbingId,
                $nilai['nilai_disiplin'],
                $nilai['nilai_kerja_sama'],
                $nilai['nilai_kemampuan_teknis'],
                $nilai['nilai_inisiatif'],
                $akhir,
                $catatan
            );

            $mhs = User::cari($magang['mahasiswa_id']);
            $namaMhs = $mhs ? $mhs['nama'] : 'mahasiswa';

            Notifikasi::buat(
                $magang['mahasiswa_id'],
                'Nilai Pembimbing Magang Masuk',
                'Pembimbing magang telah memberikan nilai akhir sebesar ' . number_format($akhir, 2) . '.',
                'nilai_masuk',
                'nilai.php'
            );
            Notifikasi::buat(
                $magang['dosen_id'],
                'Nilai Pembimbing Magang Masuk',
                'Pembimbing magang telah menginput nilai untuk ' . $namaMhs . ' (Nilai akhir: ' . number_format($akhir, 2) . ').',
                'nilai_masuk',
                '#nilai'
            );

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        return ['akhir' => $akhir];
    }

    /** Rata-rata 4 komponen nilai dalam per-seratus agar pembulatan konsisten dengan JS. */
    public static function nilaiAkhir(float $disiplin, float $kerjaSama, float $kemampuanTeknis, float $inisiatif): float
    {
        $total = (int) round($disiplin * 100)
               + (int) round($kerjaSama * 100)
               + (int) round($kemampuanTeknis * 100)
               + (int) round($inisiatif * 100);
        return round($total / 4) / 100;
    }
}
