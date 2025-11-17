<?php
// Memastikan kelas induk User dimuat terlebih dahulu
require_once 'User.php';
require_once 'LoginInterface.php';

/**
 * Kelas Anak (Child Class) Admin
 * Mewarisi semua properti dan metode dari kelas User.
 */
class Admin extends User implements LoginInterface
{
    private $akses_level = 'full';

    /**
     * Konstruktor Admin.
     */
    public function __construct($nama)
    {
        parent::__construct($nama);
        $this->role = 'admin';
    }

    // ===========================================
    // IMPLEMENTASI DARI LoginInterface
    // ===========================================

    public function login()
    {
        return "Admin **{$this->nama}** berhasil login ke sistem dengan hak akses penuh.";
    }

    public function logout()
    {
        return "Admin **{$this->nama}** berhasil logout dari sistem.";
    }

    // ===========================================
    // METHOD OVERRIDING & KHUSUS ADMIN
    // ===========================================

    public function salam()
    {
        // Menggunakan parent::salam() untuk mendapatkan sapaan default dari Induk
        $pesan_induk = parent::salam();
        return $pesan_induk . " Sebagai admin, saya memiliki **akses {$this->akses_level}**.";
    }
    public function kelolaSistem()
    {
        return "Admin {$this->nama} sedang mengelola data sistem.";
    }
}
