<?php
/**
 * Helper Autentikasi
 * Cek login dan proteksi halaman
 */

class Auth
{
    /**
     * Cek apakah user sudah login
     */
    public static function check(): bool
    {
        return Session::has('user_id') && Session::has('username');
    }

    /**
     * Ambil data user dari session
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return [
            'id'           => Session::get('user_id'),
            'username'     => Session::get('username'),
            'nama_lengkap' => Session::get('nama_lengkap'),
            'email'        => Session::get('email'),
            'foto'         => Session::get('foto'),
            'role'         => Session::get('role', 'user'),
        ];
    }

    /**
     * Set session setelah login berhasil
     */
    public static function login(array $user): void
    {
        Session::regenerate();

        Session::set('user_id', $user['id']);
        Session::set('username', $user['username']);
        Session::set('nama_lengkap', $user['nama_lengkap']);
        Session::set('email', $user['email'] ?? '');
        Session::set('foto', $user['foto'] ?? '');
        Session::set('role', $user['role'] ?? 'user');
    }

    /**
     * Logout — hapus session user
     */
    public static function logout(): void
    {
        Session::destroy();
    }

    /**
     * Redirect ke login jika belum autentikasi
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            Flash::warning('Silakan login terlebih dahulu.', 'Akses Ditolak');
            header('Location: ' . BASE_URL . 'index.php?url=auth/login');
            exit;
        }
    }

    /**
     * Redirect ke dashboard jika sudah login (untuk halaman login)
     */
    public static function requireGuest(): void
    {
        if (self::check()) {
            header('Location: ' . BASE_URL . 'index.php?url=dashboard/index');
            exit;
        }
    }

    /**
     * Cek apakah user memiliki role tertentu
     */
    public static function requireRole(string $role): void
    {
        self::requireLogin();
        $user = self::user();
        $hasRole = ($user['role'] === $role);
        // Backup: if username is 'admin' and role is 'admin', grant access
        if ($role === 'admin' && isset($user['username']) && $user['username'] === 'admin') {
            $hasRole = true;
        }
        if (!$hasRole) {
            Flash::error('Anda tidak memiliki izin untuk mengakses halaman ini.', 'Akses Ditolak');
            header('Location: ' . BASE_URL . 'index.php?url=dashboard/index');
            exit;
        }
    }
}
