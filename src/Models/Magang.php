<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel magang: penugasan satu mahasiswa (assignment). */
final class Magang
{
    public static function semua(): array
    {
        $baris = Database::query('SELECT * FROM magang ORDER BY id')->fetchAll();
        return array_map([self::class, 'format'], $baris);
    }

    public static function cari(int $id): ?array
    {
        $r = Database::query('SELECT * FROM magang WHERE id = ?', [$id])->fetch();
        return $r ? self::format($r) : null;
    }

    /** Penugasan magang aktif (atau terbaru) milik seorang mahasiswa, lengkap dengan nama periode, pembimbing, dan dosen. */
    public static function cariAktifByMahasiswa(int $mahasiswaId): ?array
    {
        $r = Database::query(
            'SELECT m.*, p.nama_periode, pb.nama AS nama_pembimbing, ds.nama AS nama_dosen
             FROM magang m
             JOIN periode_magang p ON p.id = m.periode_id
             JOIN users pb ON pb.id = m.pembimbing_id
             JOIN users ds ON ds.id = m.dosen_id
             WHERE m.mahasiswa_id = ?
             ORDER BY (m.status = ?) DESC, m.id DESC
             LIMIT 1',
            [$mahasiswaId, 'berjalan']
        )->fetch();
        if (!$r) {
            return null;
        }
        $hasil = self::format($r);
        $hasil['nama_periode'] = $r['nama_periode'];
        $hasil['nama_pembimbing'] = $r['nama_pembimbing'];
        $hasil['nama_dosen'] = $r['nama_dosen'];
        return $hasil;
    }

    /** Aturan SRS: satu mahasiswa hanya boleh punya satu assignment per periode. */
    public static function cariByMahasiswaPeriode(int $mahasiswaId, int $periodeId): ?array
    {
        $r = Database::query(
            'SELECT * FROM magang WHERE mahasiswa_id = ? AND periode_id = ?',
            [$mahasiswaId, $periodeId]
        )->fetch();
        return $r ? self::format($r) : null;
    }

    public static function buat(array $d): int
    {
        Database::query(
            'INSERT INTO magang (mahasiswa_id, pembimbing_id, dosen_id, periode_id, nama_perusahaan,
                                 divisi, tanggal_mulai, tanggal_selesai, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $d['mahasiswa_id'], $d['pembimbing_id'], $d['dosen_id'], $d['periode_id'],
                $d['nama_perusahaan'], $d['divisi'], $d['tanggal_mulai'], $d['tanggal_selesai'],
                'berjalan', date('Y-m-d H:i:s'),
            ]
        );
        return (int) Database::pdo()->lastInsertId();
    }

    private static function format(array $r): array
    {
        return [
            'id'              => (int) $r['id'],
            'mahasiswa_id'    => (int) $r['mahasiswa_id'],
            'pembimbing_id'   => (int) $r['pembimbing_id'],
            'dosen_id'        => (int) $r['dosen_id'],
            'periode_id'      => (int) $r['periode_id'],
            'nama_perusahaan' => $r['nama_perusahaan'],
            'divisi'          => $r['divisi'],
            'tanggal_mulai'   => $r['tanggal_mulai'],
            'tanggal_selesai' => $r['tanggal_selesai'],
            'status'          => $r['status'],
            'created_at'      => str_replace(' ', 'T', (string) $r['created_at']),
        ];
    }
}
