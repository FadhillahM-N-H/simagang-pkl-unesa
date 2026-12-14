<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Validator;
use App\Models\User;

/** Pembaruan data profil dan password oleh pengguna yang login (F-04, SRS 6.2.4). */
final class ProfilService
{
    /** @return array{user?: array, errors?: array<string,string>} */
    public static function ubahProfil(int $userId, array $in): array
    {
        $akun = User::cari($userId);
        if (!$akun) {
            return ['errors' => ['nama' => 'Akun tidak ditemukan.']];
        }

        $nama       = trim((string) ($in['nama'] ?? ''));
        $noHp       = trim((string) ($in['no_hp'] ?? ''));
        $nomorInduk = trim((string) ($in['nomor_induk'] ?? ''));
        $errors     = [];

        if ($nama === '') {
            $errors['nama'] = 'Nama wajib diisi.';
        } elseif (Validator::panjang($nama) < 3) {
            $errors['nama'] = 'Nama minimal 3 karakter.';
        } elseif (Validator::panjang($nama) > 100) {
            $errors['nama'] = 'Nama maksimal 100 karakter.';
        } elseif (!preg_match("/^[A-Za-z .,']+$/", $nama)) {
            $errors['nama'] = 'Nama hanya boleh berisi huruf, spasi, titik, koma, atau tanda petik.';
        }

        if ($noHp === '') {
            $errors['no_hp'] = 'No HP wajib diisi.';
        } elseif (!Validator::hanyaAngka($noHp)) {
            $errors['no_hp'] = 'No HP hanya boleh berisi angka.';
        } elseif (!str_starts_with($noHp, '08') || strlen($noHp) < 10 || strlen($noHp) > 13) {
            $errors['no_hp'] = 'No HP harus diawali 08 dan terdiri dari 10 sampai 13 digit.';
        }

        if ($akun['role'] === 'pembimbing') {
            if (Validator::panjang($nomorInduk) > 30) {
                $errors['nomor_induk'] = 'ID Pegawai maksimal 30 karakter.';
            } elseif ($nomorInduk !== '' && ($ada = User::cariByNomorInduk($nomorInduk)) && (int) $ada['id'] !== $userId) {
                $errors['nomor_induk'] = 'Nomor induk ini sudah terdaftar atas nama ' . $ada['nama'] . '.';
            }
        } else {
            $nomorInduk = $akun['nomor_induk'];
        }

        if ($errors) {
            return ['errors' => $errors];
        }

        User::perbaruiProfil($userId, $nama, $noHp, $nomorInduk);
        return ['user' => User::cari($userId)];
    }

    /** @return array{ok?: bool, errors?: array<string,string>} */
    public static function ubahPassword(int $userId, array $in): array
    {
        $akun = User::cari($userId);
        if (!$akun) {
            return ['errors' => ['password_lama' => 'Akun tidak ditemukan.']];
        }

        $mentah     = User::cariUntukLogin($akun['email']);
        $lama       = (string) ($in['password_lama'] ?? '');
        $baru       = (string) ($in['password_baru'] ?? '');
        $konfirmasi = (string) ($in['konfirmasi_password'] ?? '');
        $errors     = [];

        if ($lama === '') {
            $errors['password_lama'] = 'Password lama wajib diisi.';
        } elseif (!$mentah || !password_verify($lama, $mentah['password'])) {
            $errors['password_lama'] = 'Password lama tidak sesuai.';
        }

        if ($baru === '') {
            $errors['password_baru'] = 'Password baru wajib diisi.';
        } elseif (strlen($baru) < 8) {
            $errors['password_baru'] = 'Password baru minimal 8 karakter.';
        } elseif (strlen($baru) > 64) {
            $errors['password_baru'] = 'Password baru maksimal 64 karakter.';
        } elseif (!preg_match('/[A-Za-z]/', $baru) || !preg_match('/[0-9]/', $baru)) {
            $errors['password_baru'] = 'Password baru harus mengandung huruf dan angka.';
        } elseif ($lama !== '' && $baru === $lama) {
            $errors['password_baru'] = 'Password baru tidak boleh sama dengan password lama.';
        }

        if ($konfirmasi === '') {
            $errors['konfirmasi_password'] = 'Ketik ulang password baru.';
        } elseif ($konfirmasi !== $baru) {
            $errors['konfirmasi_password'] = 'Konfirmasi password tidak sama.';
        }

        if ($errors) {
            return ['errors' => $errors];
        }

        User::ubahPassword($userId, password_hash($baru, PASSWORD_DEFAULT));
        return ['ok' => true];
    }
}
