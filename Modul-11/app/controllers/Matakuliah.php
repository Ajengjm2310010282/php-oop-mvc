<?php 
class Matakuliah extends Controller {

    // Halaman daftar matakuliah
    public function index() {
        $data['judul'] = 'Daftar Matakuliah';
        $data['mk'] = $this->model('Matakuliah_model')->getAllMatakuliah();
        $this->view('templates/header', $data);
        $this->view('matakuliah/index', $data);
        $this->view('templates/footer');
    }

    // Tampilkan Form Tambah
    public function tambah() {
        $data['judul'] = 'Tambah Matakuliah';
        $data['aksi'] = 'prosesTambah'; 
        $this->view('templates/header', $data);
        $this->view('matakuliah/form', $data);
        $this->view('templates/footer');
    }

    // Tampilkan Form Edit
    public function ubah($id) {
        $data['judul'] = 'Ubah Matakuliah';
        $data['aksi'] = 'prosesUbah';
        $data['mk'] = $this->model('Matakuliah_model')->getMatakuliahById($id);
        $this->view('templates/header', $data);
        $this->view('matakuliah/form', $data);
        $this->view('templates/footer');
    }

    // Proses Tambah Data
    public function prosesTambah() {
        if( $this->model('Matakuliah_model')->tambahDataMatakuliah($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/matakuliah');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/matakuliah');
            exit;
        }
    }

    // Proses Ubah Data
    public function prosesUbah() {
        if( $this->model('Matakuliah_model')->ubahDataMatakuliah($_POST) > 0 ) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/matakuliah');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/matakuliah');
            exit;
        }
    }

    // Proses Hapus
    public function hapus($id) {
        if( $this->model('Matakuliah_model')->hapusDataMatakuliah($id) > 0 ) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/matakuliah');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/matakuliah');
            exit;
        }
    }
}
