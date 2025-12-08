<?php 

class Matakuliah_model {
    private $table = 'matakuliah';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Ambil semua matakuliah
    public function getAllMatakuliah() {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    // Ambil matakuliah berdasarkan ID
    public function getMatakuliahById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    // Tambah data matakuliah
    public function tambahDataMatakuliah($data) {
        $query = "INSERT INTO matakuliah 
                    (status_id, kode_mk, nama_mk, semester, sks)
                  VALUES 
                    (:status_id, :kode_mk, :nama_mk, :semester, :sks)";
        
        $this->db->query($query);
        $this->db->bind('status_id', $data['status_id']);
        $this->db->bind('kode_mk', $data['kode_mk']);
        $this->db->bind('nama_mk', $data['nama_mk']);
        $this->db->bind('semester', $data['semester']);
        $this->db->bind('sks', $data['sks']);

        $this->db->execute();
        
        return $this->db->rowCount();
    }

    // Update data matakuliah
    public function ubahDataMatakuliah($data) {
        $query = "UPDATE matakuliah SET
                    status_id = :status_id,
                    kode_mk = :kode_mk,
                    nama_mk = :nama_mk,
                    semester = :semester,
                    sks = :sks
                  WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('status_id', $data['status_id']);
        $this->db->bind('kode_mk', $data['kode_mk']);
        $this->db->bind('nama_mk', $data['nama_mk']);
        $this->db->bind('semester', $data['semester']);
        $this->db->bind('sks', $data['sks']);
        $this->db->bind('id', $data['id']);

        $this->db->execute();

        return $this->db->rowCount();
    }

    // Hapus data matakuliah
    public function hapusDataMatakuliah($id) {
        $query = "DELETE FROM matakuliah WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('id', $id);
        
        $this->db->execute();

        return $this->db->rowCount();
    }
}