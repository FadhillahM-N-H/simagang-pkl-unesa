<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Validator;
use App\Models\Feedback;
use App\Models\Laporan;
use App\Models\Notifikasi;

/** Verifikasi (setujui/tolak) dan komentar laporan oleh pembimbing magang (F-13, F-14). */
final class VerifikasiLaporanService
{
    private const MAKS_KOMENTAR = 1000;

    /** @return array{laporan_id?: int, status?: string, errors?: array<string,string>, error?: string, kode?: int} */
    public static function verifikasi(int $pembimbingId, array $in): array
    {
        $laporanId = (int) ($in['laporan_id'] ?? 0);
        $status    = strtolower(trim((string) ($in['status'] ?? '')));
        $komentar  = str_replace("\r\n", "\n", trim((string) ($in['komentar'] ?? '')));
        $errors    = [];

        $laporan = $laporanId > 0 ? Laporan::cariMilikPembimbing($laporanId, $pembimbingId) : null;
        if (!$laporan) {
            return ['error' => 'Laporan tidak ditemukan atau bukan bimbingan Anda.', 'kode' => 404];
        }
        if ($laporan['status'] !== 'menunggu') {
            return ['error' => 'Laporan ini tidak dalam status menunggu verifikasi.', 'kode' => 409];
        }

        if (!in_array($status, ['disetujui', 'ditolak'], true)) {
            $errors['status'] = 'Pilih keputusan verifikasi: Disetujui atau Ditolak.';
        }
        if ($status === 'ditolak' && $komentar === '') {
            $errors['komentar'] = 'Alasan penolakan wajib diisi saat menolak laporan.';
        } elseif (Validator::panjang($komentar) > self::MAKS_KOMENTAR) {
            $errors['komentar'] = 'Komentar maksimal ' . self::MAKS_KOMENTAR . ' karakter.';
        }

        if ($errors) {
            return ['errors' => $errors];
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $updated = Laporan::verifikasi($laporanId, $pembimbingId, $status);
            if ($updated === 0) {
                $pdo->rollBack();
                return ['error' => 'Status laporan sudah berubah, muat ulang halaman.', 'kode' => 409];
            }

            if ($komentar !== '') {
                Feedback::buat($laporanId, $pembimbingId, $komentar);
            }

            $judulNotif = $status === 'disetujui' ? 'Laporan Disetujui' : 'Laporan Ditolak';
            $pesanNotif = $status === 'disetujui'
                ? 'Laporan "' . $laporan['judul'] . '" telah disetujui pembimbing magang.'
                : 'Laporan "' . $laporan['judul'] . '" ditolak pembimbing magang. Alasan: ' . $komentar;
            $tipeNotif = $status === 'disetujui' ? 'laporan_disetujui' : 'laporan_ditolak';

            Notifikasi::buat(
                (int) $laporan['mahasiswa_id'],
                $judulNotif,
                $pesanNotif,
                $tipeNotif,
                'detail-laporan.php?id=' . $laporanId
            );

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        return ['laporan_id' => $laporanId, 'status' => $status];
    }

    /** @return array{feedback_id?: int, errors?: array<string,string>, error?: string, kode?: int} */
    public static function tambahKomentar(int $pembimbingId, array $in): array
    {
        $laporanId = (int) ($in['laporan_id'] ?? 0);
        $komentar  = str_replace("\r\n", "\n", trim((string) ($in['komentar'] ?? '')));
        $errors    = [];

        $laporan = $laporanId > 0 ? Laporan::cariMilikPembimbing($laporanId, $pembimbingId) : null;
        if (!$laporan) {
            return ['error' => 'Laporan tidak ditemukan atau bukan bimbingan Anda.', 'kode' => 404];
        }
        if ($laporan['status'] === 'draft') {
            return ['error' => 'Laporan yang masih draft belum bisa dikomentari.', 'kode' => 409];
        }

        if ($komentar === '') {
            $errors['komentar'] = 'Komentar tidak boleh kosong.';
        } elseif (Validator::panjang($komentar) > self::MAKS_KOMENTAR) {
            $errors['komentar'] = 'Komentar maksimal ' . self::MAKS_KOMENTAR . ' karakter.';
        }

        if ($errors) {
            return ['errors' => $errors];
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $feedbackId = Feedback::buat($laporanId, $pembimbingId, $komentar);
            Notifikasi::buat(
                (int) $laporan['mahasiswa_id'],
                'Komentar Baru Pembimbing',
                'Pembimbing memberi komentar pada laporan "' . $laporan['judul'] . '": ' . $komentar,
                'komentar_baru',
                'detail-laporan.php?id=' . $laporanId
            );
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        return ['feedback_id' => $feedbackId];
    }
}
