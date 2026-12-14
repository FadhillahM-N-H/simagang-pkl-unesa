<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Laporan;

/** Menyusun data halaman Dosen: hanya mahasiswa bimbingan dosen yang login. */
final class DosenService
{
    private const STATUS = ['draft', 'menunggu', 'disetujui', 'ditolak', 'divalidasi'];

    /**
     * Minggu siap divalidasi bila semua laporannya sudah disetujui
     * (sebagian boleh sudah divalidasi) dan masih ada yang belum divalidasi.
     *
     * @param string[] $status
     */
    public static function mingguSiap(array $status): bool
    {
        return $status !== []
            && array_diff($status, ['disetujui', 'divalidasi']) === []
            && in_array('disetujui', $status, true);
    }

    public static function data(int $dosenId): array
    {
        $magang = Database::query(
            'SELECT m.id, m.nama_perusahaan, m.divisi, m.status,
                    u.nama, u.nomor_induk AS nim, p.nama_periode,
                    nd.nilai_laporan, nd.nilai_keaktifan, nd.nilai_akhir, nd.catatan,
                    np.nilai_akhir AS nilai_pembimbing
             FROM magang m
             JOIN users u ON u.id = m.mahasiswa_id
             JOIN periode_magang p ON p.id = m.periode_id
             LEFT JOIN nilai_dosen nd ON nd.magang_id = m.id
             LEFT JOIN nilai_pembimbing np ON np.magang_id = m.id
             WHERE m.dosen_id = ?
             ORDER BY u.nama, m.id',
            [$dosenId]
        )->fetchAll();

        // kelompokkan laporan: magang -> minggu -> daftar laporan
        $laporan = [];
        foreach (Laporan::milikDosen($dosenId) as $l) {
            $laporan[(int) $l['magang_id']][(int) $l['minggu_ke']][] = $l;
        }

        $mahasiswa = [];
        $antrean = [];
        $terbaru = [];
        $ringkasan = ['mahasiswa' => 0, 'menunggu' => 0, 'divalidasi' => 0, 'belum_dinilai' => 0, 'siap_divalidasi' => 0];

        foreach ($magang as $m) {
            $id = (int) $m['id'];
            $jumlah = array_fill_keys(self::STATUS, 0);
            $minggu = [];

            foreach ($laporan[$id] ?? [] as $ke => $daftar) {
                $status = array_column($daftar, 'status');
                foreach ($daftar as $l) {
                    $jumlah[$l['status']]++;
                    if ($l['status'] === 'disetujui' || $l['status'] === 'divalidasi') {
                        $terbaru[] = [
                            'nama'    => $m['nama'],
                            'judul'   => $l['judul'],
                            'minggu'  => $ke,
                            'status'  => $l['status'],
                            'waktu'   => (string) ($l['status'] === 'divalidasi' ? $l['divalidasi_at'] : $l['diverifikasi_at']),
                            'id'      => (int) $l['id'],
                        ];
                    }
                }

                $item = [
                    'minggu_ke' => $ke,
                    'dari'      => $daftar[0]['tanggal'],
                    'sampai'    => $daftar[count($daftar) - 1]['tanggal'],
                    'siap'      => self::mingguSiap($status),
                    'selesai'   => array_diff($status, ['divalidasi']) === [],
                    'disetujui' => count(array_keys($status, 'disetujui', true)),
                    'laporan'   => array_map(fn(array $l): array => [
                        'id'        => (int) $l['id'],
                        'tanggal'   => $l['tanggal'],
                        'judul'     => $l['judul'],
                        'deskripsi' => $l['deskripsi'],
                        'kendala'   => (string) $l['kendala'],
                        'status'    => $l['status'],
                    ], $daftar),
                ];
                $minggu[] = $item;

                if ($item['siap']) {
                    $antrean[] = ['magang_id' => $id, 'nama' => $m['nama'], 'nim' => $m['nim']] + $item;
                    $ringkasan['siap_divalidasi'] += $item['disetujui'];
                }
            }

            $nilai = $m['nilai_akhir'] === null ? null : [
                'laporan'   => (float) $m['nilai_laporan'],
                'keaktifan' => (float) $m['nilai_keaktifan'],
                'akhir'     => (float) $m['nilai_akhir'],
                'catatan'   => (string) $m['catatan'],
            ];

            $ringkasan['mahasiswa']++;
            $ringkasan['menunggu'] += $jumlah['menunggu'];
            $ringkasan['divalidasi'] += $jumlah['divalidasi'];
            $ringkasan['belum_dinilai'] += $nilai === null ? 1 : 0;

            $mahasiswa[] = [
                'magang_id'        => $id,
                'nama'             => $m['nama'],
                'nim'              => $m['nim'],
                'perusahaan'       => $m['nama_perusahaan'],
                'divisi'           => $m['divisi'],
                'periode'          => $m['nama_periode'],
                'status_magang'    => $m['status'],
                'jumlah'           => $jumlah,
                'minggu'           => $minggu,
                'nilai'            => $nilai,
                'nilai_pembimbing' => $m['nilai_pembimbing'] === null ? null : (float) $m['nilai_pembimbing'],
            ];
        }

        // antrean: minggu paling lama dulu; tabel: 5 laporan paling baru diproses
        usort($antrean, fn($a, $b) => [$a['sampai'], $a['nama']] <=> [$b['sampai'], $b['nama']]);
        usort($terbaru, fn($a, $b) => [$b['waktu'], $b['id']] <=> [$a['waktu'], $a['id']]);

        return [
            'ringkasan' => $ringkasan,
            'antrean'   => $antrean,
            'terbaru'   => array_slice($terbaru, 0, 5),
            'mahasiswa' => $mahasiswa,
        ];
    }
}
