<?php
class Mahasiswa
{
    private $nama;
    private $nim;

    // Constructor
    public function __construct($nama, $nim)
    {
        $this->nama = $nama;
        $this->nim = $nim;
    }

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setNim($nim)
    {
        $this->nim = $nim;
    }

    public function getNim()
    {
        return $this->nim;
    }

    public function sayHello()
    {
        echo "Halo, saya adalah Mahasiswa " . $this->nama . ".<br>";
        echo "NIM saya adalah " . $this->nim . ". Selamat datang di dunia OOP!";
    }
    public function __destruct()
    /**
     * Destruktor: Otomatis dipanggil saat objek dihapus dari memori atau skrip selesai.
     */
    {
        echo "--> Objek **{$this->nama}** telah dihancurkan (Destruktor berjalan).<br>";
    }
}
