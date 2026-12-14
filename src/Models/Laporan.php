<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel laporan untuk kebutuhan modul Mahasiswa, Pembimbing, dan Dosen. */
final class Laporan
{
    /** Semua laporan milik satu magang mahasiswa, termasuk daftar lampiran & feedback. */
    public static function semuaByMagang(int $magangId): array
    {
        $rows = Database::query(
            'SELECT l.id, l.magang_id, l.tanggal, l.minggu_ke, l.judul, l.deskripsi, l.kendala,
                    l.status, l.diverifikasi_oleh, l.diverifikasi_at, l.divalidasi_oleh, l.divalidasi_at,
                    l.created_at, l.updated_at
             FROM laporan l
             WHERE l.magang_id = ?
             ORDER BY l.tanggal DESC, l.id DESC',
            [$magangId]
        )->fetchAll();

        if (!$rows) {
            return [];
        }

        $ids = array_column($rows, 'id');
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $lampiranList = Database::query(
            "SELECT id, laporan_id, nama_file, path_file, tipe_file, ukuran, created_at
             FROM lampiran
             WHERE laporan_id IN ($placeholders)
             ORDER BY id ASC",
            $ids
        )->fetchAll();

        $feedbackList = Database::query(
            "SELECT f.id, f.laporan_id, f.user_id, f.komentar, f.created_at,
                    u.nama AS nama_pemberi, u.role AS role_pemberi
             FROM feedback f
             JOIN users u ON u.id = f.user_id
             WHERE f.laporan_id IN ($placeholders)
             ORDER BY f.created_at ASC, f.id ASC",
            $ids
        )->fetchAll();

        $lampiranByLaporan = [];
        foreach ($lampiranList as $lamp) {
            $lampiranByLaporan[(int)$lamp['laporan_id']][] = $lamp;
        }

        $feedbackByLaporan = [];
        foreach ($feedbackList as $fb) {
            $feedbackByLaporan[(int)$fb['laporan_id']][] = $fb;
        }

        foreach ($rows as &$row) {
            $id = (int)$row['id'];
            $row['lampiran'] = $lampiranByLaporan[$id] ?? [];
            $row['feedback'] = $feedbackByLaporan[$id] ?? [];
        }
        unset($row);

        return $rows;
    }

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

    /** Semua laporan non-draft dari mahasiswa bimbingan seorang pembimbing magang. */
    public static function milikPembimbing(int $pembimbingId): array
    {
        return Database::query(
            'SELECT l.id, l.magang_id, l.tanggal, l.minggu_ke, l.judul, l.deskripsi, l.kendala,
                    l.status, l.diverifikasi_oleh, l.diverifikasi_at, l.divalidasi_at,
                    l.created_at, l.updated_at
             FROM laporan l
             JOIN magang m ON m.id = l.magang_id
             WHERE m.pembimbing_id = ?
             ORDER BY l.magang_id, l.minggu_ke, l.tanggal, l.id',
            [$pembimbingId]
        )->fetchAll();
    }

    /** Cari satu laporan milik mahasiswa bimbingan pembimbing tertentu. */
    public static function cariMilikPembimbing(int $laporanId, int $pembimbingId): ?array
    {
        $r = Database::query(
            'SELECT l.*, m.mahasiswa_id, m.pembimbing_id, m.dosen_id, m.nama_perusahaan
             FROM laporan l
             JOIN magang m ON m.id = l.magang_id
             WHERE l.id = ? AND m.pembimbing_id = ?',
            [$laporanId, $pembimbingId]
        )->fetch();
        return $r ?: null;
    }

    /** Verifikasi (setujui/tolak) satu laporan yang berstatus menunggu. */
    public static function verifikasi(int $laporanId, int $pembimbingId, string $status): int
    {
        $sekarang = date('Y-m-d H:i:s');
        return Database::query(
            "UPDATE laporan
             SET status = ?, diverifikasi_oleh = ?, diverifikasi_at = ?, updated_at = ?
             WHERE id = ? AND status = 'menunggu'",
            [$status, $pembimbingId, $sekarang, $sekarang, $laporanId]
        )->rowCount();
    }
}