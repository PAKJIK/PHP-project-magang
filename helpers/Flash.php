<?php
/**
 * Helper Flash Message
 * Pesan notifikasi untuk SweetAlert2
 */

class Flash
{
    /**
     * Set flash message
     *
     * @param string $type success|error|warning|info
     * @param string $message Pesan yang ditampilkan
     * @param string $title Judul alert (opsional)
     */
    public static function set(string $type, string $message, string $title = ''): void
    {
        Session::set('flash', [
            'type'    => $type,
            'message' => $message,
            'title'   => $title,
        ]);
    }

    /**
     * Ambil dan hapus flash message
     */
    public static function get(): ?array
    {
        $flash = Session::get('flash');

        if ($flash) {
            Session::remove('flash');
        }

        return $flash;
    }

    /** Shortcut: pesan sukses */
    public static function success(string $message, string $title = 'Berhasil'): void
    {
        self::set('success', $message, $title);
    }

    /** Shortcut: pesan error */
    public static function error(string $message, string $title = 'Gagal'): void
    {
        self::set('error', $message, $title);
    }

    /** Shortcut: pesan peringatan */
    public static function warning(string $message, string $title = 'Peringatan'): void
    {
        self::set('warning', $message, $title);
    }
}
