<?php
declare(strict_types=1);

namespace App\Services;

use PDO;

/**
 * Data untuk modul Pembimbing Magang: mahasiswa bimbingan, laporan (tanpa draft),
 * lampiran, komentar, dan nilai pembimbing. Dipakai api/pembimbing/data.php.
 *
 * PENTING: file ini ditulis tanpa melihat folder src/ asli (hanya public/ yang dikirim).
 * Nama tabel mengikuti SRS Bab 5.3, dan koneksi database cukup diganti di pdo() di bawah.
 */
final class PembimbingService
{
    /** Tabel users tidak punya kolom prodi, jadi dipakai prodi tetap sesuai SRS. */
    public const PRODI = 'D4 Manajemen Informatika';

    /** Satu-satunya tempat koneksi database dipakai oleh modul pembimbing. */
    public static function pdo(): PDO
    {
        return \App\Core\Database::pdo();
    }

    /** Placeholder "?,?,?" untuk klausa IN. */
    public static function tanda(array $daftar): string
    {
        return implode(',', array_fill(0, count($daftar), '?'));
    }

    /** Catat notifikasi untuk satu pengguna (SRS F-03). */
    public static function notifikasi(int $userId, string $judul, string $pesan, string $tipe, string $tautan): void
    {
        $st = self::pdo()->prepare(
            'INSERT INTO notifikasi (user_id, judul, pesan, tipe, tautan, is_read, created_at)
             VALUES (?, ?, ?, ?, ?, 0, ?)'
        );
        $st->execute([$userId, $judul, $pesan, $tipe, $tautan, date('Y-m-d H:i:s')]);
    }

    public static function data(int $pembimbingId): array
    {
        $db = self::pdo();

        $st = $db->prepare(
            "SELECT m.id AS magang_id, m.mahasiswa_id, u.nama, u.nomor_induk AS nim, u.email, u.no_hp,
                    m.nama_perusahaan AS perusahaan, m.divisi, m.tanggal_mulai AS mulai,
                    m.tanggal_selesai AS selesai, m.status AS status_magang, p.nama_periode AS periode
               FROM magang m
               JOIN users u ON u.id = m.mahasiswa_id
               JOIN periode_magang p ON p.id = m.periode_id
              WHERE m.pembimbing_id = ?
              ORDER BY (m.status = 'berjalan') DESC, u.nama ASC"
        );
        $st->execute([$pembimbingId]);
        $baris = $st->fetchAll(PDO::FETCH_ASSOC);

        $mahasiswa = [];
        foreach ($baris as $b) {
            $mahasiswa[(int) $b['magang_id']] = [
                'magang_id'     => (int) $b['magang_id'],
                'mahasiswa_id'  => (int) $b['mahasiswa_id'],
                'nama'          => (string) $b['nama'],
                'nim'           => (string) ($b['nim'] ?? ''),
                'email'         => (string) ($b['email'] ?? ''),
                'no_hp'         => (string) ($b['no_hp'] ?? ''),
                'prodi'         => self::PRODI,
                'perusahaan'    => (string) $b['perusahaan'],
                'divisi'        => (string) ($b['divisi'] ?? ''),
                'periode'       => (string) $b['periode'],
                'mulai'         => $b['mulai'],
                'selesai'       => $b['selesai'],
                'status_magang' => (string) $b['status_magang'],
                'nilai'         => null,
                'laporan'       => [],
            ];
        }

        $hasil = [
            'pembimbing' => ['id' => $pembimbingId],
            'ringkasan'  => [
                'mahasiswa' => count($mahasiswa), 'laporan_masuk' => 0, 'menunggu' => 0,
                'disetujui' => 0, 'ditolak' => 0, 'divalidasi' => 0, 'belum_dinilai' => 0,
            ],
            'mahasiswa'  => [],
        ];
        if (!$mahasiswa) {
            return $hasil;
        }
        $idMagang = array_keys($mahasiswa);

        // Nilai pembimbing
        $st = $db->prepare('SELECT * FROM nilai_pembimbing WHERE magang_id IN (' . self::tanda($idMagang) . ')');
        $st->execute($idMagang);
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $n) {
            $mahasiswa[(int) $n['magang_id']]['nilai'] = [
                'disiplin'         => $n['nilai_disiplin'],
                'kerja_sama'       => $n['nilai_kerja_sama'],
                'kemampuan_teknis' => $n['nilai_kemampuan_teknis'],
                'inisiatif'        => $n['nilai_inisiatif'],
                'akhir'            => $n['nilai_akhir'],
                'catatan'          => (string) ($n['catatan'] ?? ''),
            ];
        }

