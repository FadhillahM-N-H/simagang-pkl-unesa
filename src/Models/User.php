<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel users: akun mahasiswa, pembimbing magang, dosen, dan admin. */
final class User
{
    public const ROLE = ['mahasiswa', 'pembimbing', 'dosen', 'admin'];

    /** Semua akun untuk ditampilkan. Kolom password tidak pernah ikut. */
    public static function semua(): array
    {
        $baris = Database::query(
            'SELECT id, nama, email, role, nomor_induk, no_hp, is_active, created_at, updated_at
             FROM users ORDER BY id'
        )->fetchAll();
        return array_map([self::class, 'format'], $baris);
    }

    public static function cari(int $id): ?array
    {
        $r = Database::query(
            'SELECT id, nama, email, role, nomor_induk, no_hp, is_active, created_at, updated_at
             FROM users WHERE id = ?',
            [$id]
        )->fetch();
        return $r ? self::format($r) : null;
    }

    /** Dipakai login: mengembalikan baris mentah termasuk hash password. */
    public static function cariUntukLogin(string $email): ?array
    {
        $r = Database::query('SELECT * FROM users WHERE email = ?', [$email])->fetch();
        return $r ?: null;
    }

    public static function cariByEmail(string $email): ?array
    {
        $r = Database::query('SELECT id, nama FROM users WHERE LOWER(email) = LOWER(?)', [$email])->fetch();
        return $r ?: null;
    }

    public static function cariByNomorInduk(string $nomor): ?array
    {
        $r = Database::query('SELECT id, nama FROM users WHERE nomor_induk = ?', [$nomor])->fetch();
        return $r ?: null;
    }

    public static function buat(array $d): int
    {
        $sekarang = date('Y-m-d H:i:s');
        Database::query(
            'INSERT INTO users (nama, email, password, role, nomor_induk, no_hp, is_active, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $d['nama'], $d['email'], $d['password'], $d['role'],
                $d['nomor_induk'], $d['no_hp'], $d['is_active'] ? 1 : 0, $sekarang, $sekarang,
            ]
        );
        return (int) Database::pdo()->lastInsertId();
    }

    public static function ubahStatus(int $id, bool $aktif): void
    {
        Database::query(
            'UPDATE users SET is_active = ?, updated_at = ? WHERE id = ?',
            [$aktif ? 1 : 0, date('Y-m-d H:i:s'), $id]
        );
    }

    public static function ubahPassword(int $id, string $hash): void
    {
        Database::query(
            'UPDATE users SET password = ?, updated_at = ? WHERE id = ?',
            [$hash, date('Y-m-d H:i:s'), $id]
        );
    }

    public static function perbaruiProfil(int $id, string $nama, string $noHp, string $nomorInduk): void
    {
        Database::query(
            'UPDATE users SET nama = ?, no_hp = ?, nomor_induk = ?, updated_at = ? WHERE id = ?',
            [$nama, $noHp, $nomorInduk, date('Y-m-d H:i:s'), $id]
        );
    }

    /** Samakan tipe data dengan yang dipakai JavaScript (angka, boolean, tanggal "T"). */
    private static function format(array $r): array
    {
        return [
            'id'          => (int) $r['id'],
            'nama'        => $r['nama'],
            'email'       => $r['email'],
            'role'        => $r['role'],
            'nomor_induk' => (string) ($r['nomor_induk'] ?? ''),
            'no_hp'       => (string) ($r['no_hp'] ?? ''),
            'is_active'   => (bool) $r['is_active'],
            'created_at'  => str_replace(' ', 'T', (string) $r['created_at']),
            'updated_at'  => str_replace(' ', 'T', (string) $r['updated_at']),
        ];
    }
}
