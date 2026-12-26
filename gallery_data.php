<?php
session_start();
include "koneksi.php";

//hanya admin yang sudah login yang boleh melihat data
if (!isset($_SESSION['username'])) {
    die("Silakan login terlebih dahulu.");
}
?>
<table class="table table-hover align-middle tabel-helai">
    <thead>
        <tr>
            <th>No</th>
            <th class="w-25">Tanggal</th>
            <th class="w-50">Gambar</th>
            <th class="w-25">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $hlm = (isset($_POST['hlm'])) ? max(1, (int) $_POST['hlm']) : 1;
        $limit = 6;
        $limit_start = ($hlm - 1) * $limit;
        $no = $limit_start + 1;

        $sql = "SELECT * FROM gallery ORDER BY tanggal DESC LIMIT $limit_start, $limit";
        $hasil = $conn->query($sql);

        if ($hasil->num_rows == 0) {
            echo '<tr><td colspan="4" class="text-center py-4">Belum ada gambar. Klik Tambah Gallery untuk mengisi.</td></tr>';
        }
        while ($row = $hasil->fetch_assoc()) {
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    pada : <?= $row["tanggal"] ?>
                    <br>oleh : <?= e($row["username"]) ?>
                </td>
                <td>
                    <?php
                    if ($row["gambar"] != '') {
                        if (file_exists('img/' . $row["gambar"] . '')) {
                    ?>
                            <img src="img/<?= e($row["gambar"]) ?>" width="100" loading="lazy" alt="">
                    <?php
                        }
                    }
                    ?>
                </td>
                <td>
                    <button type="button" class="btn btn-garis" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>">Edit</button>
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>">Hapus</button>

                    <!-- Awal Modal Edit -->
                    <div class="modal fade" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" tabindex="-1" aria-labelledby="judulEdit<?= $row["id"] ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content text-start">
                                <div class="modal-header">
                                    <h2 class="modal-title fs-5" id="judulEdit<?= $row["id"] ?>">Edit Gallery</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <form method="post" action="" enctype="multipart/form-data">
                                    <?= csrf_input() ?>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                        <div class="mb-3">
                                            <label for="gambar<?= $row["id"] ?>" class="form-label">Ganti Gambar (maks. 500KB, JPG/PNG/GIF)</label>
                                            <input type="file" class="form-control" id="gambar<?= $row["id"] ?>" name="gambar" accept=".jpg,.jpeg,.png,.gif">
                                        </div>
                                        <div class="mb-3">
                                            <p class="mb-1">Gambar Lama</p>
                                            <?php
                                            if ($row["gambar"] != '') {
                                                if (file_exists('img/' . $row["gambar"] . '')) {
                                            ?>
                                                    <img src="img/<?= e($row["gambar"]) ?>" width="100" loading="lazy" alt="">
                                            <?php
                                                }
                                            } else {
                                                echo "Tidak Ada";
                                            }
                                            ?>
                                            
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
                                        <input type="submit" value="Simpan" name="simpan" class="btn btn-primary">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Akhir Modal Edit -->

                    <!-- Awal Modal Hapus -->
                    <div class="modal fade" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" tabindex="-1" aria-labelledby="judulHapus<?= $row["id"] ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content text-start">
                                <div class="modal-header">
                                    <h2 class="modal-title fs-5" id="judulHapus<?= $row["id"] ?>">Konfirmasi Hapus Gallery</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <form method="post" action="" enctype="multipart/form-data">
                                    <?= csrf_input() ?>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <p>Yakin akan menghapus gambar ini?</p>
                                            <img src="img/<?= e($row["gambar"]) ?>" width="120" loading="lazy" alt="Gambar yang akan dihapus">
                                            <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                            
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
                                        <input type="submit" value="Hapus" name="hapus" class="btn btn-danger">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Akhir Modal Hapus -->
                </td>
            </tr>


        <?php
        }
        ?>
    </tbody>
</table>
<?php
$sql1 = "SELECT * FROM gallery";
$hasil1 = $conn->query($sql1);
$total_records = $hasil1->num_rows;
?>
<p>Total gallery : <?php echo $total_records; ?></p>
<?= pagination($hlm, max(1, (int) ceil($total_records / $limit))) ?>
