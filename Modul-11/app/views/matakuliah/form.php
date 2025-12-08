<div class="container" 
     style="background: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #ddd;">

    <h2 style="color: #333;"><?= $data['judul']; ?></h2>
    <hr style="border: 1px solid #ccc;">

    <form action="<?= BASEURL; ?>/matakuliah/<?= $data['aksi']; ?>" method="post">

        <?php if (isset($data['mk']['id'])) : ?>
            <input type="hidden" name="id" value="<?= $data['mk']['id']; ?>">
        <?php endif; ?>

        <table cellpadding="5" cellspacing="0">

            <tr>
                <td width="140" style="color: #555;"><label>Kode MK</label></td>
                <td>
                    <input type="text" name="kode_mk"
                           value="<?= isset($data['mk']['kode_mk']) ? $data['mk']['kode_mk'] : ''; ?>"
                           required style="width: 250px; padding: 6px; border: 1px solid #999; border-radius: 4px;">
                </td>
            </tr>

            <tr>
                <td style="color: #555;"><label>Nama MK</label></td>
                <td>
                    <input type="text" name="nama_mk"
                           value="<?= isset($data['mk']['nama_mk']) ? $data['mk']['nama_mk'] : ''; ?>"
                           required style="width: 250px; padding: 6px; border: 1px solid #999; border-radius: 4px;">
                </td>
            </tr>

            <tr>
                <td style="color: #555;"><label>Semester</label></td>
                <td>
                    <?php $s = isset($data['mk']['semester']) ? $data['mk']['semester'] : ''; ?>
                    <select name="semester" required
                            style="width: 260px; padding: 6px; border: 1px solid #999; border-radius: 4px;">
                        <option value="">-- Pilih --</option>
                        <?php for ($i = 1; $i <= 8; $i++) : ?>
                            <option value="<?= $i; ?>" <?= $s == $i ? 'selected' : ''; ?>>
                                <?= $i; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td style="color: #555;"><label>SKS</label></td>
                <td>
                    <?php $sks = isset($data['mk']['sks']) ? $data['mk']['sks'] : ''; ?>
                    <select name="sks" required
                            style="width: 260px; padding: 6px; border: 1px solid #999; border-radius: 4px;">
                        <option value="">-- Pilih --</option>
                        <?php for ($i = 1; $i <= 6; $i++) : ?>
                            <option value="<?= $i; ?>" <?= $sks == $i ? 'selected' : ''; ?>>
                                <?= $i; ?> SKS
                            </option>
                        <?php endfor; ?>
                    </select>
                </td>
            </tr>

        </table>

        <br>

        <button type="submit"
                style="
                    background: #28a745;
                    color: white;
                    padding: 8px 18px;
                    border: none;
                    border-radius: 4px;
                    cursor: pointer;
                    font-weight: bold;
                ">
            Simpan
        </button>

        <a href="<?= BASEURL; ?>/matakuliah"
           style="
                background: #6c757d;
                color: white;
                padding: 8px 18px;
                border-radius: 4px;
                text-decoration: none;
                margin-left: 5px;
                font-weight: bold;
           ">
            Kembali
        </a>

    </form>

</div>