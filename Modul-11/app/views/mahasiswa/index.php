<div class="container">

    <?php Flasher::flash(); ?>

    <h2 style="margin-bottom: 5px;">Daftar Mahasiswa</h2>
    <hr style="margin-top: 0;">

    <p>
        <a href="<?= BASEURL; ?>/mahasiswa/tambah"
           style="background: #007bff; color: #fff; padding: 6px 12px;
                  border-radius: 4px; text-decoration: none;">
            + Tambah Data
        </a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0" width="100%" 
           style="border-collapse: collapse; font-size: 14px;">
        <thead style="background: #f1f1f1;">
            <tr>
                <th width="5%">No</th>
                <th>Nama</th>
                <th>NPM</th>
                <th>Jurusan</th>
                <th width="20%">Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $no = 1; foreach( $data['mhs'] as $mhs ): ?>
            <tr>
                <td align="center"><?= $no++; ?></td>
                <td><?= $mhs['nama']; ?></td>
                <td><?= $mhs['npm']; ?></td>
                <td><?= $mhs['jurusan']; ?></td>
                <td align="center">

                    <!-- Tombol Ubah -->
                    <a href="<?= BASEURL; ?>/mahasiswa/ubah/<?= $mhs['id']; ?>"
                       style="background: #ffc107; color: #000; padding: 5px 10px;
                              border-radius: 4px; text-decoration: none; margin-right: 5px;">
                        Ubah
                    </a>

                    <!-- Tombol Hapus -->
                    <a href="<?= BASEURL; ?>/mahasiswa/hapus/<?= $mhs['id']; ?>"
                       onclick="return confirm('Yakin ingin menghapus?');"
                       style="background: #dc3545; color: #fff; padding: 5px 10px;
                              border-radius: 4px; text-decoration: none;">
                        Hapus
                    </a>

                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
