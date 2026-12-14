<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Nilai akhir dari pembimbing magang (SRS F-15), satu baris per magang.
 * Nilai akhir = rata-rata empat komponen, dihitung ulang di server.
 * Aturan angka sama dengan assets/js/pembimbing/nilai.js.
 */
final class NilaiPembimbingService
{
    public const KOMPONEN = [
        'nilai_disiplin'         => 'Nilai kedisiplinan',
        'nilai_kerja_sama'       => 'Nilai kerja sama',
        'nilai_kemampuan_teknis' => 'Nilai kemampuan teknis',
        'nilai_inisiatif'        => 'Nilai inisiatif',
    ];

    /** "85,5" atau "85.5" menjadi persen-seratus (8550); null bila bukan angka 0 sampai 100. */
    private static function keSeratusan(string $v): ?int
    {
        if (!preg_match('/^\d{1,3}([.,]\d{1,2})?$/', $v)) {
            return null;
        }
        $bagian = explode('.', str_replace(',', '.', $v));
        $hasil  = (int) $bagian[0] * 100 + (int) str_pad($bagian[1] ?? '0', 2, '0');
        return $hasil <= 10000 ? $hasil : null;
    }

    public static function simpan(int $pembimbingId, array $in): array
    {
        $magangId = (int) ($in['magang_id'] ?? 0);
        $catatan  = trim((string) ($in['catatan'] ?? ''));

        $errors = [];
        $angka  = [];
        foreach (self::KOMPONEN as $kolom => $label) {
            $v = trim((string) ($in[$kolom] ?? ''));
            if ($v === '') {
                $errors[$kolom] = $label . ' wajib diisi.';
                continue;
            }
            $n = self::keSeratusan($v);
            if ($n === null) {
                $errors[$kolom] = $label . ' harus angka 0 sampai 100, maksimal 2 desimal.';
                continue;
            }
            $angka[$kolom] = $n;
        }
        if (mb_strlen($catatan) > 500) {
            $errors['catatan'] = 'Catatan maksimal 500 karakter.';
        }
        if ($errors) {
            return ['errors' => $errors];
        }

        $db = PembimbingService::pdo();
        $st = $db->prepare('SELECT mahasiswa_id FROM magang WHERE id = ? AND pembimbing_id = ?');
        $st->execute([$magangId, $pembimbingId]);
        $magang = $st->fetch(\PDO::FETCH_ASSOC);
        if (!$magang) {
            return ['errors' => ['magang_id' => 'Mahasiswa tidak termasuk bimbingan Anda.']];
        }

        // rata-rata dalam per-seratus, dibulatkan ke atas pada .5 (sama dengan JavaScript)
        $akhirSeratusan = intdiv(array_sum($angka) + 2, 4);
        $akhir = number_format($akhirSeratusan / 100, 2, '.', '');
        $nilai = array_map(static fn(int $n): string => number_format($n / 100, 2, '.', ''), $angka);

        $sekarang = date('Y-m-d H:i:s');
        $ada = $db->prepare('SELECT id FROM nilai_pembimbing WHERE magang_id = ?');
        $ada->execute([$magangId]);
        $baru = !$ada->fetch();

        if ($baru) {
            $db->prepare(
                'INSERT INTO nilai_pembimbing
                    (magang_id, pembimbing_id, nilai_disiplin, nilai_kerja_sama, nilai_kemampuan_teknis,
                     nilai_inisiatif, nilai_akhir, catatan, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([
                $magangId, $pembimbingId, $nilai['nilai_disiplin'], $nilai['nilai_kerja_sama'],
                $nilai['nilai_kemampuan_teknis'], $nilai['nilai_inisiatif'], $akhir, $catatan, $sekarang, $sekarang,
            ]);
        } else {
            $db->prepare(
                'UPDATE nilai_pembimbing
                    SET pembimbing_id = ?, nilai_disiplin = ?, nilai_kerja_sama = ?, nilai_kemampuan_teknis = ?,
                        nilai_inisiatif = ?, nilai_akhir = ?, catatan = ?, updated_at = ?
                  WHERE magang_id = ?'
            )->execute([
                $pembimbingId, $nilai['nilai_disiplin'], $nilai['nilai_kerja_sama'],
                $nilai['nilai_kemampuan_teknis'], $nilai['nilai_inisiatif'], $akhir, $catatan, $sekarang, $magangId,
            ]);
        }

        PembimbingService::notifikasi(
            (int) $magang['mahasiswa_id'],
            'Nilai pembimbing masuk',
            'Pembimbing magang telah menyimpan nilai Anda. Nilai akhir: ' . $akhir . '.',
            'nilai_masuk',
            '/mahasiswa/nilai.php'
        );

        return ['akhir' => $akhir];
    }
}