        // Laporan yang sudah dikirim (draft tidak terlihat oleh pembimbing)
        $st = $db->prepare(
            "SELECT id, magang_id, tanggal, minggu_ke, judul, deskripsi, kendala, status, diverifikasi_at
               FROM laporan
              WHERE magang_id IN (" . self::tanda($idMagang) . ") AND status <> 'draft'
              ORDER BY tanggal DESC, id DESC"
        );
        $st->execute($idMagang);
        $laporan = $st->fetchAll(PDO::FETCH_ASSOC);

        $idLaporan = array_map(static fn(array $l): int => (int) $l['id'], $laporan);
        $lampiran = [];
        $feedback = [];
        if ($idLaporan) {
            $st = $db->prepare('SELECT id, laporan_id, nama_file, ukuran FROM lampiran WHERE laporan_id IN (' . self::tanda($idLaporan) . ') ORDER BY id');
            $st->execute($idLaporan);
            foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $a) {
                $lampiran[(int) $a['laporan_id']][] = [
                    'id' => (int) $a['id'], 'nama_file' => (string) $a['nama_file'], 'ukuran' => (int) $a['ukuran'],
                ];
            }

            $st = $db->prepare(
                'SELECT f.laporan_id, f.komentar, f.created_at AS waktu, u.nama AS nama_user, u.role AS role_user
                   FROM feedback f JOIN users u ON u.id = f.user_id
                  WHERE f.laporan_id IN (' . self::tanda($idLaporan) . ')
                  ORDER BY f.created_at, f.id'
            );
            $st->execute($idLaporan);
            foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $f) {
                $feedback[(int) $f['laporan_id']][] = [
                    'nama_user' => (string) $f['nama_user'], 'role_user' => (string) $f['role_user'],
                    'komentar'  => (string) $f['komentar'], 'waktu' => $f['waktu'],
                ];
            }
        }

        foreach ($laporan as $l) {
            $id = (int) $l['id'];
            $mahasiswa[(int) $l['magang_id']]['laporan'][] = [
                'id'              => $id,
                'tanggal'         => $l['tanggal'],
                'minggu_ke'       => (int) $l['minggu_ke'],
                'judul'           => (string) $l['judul'],
                'deskripsi'       => (string) $l['deskripsi'],
                'kendala'         => (string) ($l['kendala'] ?? ''),
                'status'          => (string) $l['status'],
                'diverifikasi_at' => $l['diverifikasi_at'],
                'lampiran'        => $lampiran[$id] ?? [],
                'feedback'        => $feedback[$id] ?? [],
            ];
            $hasil['ringkasan']['laporan_masuk']++;
            if (isset($hasil['ringkasan'][$l['status']])) {
                $hasil['ringkasan'][$l['status']]++;
            }
        }

        foreach ($mahasiswa as $m) {
            if ($m['nilai'] === null) {
                $hasil['ringkasan']['belum_dinilai']++;
            }
        }
        $hasil['mahasiswa'] = array_values($mahasiswa);
        return $hasil;
    }

    /** Lampiran milik laporan mahasiswa bimbingan (bukan draft), atau null. */
    public static function lampiran(int $pembimbingId, int $id): ?array
    {
        $st = self::pdo()->prepare(
            "SELECT a.id, a.nama_file, a.path_file, a.tipe_file, a.ukuran
               FROM lampiran a
               JOIN laporan l ON l.id = a.laporan_id
               JOIN magang m ON m.id = l.magang_id
              WHERE a.id = ? AND m.pembimbing_id = ? AND l.status <> 'draft'"
        );
        $st->execute([$id, $pembimbingId]);
        $baris = $st->fetch(PDO::FETCH_ASSOC);
        return $baris ?: null;
    }
}
