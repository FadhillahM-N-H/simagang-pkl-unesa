<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Config;
use App\Core\Database;
use App\Core\Validator;
use App\Models\Lampiran;
use App\Models\Laporan;
use App\Models\Magang;

/** Aturan bisnis pengisian dan pengubahan laporan harian mahasiswa (F-05, F-06, F-07). */
final class LaporanService
{
    public const MAKS_UKURAN = 5 * 1024 * 1024; // 5 MB
    public const EKSTENSI_BOLEH = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];

    private const MIME_BY_EXT = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'pdf'  => 'application/pdf',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];

    public static function dirUpload(): string
    {
        return Config::root() . '/storage/uploads';
    }

    /**
     * @return array{laporan?: array, errors?: array<string,string>, error?: string, statusCode?: int}
     */
    public static function simpan(int $mahasiswaId, array $in, ?array $file = null): array
    {
        $magang = Magang::cariAktifByMahasiswa($mahasiswaId);
        if (!$magang) {
            return [
                'error'      => 'Anda belum memiliki penugasan magang aktif. Hubungi admin prodi.',
                'statusCode' => 422,
            ];
        }

        $id        = (int) ($in['id'] ?? 0);
        $tanggal   = trim((string) ($in['tanggal'] ?? ''));
        $mingguKe  = (int) ($in['minggu_ke'] ?? 0);
        $judul     = trim((string) ($in['judul'] ?? ''));
        $deskripsi = trim((string) ($in['deskripsi'] ?? ''));
        $kendala   = trim((string) ($in['kendala'] ?? ''));
        $status    = strtolower(trim((string) ($in['status'] ?? '')));
        $errors    = [];

        if ($id > 0) {
            $lama = Laporan::cariMilikMahasiswa($id, $mahasiswaId);
            if (!$lama) {
                return ['error' => 'Laporan tidak ditemukan.', 'statusCode' => 404];
            }
            if (!in_array($lama['status'], Laporan::STATUS_BISA_EDIT, true)) {
                return [
                    'error'      => 'Laporan yang sudah dikirim, disetujui, atau divalidasi tidak dapat diubah.',
                    'statusCode' => 422,
                ];
            }
        }

        if (!in_array($status, ['draft', 'menunggu'], true)) {
            $errors['status'] = 'Status laporan harus draft atau menunggu.';
        }

        $hariIni = date('Y-m-d');
        if ($tanggal === '') {
            $errors['tanggal'] = 'Tanggal kegiatan wajib diisi.';
        } elseif (!Validator::tanggal($tanggal)) {
            $errors['tanggal'] = 'Format tanggal tidak valid.';
        } elseif ($tanggal > $hariIni) {
            $errors['tanggal'] = 'Tanggal tidak boleh melebihi hari ini.';
        }

        if ($mingguKe < 1 || $mingguKe > 52) {
            $errors['minggu_ke'] = 'Pilih minggu ke-1 sampai 52.';
        }

        if ($judul === '') {
            $errors['judul'] = 'Judul kegiatan wajib diisi.';
        } elseif (Validator::panjang($judul) < 3) {
            $errors['judul'] = 'Judul kegiatan minimal 3 karakter.';
        } elseif (Validator::panjang($judul) > 150) {
            $errors['judul'] = 'Judul kegiatan maksimal 150 karakter.';
        }

        if ($deskripsi === '') {
            $errors['deskripsi'] = 'Deskripsi pekerjaan wajib diisi.';
        }

        $upload = null;
        if ($file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $errCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
            if ($errCode === UPLOAD_ERR_INI_SIZE || $errCode === UPLOAD_ERR_FORM_SIZE) {
                $errors['lampiran'] = 'Ukuran file melebihi batas maksimal server (5 MB).';
            } elseif ($errCode !== UPLOAD_ERR_OK) {
                $errors['lampiran'] = 'Gagal mengunggah file lampiran.';
            } else {
                $namaAsli = basename((string) ($file['name'] ?? ''));
                $ext = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));
                $ukuran = (int) ($file['size'] ?? 0);

                if (!in_array($ext, self::EKSTENSI_BOLEH, true)) {
                    $errors['lampiran'] = 'Format file harus JPG, PNG, PDF, atau DOCX.';
                } elseif ($ukuran <= 0 || $ukuran > self::MAKS_UKURAN) {
                    $errors['lampiran'] = 'Ukuran file maksimal 5 MB.';
                } else {
                    $upload = [
                        'tmp_name'  => (string) $file['tmp_name'],
                        'nama_file' => mb_substr($namaAsli, 0, 255),
                        'ext'       => $ext,
                        'tipe_file' => self::MIME_BY_EXT[$ext],
                        'ukuran'    => $ukuran,
                    ];
                }
            }
        }

        if ($errors) {
            return ['errors' => $errors];
        }

        $dir = self::dirUpload();
        if ($upload !== null && !is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            return ['error' => 'Folder penyimpanan lampiran tidak tersedia.', 'statusCode' => 500];
        }

        $pathBaru = null;
        $fileLama = null;

        if ($upload !== null) {
            $namaSimpan = date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $upload['ext'];
            $tujuan = $dir . '/' . $namaSimpan;
            $berhasil = is_uploaded_file($upload['tmp_name'])
                ? move_uploaded_file($upload['tmp_name'], $tujuan)
                : copy($upload['tmp_name'], $tujuan);

            if (!$berhasil) {
                return ['error' => 'Gagal menyimpan file lampiran ke server.', 'statusCode' => 500];
            }
            $pathBaru = $namaSimpan;
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $payload = [
                'magang_id' => $magang['id'],
                'tanggal'   => $tanggal,
                'minggu_ke' => $mingguKe,
                'judul'     => $judul,
                'deskripsi' => $deskripsi,
                'kendala'   => $kendala,
                'status'    => $status,
            ];

            if ($id > 0) {
                Laporan::perbarui($id, $payload);
                $laporanId = $id;
            } else {
                $laporanId = Laporan::buat($payload);
            }

            if ($upload !== null && $pathBaru !== null) {
                $hasilLampiran = Lampiran::simpanUntukLaporan($laporanId, [
                    'nama_file' => $upload['nama_file'],
                    'path_file' => $pathBaru,
                    'tipe_file' => $upload['tipe_file'],
                    'ukuran'    => $upload['ukuran'],
                ]);
                $fileLama = $hasilLampiran['file_lama'];
            }

            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            if ($pathBaru !== null && is_file($dir . '/' . $pathBaru)) {
                @unlink($dir . '/' . $pathBaru);
            }
            throw $e;
        }

        if ($fileLama !== null && $fileLama !== $pathBaru) {
            $targetLama = $dir . '/' . basename($fileLama);
            if (is_file($targetLama)) {
                @unlink($targetLama);
            }
        }

        return ['laporan' => Laporan::cari($laporanId), 'isNew' => $id === 0];
    }
}
