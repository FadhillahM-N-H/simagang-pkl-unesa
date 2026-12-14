<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Validator;
use App\Models\Magang;
use App\Models\Periode;
use App\Models\User;

/** Aturan bisnis kelola assignment oleh admin (F-23). */
final class AssignmentService
{
    /** Magang minimal 4 minggu (28 hari antara tanggal mulai dan selesai). */
    private const MINIMAL_HARI = 28;

    /**
     * @return array{magang?: array, errors?: array<string,string>}
     */
    public static function buat(array $in): array
    {
        $idPeriode  = (int) ($in['periode_id'] ?? 0);
        $idMhs      = (int) ($in['mahasiswa_id'] ?? 0);
        $idPembimbing = (int) ($in['pembimbing_id'] ?? 0);
        $idDosen    = (int) ($in['dosen_id'] ?? 0);
        $perusahaan = trim((string) ($in['nama_perusahaan'] ?? ''));
        $divisi     = trim((string) ($in['divisi'] ?? ''));
        $mulai      = (string) ($in['tanggal_mulai'] ?? '');
        $selesai    = (string) ($in['tanggal_selesai'] ?? '');
        $errors     = [];

        // Periode harus ada dan masih aktif
        $periode = $idPeriode > 0 ? Periode::cari($idPeriode) : null;
        if ($idPeriode === 0) {
            $errors['periode_id'] = 'Pilih periode magang.';
        } elseif (!$periode || $periode['status'] !== 'aktif') {
            $errors['periode_id'] = 'Periode ini sudah tidak aktif.';
        }

        // Mahasiswa, pembimbing, dosen: role sesuai dan akun aktif
        $cek = [
            'mahasiswa_id'  => [$idMhs, 'mahasiswa', 'mahasiswa'],
            'pembimbing_id' => [$idPembimbing, 'pembimbing', 'pembimbing magang'],
            'dosen_id'      => [$idDosen, 'dosen', 'dosen pembimbing'],
        ];
        foreach ($cek as $kolom => [$id, $role, $label]) {
            $akun = $id > 0 ? User::cari($id) : null;
            if ($id === 0) {
                $errors[$kolom] = 'Pilih ' . $label . '.';
            } elseif (!$akun || $akun['role'] !== $role) {
                $errors[$kolom] = 'Akun yang dipilih bukan ' . $label . '.';
            } elseif (!$akun['is_active']) {
                $errors[$kolom] = 'Akun ' . $akun['nama'] . ' sedang nonaktif.';
            }
        }

        // Satu mahasiswa hanya satu assignment per periode
        if (!isset($errors['mahasiswa_id']) && !isset($errors['periode_id'])) {
            $ada = Magang::cariByMahasiswaPeriode($idMhs, $idPeriode);
            if ($ada) {
                $errors['mahasiswa_id'] = 'Sudah ditugaskan di ' . $ada['nama_perusahaan']
                    . ' pada periode ini. Satu mahasiswa hanya boleh punya satu assignment per periode.';
            }
        }

        // Perusahaan dan divisi
        if ($perusahaan === '') {
            $errors['nama_perusahaan'] = 'Nama perusahaan wajib diisi.';
        } elseif (Validator::panjang($perusahaan) < 3) {
            $errors['nama_perusahaan'] = 'Nama perusahaan minimal 3 karakter.';
        } elseif (Validator::panjang($perusahaan) > 150) {
            $errors['nama_perusahaan'] = 'Nama perusahaan maksimal 150 karakter.';
        }
        if ($divisi === '') {
            $errors['divisi'] = 'Divisi wajib diisi.';
        } elseif (Validator::panjang($divisi) > 100) {
            $errors['divisi'] = 'Divisi maksimal 100 karakter.';
        }

        // Tanggal
        $mulaiBenar = Validator::tanggal($mulai);
        $selesaiBenar = Validator::tanggal($selesai);
        if ($mulai === '') {
            $errors['tanggal_mulai'] = 'Wajib diisi.';
        } elseif (!$mulaiBenar) {
            $errors['tanggal_mulai'] = 'Format tanggal tidak valid.';
        } elseif ($periode && ($mulai < $periode['tanggal_mulai'] || $mulai > $periode['tanggal_selesai'])) {
            $errors['tanggal_mulai'] = 'Di luar rentang periode.';
        }

        if ($selesai === '') {
            $errors['tanggal_selesai'] = 'Wajib diisi.';
        } elseif (!$selesaiBenar) {
            $errors['tanggal_selesai'] = 'Format tanggal tidak valid.';
        } elseif ($mulaiBenar && $selesai <= $mulai) {
            $errors['tanggal_selesai'] = 'Harus setelah tanggal mulai.';
        } elseif ($periode && $selesai > $periode['tanggal_selesai']) {
            $errors['tanggal_selesai'] = 'Melewati akhir periode.';
        } elseif ($mulaiBenar && Validator::selisihHari($mulai, $selesai) < self::MINIMAL_HARI) {
            $errors['tanggal_selesai'] = 'Terlalu singkat, minimal 4 minggu.';
        }

        if ($errors) {
            return ['errors' => $errors];
        }

        $id = Magang::buat([
            'mahasiswa_id'    => $idMhs,
            'pembimbing_id'   => $idPembimbing,
            'dosen_id'        => $idDosen,
            'periode_id'      => $idPeriode,
            'nama_perusahaan' => $perusahaan,
            'divisi'          => $divisi,
            'tanggal_mulai'   => $mulai,
            'tanggal_selesai' => $selesai,
        ]);
        return ['magang' => Magang::cari($id)];
    }
}
