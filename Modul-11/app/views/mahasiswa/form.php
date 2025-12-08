<div class="container">

    <h2 style="margin-bottom: 5px;"><?= $data['judul']; ?></h2>
    <hr style="margin-top: 0;">

    <form action="<?= BASEURL; ?>/mahasiswa/<?= $data['aksi']; ?>" method="post">

        <?php if (isset($data['mhs']['id'])) : ?>
            <input type="hidden" name="id" value="<?= $data['mhs']['id']; ?>">
        <?php endif; ?>

        <table cellpadding="6" cellspacing="0" style="margin-top: 10px;">
            
            <tr>
                <td width="130"><label><strong>Nama</strong></label></td>
                <td>
                    <input type="text" name="nama"
                        value="<?= isset($data['mhs']['nama']) ? $data['mhs']['nama'] : ''; ?>"
                        required
                        style="width: 280px; padding: 6px; border: 1px solid #ccc; border-radius: 4px;">
                </td>
            </tr>

            <tr>
                <td><label><strong>NPM</strong></label></td>
                <td>
                    <input type="text" name="npm"
                        value="<?= isset($data['mhs']['npm']) ? $data['mhs']['npm'] : ''; ?>"
                        required
                        style="width: 280px; padding: 6px; border: 1px solid #ccc; border-radius: 4px;">
                </td>
            </tr>

            <tr>
                <td><label><strong>Email</strong></label></td>
                <td>
                    <input type="email" name="email"
                        value="<?= isset($data['mhs']['email']) ? $data['mhs']['email'] : ''; ?>"
                        style="width: 280px; padding: 6px; border: 1px solid #ccc; border-radius: 4px;">
                </td>
            </tr>

            <tr>
                <td><label><strong>Jurusan</strong></label></td>
                <td>
                    <?php $j = isset($data['mhs']['jurusan']) ? $data['mhs']['jurusan'] : ''; ?>
                    <select name="jurusan"
                        style="width: 296px; padding: 6px; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="Teknik Informatika" <?= $j == 'Teknik Informatika' ? 'selected' : ''; ?>>
                            Teknik Informatika
                        </option>
                        <option value="Sistem Informasi" <?= $j == 'Sistem Informasi' ? 'selected' : ''; ?>>
                            Sistem Informasi
                        </option>
                        <option value="Teknik Industri" <?= $j == 'Teknik Industri' ? 'selected' : ''; ?>>
                            Teknik Industri
                        </option>
                    </select>
                </td>
            </tr>

        </table>

        <br>

        <button type="submit"
            style="background: #28a745; color: white; padding: 8px 18px; border: none; 
                   border-radius: 4px; cursor: pointer; font-weight: bold;">
            Simpan
        </button>

        <a href="<?= BASEURL; ?>/mahasiswa"
            style="background: #6c757d; color: white; padding: 8px 18px; border-radius: 4px;
                   text-decoration: none; margin-left: 5px; font-weight: bold;">
            Kembali
        </a>

    </form>

</div>
