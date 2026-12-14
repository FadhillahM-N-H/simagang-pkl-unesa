<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Validator;
use App\Models\User;

/** Aturan bisnis kelola akun oleh admin (F-21). */
final class AkunService
{
    private const HURUF_SEMENTARA = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz';
    private const ANGKA_SEMENTARA = '23456789';

    /**
     * @return array{user?: array, errors?: array<string,string>}
     */
    public static function buat(array $in): array
    {
        $nama        = trim((string) ($in['nama'] ?? ''));
        $email       = strtolower(trim((string) ($in['email'] ?? '')));
        $role        = (string) ($in['role'] ?? '');
        $nomorInduk  = trim((string) ($in['nomor_induk'] ?? ''));
        $noHp        = trim((string) ($in['no_hp'] ?? ''));
        $password    = (string) ($in['password'] ?? '');
        $konfirmasi  = (string) ($in['konfirmasi'] ?? '');
        $aktif       = isset($in['is_active']) && in_array($in['is_active'], ['on', '1', 'true', true, 1], true);
        $errors      = [];

        // Nama
        if ($nama === '') {
            $errors['nama'] = 'Nama wajib diisi.';
        } elseif (Validator::panjang($nama) < 3) {
            $errors['nama'] = 'Nama minimal 3 karakter.';
        } elseif (Validator::panjang($nama) > 100) {
            $errors['nama'] = 'Nama maksimal 100 karakter.';
        } elseif (!preg_match("/^[A-Za-z .,']+$/", $nama)) {
            $errors['nama'] = 'Nama hanya boleh berisi huruf, spasi, titik, koma, atau tanda petik.';
        }

        // Email
        if ($email === '') {
            $errors['email'] = 'Email wajib diisi.';
        } elseif (!Validator::email($email) || Validator::panjang($email) > 100) {
            $errors['email'] = 'Format email tidak valid, contoh: nama@domain.com.';
        } elseif ($ada = User::cariByEmail($email)) {
            $errors['email'] = 'Email ini sudah dipakai oleh akun ' . $ada['nama'] . '.';
        }

        // Role
        if (!in_array($role, User::ROLE, true)) {
            $errors['role'] = 'Pilih role pengguna.';
        }

        // Nomor induk: aturan tergantung role
        if ($role === 'admin') {
            $nomorInduk = '';
        } elseif ($role === 'mahasiswa' || $role === 'dosen') {
            $panjang = $role === 'mahasiswa' ? 11 : 18;
            $label = $role === 'mahasiswa' ? 'NIM' : 'NIP';
            if ($nomorInduk === '') {
                $errors['nomor_induk'] = $label . ' wajib diisi untuk role ' . $role . '.';
            } elseif (!Validator::hanyaAngka($nomorInduk) || strlen($nomorInduk) !== $panjang) {
                $errors['nomor_induk'] = $label . ' harus ' . $panjang . ' digit angka.';
            }
        } elseif ($role === 'pembimbing' && Validator::panjang($nomorInduk) > 30) {
            $errors['nomor_induk'] = 'Nomor induk maksimal 30 karakter.';
        }
        if ($nomorInduk !== '' && !isset($errors['nomor_induk']) && ($ada = User::cariByNomorInduk($nomorInduk))) {
            $errors['nomor_induk'] = 'Nomor induk ini sudah terdaftar atas nama ' . $ada['nama'] . '.';
        }

        // No HP
        if ($noHp === '') {
            $errors['no_hp'] = 'No HP wajib diisi.';
        } elseif (!Validator::hanyaAngka($noHp)) {
            $errors['no_hp'] = 'No HP hanya boleh berisi angka.';
        } elseif (!str_starts_with($noHp, '08') || strlen($noHp) < 10 || strlen($noHp) > 13) {
            $errors['no_hp'] = 'No HP harus diawali 08 dan terdiri dari 10 sampai 13 digit.';
        }

        // Password
        if ($password === '') {
            $errors['password'] = 'Password wajib diisi.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password minimal 8 karakter.';
        } elseif (strlen($password) > 64) {
            $errors['password'] = 'Password maksimal 64 karakter.';
        } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'Password harus mengandung huruf dan angka.';
        }
        if ($konfirmasi === '') {
            $errors['konfirmasi'] = 'Ketik ulang password.';
        } elseif ($konfirmasi !== $password) {
            $errors['konfirmasi'] = 'Password tidak sama.';
        }

        if ($errors) {
            return ['errors' => $errors];
        }

        $id = User::buat([
            'nama'        => $nama,
            'email'       => $email,
            'password'    => password_hash($password, PASSWORD_DEFAULT),
            'role'        => $role,
            'nomor_induk' => $nomorInduk,
            'no_hp'       => $noHp,
            'is_active'   => $aktif,
        ]);
        return ['user' => User::cari($id)];
    }

    /**
     * Aktifkan atau nonaktifkan akun. Akun tidak dihapus agar datanya tetap tersimpan (SRS).
     * @return array{user?: array, error?: string}
     */
    public static function ubahStatus(int $adminId, int $targetId, bool $aktif): array
    {
        if ($targetId === $adminId) {
            return ['error' => 'Admin tidak bisa mengubah status akunnya sendiri.'];
        }
        if (!User::cari($targetId)) {
            return ['error' => 'Akun tidak ditemukan.'];
        }
        User::ubahStatus($targetId, $aktif);
        return ['user' => User::cari($targetId)];
    }

    /**
     * Buat password sementara acak, simpan hash-nya, kembalikan teks aslinya satu kali.
     * @return array{password?: string, user?: array, error?: string}
     */
    public static function resetPassword(int $targetId): array
    {
        $akun = User::cari($targetId);
        if (!$akun) {
            return ['error' => 'Akun tidak ditemukan.'];
        }
        $sementara = '';
        for ($i = 0; $i < 6; $i++) {
            $sementara .= self::HURUF_SEMENTARA[random_int(0, strlen(self::HURUF_SEMENTARA) - 1)];
        }
        for ($i = 0; $i < 3; $i++) {
            $sementara .= self::ANGKA_SEMENTARA[random_int(0, strlen(self::ANGKA_SEMENTARA) - 1)];
        }
        User::ubahPassword($targetId, password_hash($sementara, PASSWORD_DEFAULT));
        return ['password' => $sementara, 'user' => User::cari($targetId)];
    }
}
