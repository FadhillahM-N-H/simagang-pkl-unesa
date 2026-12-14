<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Feedback;
use App\Models\Lampiran;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\User;

/** Menyusun seluruh data modul Pembimbing Magang (hanya mahasiswa bimbingannya). */
final class PembimbingService
{
    private const STATUS = ['menunggu', 'disetujui', 'ditolak', 'divalidasi'];

    public static function data(int $pembimbingId): array
    {
        $profil = User::cari($pembimbingId);

        $magang = Database::query(
            'SELECT m.id, m.mahasiswa_id, m.dosen_id, m.periode_id,
                    m.nama_perusahaan, m.divisi, m.tanggal_mulai, m.tanggal_selesai, m.status,
                    u.nama, u.nomor_induk AS nim, u.email, u.no_hp,
                    d.nama AS nama_dosen,
                    p.nama_periode, p.tanggal_mulai AS periode_mulai,
                    p.tanggal_selesai AS periode_selesai, p.status AS periode_status,
                    np.nilai_disiplin, np.nilai_kerja_sama, np.nilai_kemampuan_teknis,
                    np.nilai_inisiatif, np.nilai_akhir, np.catatan, np.updated_at AS nilai_updated_at
             FROM magang m
             JOIN users u ON u.id = m.mahasiswa_id
             JOIN users d ON d.id = m.dosen_id
             JOIN periode_magang p ON p.id = m.periode_id
             LEFT JOIN nilai_pembimbing np ON np.magang_id = m.id
             WHERE m.pembimbing_id = ?
             ORDER BY u.nama, m.id',
            [$pembimbingId]
        )->fetchAll();

        $lampiranMap = Lampiran::mapByPembimbing($pembimbingId);
        $feedbackMap = Feedback::mapByPembimbing($pembimbingId);

        $laporanPerMagang = [];
        foreach (Laporan::milikPembimbing($pembimbingId) as $l) {
            if ($l['status'] === 'draft') {
                continue;
            }
            $laporanPerMagang[(int) $l['magang_id']][(int) $l['minggu_ke']][] = $l;
        }

        $periodeMap = [];
        $mahasiswa = [];
        $menungguList = [];
        $terbaru = [];
        $ringkasan = [
            'mahasiswa'     => 0,
            'laporan_masuk' => 0,
            'menunggu'      => 0,
            'disetujui'     => 0,
            'ditolak'       => 0,
            'divalidasi'    => 0,
            'belum_dinilai' => 0,
        ];

        foreach ($magang as $m) {
            $id = (int) $m['id'];
            $pId = (int) $m['periode_id'];
            if (!isset($periodeMap[$pId])) {
                $periodeMap[$pId] = [
                    'id'              => $pId,
                    'nama_periode'    => $m['nama_periode'],
                    'tanggal_mulai'   => $m['periode_mulai'],
                    'tanggal_selesai' => $m['periode_selesai'],
                    'status'          => $m['periode_status'],
                    'peserta'         => 0,
                ];
            }
            $periodeMap[$pId]['peserta']++;

            $jumlah = array_fill_keys(self::STATUS, 0);
            $minggu = [];

            foreach ($laporanPerMagang[$id] ?? [] as $ke => $daftar) {
                $daftarLaporan = [];
                foreach ($daftar as $l) {
                    $lid = (int) $l['id'];
                    $jumlah[$l['status']]++;

                    $itemLap = [
                        'id'              => $lid,
                        'magang_id'       => $id,
                        'tanggal'         => $l['tanggal'],
                        'minggu_ke'       => $ke,
                        'judul'           => $l['judul'],
                        'deskripsi'       => $l['deskripsi'],
                        'kendala'         => (string) ($l['kendala'] ?? ''),
                        'status'          => $l['status'],
                        'diverifikasi_at' => $l['diverifikasi_at'] ? str_replace(' ', 'T', (string) $l['diverifikasi_at']) : null,
                        'divalidasi_at'   => $l['divalidasi_at'] ? str_replace(' ', 'T', (string) $l['divalidasi_at']) : null,
                        'created_at'      => str_replace(' ', 'T', (string) $l['created_at']),
                        'updated_at'      => str_replace(' ', 'T', (string) $l['updated_at']),
                        'lampiran'        => $lampiranMap[$lid] ?? null,
                        'feedback'        => $feedbackMap[$lid] ?? [],
                    ];
                    $daftarLaporan[] = $itemLap;

                    $ringkasanItem = [
                        'id'         => $lid,
                        'magang_id'  => $id,
                        'nama'       => $m['nama'],
                        'nim'        => $m['nim'],
                        'perusahaan' => $m['nama_perusahaan'],
                        'judul'      => $l['judul'],
                        'tanggal'    => $l['tanggal'],
                        'minggu_ke'  => $ke,
                        'status'     => $l['status'],
                        'waktu'      => str_replace(' ', 'T', (string) $l['updated_at']),
                    ];
                    $terbaru[] = $ringkasanItem;
                    if ($l['status'] === 'menunggu') {
                        $menungguList[] = $ringkasanItem;
                    }
                }

                $minggu[] = [
                    'minggu_ke' => $ke,
                    'dari'      => $daftar[0]['tanggal'],
                    'sampai'    => $daftar[count($daftar) - 1]['tanggal'],
                    'laporan'   => $daftarLaporan,
                ];
            }

            $nilai = $m['nilai_akhir'] === null ? null : [
                'disiplin'         => (float) $m['nilai_disiplin'],
                'kerja_sama'       => (float) $m['nilai_kerja_sama'],
                'kemampuan_teknis' => (float) $m['nilai_kemampuan_teknis'],
                'inisiatif'        => (float) $m['nilai_inisiatif'],
                'akhir'            => (float) $m['nilai_akhir'],
                'catatan'          => (string) ($m['catatan'] ?? ''),
                'updated_at'       => str_replace(' ', 'T', (string) $m['nilai_updated_at']),
            ];

            $totalLaporan = array_sum($jumlah);
            $ringkasan['mahasiswa']++;
            $ringkasan['laporan_masuk'] += $totalLaporan;
            $ringkasan['menunggu'] += $jumlah['menunggu'];
            $ringkasan['disetujui'] += $jumlah['disetujui'];
            $ringkasan['ditolak'] += $jumlah['ditolak'];
            $ringkasan['divalidasi'] += $jumlah['divalidasi'];
            $ringkasan['belum_dinilai'] += $nilai === null ? 1 : 0;

            $mahasiswa[] = [
                'magang_id'       => $id,
                'mahasiswa_id'    => (int) $m['mahasiswa_id'],
                'nama'            => $m['nama'],
                'nim'             => $m['nim'],
                'email'           => $m['email'],
                'no_hp'           => $m['no_hp'],
                'perusahaan'      => $m['nama_perusahaan'],
                'divisi'          => $m['divisi'],
                'periode_id'      => $pId,
                'periode'         => $m['nama_periode'],
                'tanggal_mulai'   => $m['tanggal_mulai'],
                'tanggal_selesai' => $m['tanggal_selesai'],
                'status_magang'   => $m['status'],
                'nama_dosen'      => $m['nama_dosen'],
                'jumlah'          => $jumlah,
                'total_laporan'   => $totalLaporan,
                'minggu'          => $minggu,
                'nilai'           => $nilai,
            ];
        }

        usort($menungguList, fn($a, $b) => [$a['tanggal'], $a['id']] <=> [$b['tanggal'], $b['id']]);
        usort($terbaru, fn($a, $b) => [$b['waktu'], $b['id']] <=> [$a['waktu'], $a['id']]);

        $notifikasi = Notifikasi::milikUser($pembimbingId);
        $unread = 0;
        foreach ($notifikasi as $n) {
            if (!$n['is_read']) {
                $unread++;
            }
        }

        return [
            'profil'        => $profil,
            'ringkasan'     => $ringkasan,
            'periode'       => array_values($periodeMap),
            'menunggu_list' => $menungguList,
            'terbaru'       => array_slice($terbaru, 0, 10),
            'mahasiswa'     => $mahasiswa,
            'notifikasi'    => $notifikasi,
            'unread_notif'  => $unread,
        ];
    }
}
