<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Laporan;
use App\Models\Magang;

/** Validasi laporan per minggu oleh dosen pembimbing. */
final class ValidasiService
{
    /** @return array{jumlah?: int, pesan?: string, kode?: int} */
    public static function validasiMinggu(int $dosenId, array $in): array
    {
        $magangId = (int) ($in['magang_id'] ?? 0);
        $mingguKe = (int) ($in['minggu_ke'] ?? 0);

        $magang = $magangId > 0 ? Magang::cari($magangId) : null;
        if (!$magang || $magang['dosen_id'] !== $dosenId) {
            return ['pesan' => 'Mahasiswa ini bukan bimbingan Anda.', 'kode' => 403];
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            // syarat diperiksa lagi di server: tombol nonaktif di browser bisa diakali
            if (!DosenService::mingguSiap(Laporan::statusMinggu($magangId, $mingguKe))) {
                $pdo->rollBack();
                return ['pesan' => 'Minggu ini belum bisa divalidasi. Semua laporannya harus sudah disetujui.', 'kode' => 409];
            }
            $jumlah = Laporan::validasiMinggu($magangId, $mingguKe, $dosenId);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
        return ['jumlah' => $jumlah];
    }
}
