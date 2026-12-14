<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel laporan, dibatasi pada kebutuhan modul Dosen. */
final class Laporan
{
    /** Semua laporan dari mahasiswa bimbingan seorang dosen. */
    public static function milikDosen(int $dosenId): array
    {
        return Database::query(
            'SELECT l.id, l.magang_id, l.tanggal, l.minggu_ke, l.judul, l.deskripsi, l.kendala,
                    l.status, l.diverifikasi_at, l.divalidasi_at
             FROM laporan l
             JOIN magang m ON m.id = l.magang_id
             WHERE m.dosen_id = ?
             ORDER BY l.magang_id, l.minggu_ke, l.tanggal, l.id',
            [$dosenId]
        )->fetchAll();
    }

    /**
     * Status semua laporan satu minggu. Dipanggil di dalam transaksi:
     * FOR UPDATE mengunci barisnya sampai validasi selesai (SQLite tidak mengenalnya).
     */
    public static function statusMinggu(int $magangId, int $mingguKe): array
    {
        $kunci = Database::pdo()->getAttribute(\PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
        return Database::query(
            'SELECT status FROM laporan WHERE magang_id = ? AND minggu_ke = ?' . $kunci,
            [$magangId, $mingguKe]
        )->fetchAll(\PDO::FETCH_COLUMN);
    }

    /** @return int jumlah laporan yang berubah menjadi divalidasi */
    public static function validasiMinggu(int $magangId, int $mingguKe, int $dosenId): int
    {
        $sekarang = date('Y-m-d H:i:s');
        return Database::query(
            "UPDATE laporan
             SET status = 'divalidasi', divalidasi_oleh = ?, divalidasi_at = ?, updated_at = ?
             WHERE magang_id = ? AND minggu_ke = ? AND status = 'disetujui'",
            [$dosenId, $sekarang, $sekarang, $magangId, $mingguKe]
        )->rowCount();
    }
}
