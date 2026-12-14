<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel nilai_pembimbing dan nilai_dosen. */
final class Nilai
{
    public static function semuaByMagang(int $magangId): array
    {
        return [
            'pembimbing' => self::cariPembimbingByMagang($magangId),
            'dosen'      => self::cariDosenByMagang($magangId),
        ];
    }

    public static function cariPembimbingByMagang(int $magangId): ?array
    {
        $r = Database::query(
            'SELECT * FROM nilai_pembimbing WHERE magang_id = ? LIMIT 1',
            [$magangId]
        )->fetch();
        if (!$r) {
            return null;
        }
        return [
            'nilai_disiplin'         => (float) $r['nilai_disiplin'],
            'nilai_kerja_sama'       => (float) $r['nilai_kerja_sama'],
            'nilai_kemampuan_teknis' => (float) $r['nilai_kemampuan_teknis'],
            'nilai_inisiatif'        => (float) $r['nilai_inisiatif'],
            'nilai_akhir'            => (float) $r['nilai_akhir'],
            'catatan'                => (string) ($r['catatan'] ?? ''),
            'updated_at'             => str_replace(' ', 'T', (string) $r['updated_at']),
        ];
    }

    public static function cariDosenByMagang(int $magangId): ?array
    {
        $r = Database::query(
            'SELECT * FROM nilai_dosen WHERE magang_id = ? LIMIT 1',
            [$magangId]
        )->fetch();
        if (!$r) {
            return null;
        }
        return [
            'nilai_laporan'   => (float) $r['nilai_laporan'],
            'nilai_keaktifan' => (float) $r['nilai_keaktifan'],
            'nilai_akhir'     => (float) $r['nilai_akhir'],
            'catatan'         => (string) ($r['catatan'] ?? ''),
            'updated_at'      => str_replace(' ', 'T', (string) $r['updated_at']),
        ];
    }
}
