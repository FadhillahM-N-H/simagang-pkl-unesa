<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel periode_magang. */
final class Periode
{
    public static function semua(): array
    {
        $baris = Database::query('SELECT * FROM periode_magang ORDER BY tanggal_mulai, id')->fetchAll();
        return array_map([self::class, 'format'], $baris);
    }

    public static function cari(int $id): ?array
    {
        $r = Database::query('SELECT * FROM periode_magang WHERE id = ?', [$id])->fetch();
        return $r ? self::format($r) : null;
    }

    private static function format(array $r): array
    {
        return [
            'id'              => (int) $r['id'],
            'nama_periode'    => $r['nama_periode'],
            'tanggal_mulai'   => $r['tanggal_mulai'],
            'tanggal_selesai' => $r['tanggal_selesai'],
            'status'          => $r['status'],
            'created_at'      => str_replace(' ', 'T', (string) $r['created_at']),
        ];
    }
}
