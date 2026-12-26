<?php
session_start();
include "koneksi.php";

//hanya admin yang sudah login yang boleh melihat data
if (!isset($_SESSION['username'])) {
    die("Silakan login terlebih dahulu.");
}

$hlm = (isset($_POST['hlm'])) ? max(1, (int) $_POST['hlm']) : 1;
$limit = 3;
$limit_start = ($hlm - 1) * $limit;
$no = $limit_start + 1;

//kata kunci pencarian dari AJAX (kalau kosong = tampilkan semua)
$keyword = (isset($_POST['keyword'])) ? trim($_POST['keyword']) : '';
$cari = "%" . $keyword . "%";

$stmt = $conn->prepare("SELECT * FROM product
                        WHERE nama LIKE ? OR type LIKE ? OR ukuran LIKE ?
                        ORDER BY tanggal DESC
                        LIMIT $limit_start, $limit");
$stmt->bind_param("sss", $cari, $cari, $cari);
$stmt->execute();
$hasil = $stmt->get_result();
?>
<table class="table table-hover align-middle tabel-helai">
    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th class="w-25">Nama Product</th>
            <th>Harga</th>
            <th class="w-25">Type</th>
            <th>Ukuran</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($hasil->num_rows == 0) {
            $pesan = ($keyword != '') ? 'Product "' . e($keyword) . '" tidak ditemukan. Coba kata lain.' : 'Belum ada product. Klik Tambah Product untuk mengisi.';
            echo '<tr><td colspan="7" class="text-center py-4">' . $pesan . '</td></tr>';
        }
        while ($row = $hasil->fetch_assoc()) {
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php
                    if ($row["gambar"] != '') {
                        if (file_exists('img/' . $row["gambar"])) {
                    ?>
                            <img src="img/<?= e($row["gambar"]) ?>" width="100" loading="lazy" alt="">
                    <?php
                        }
                    }
                    ?>
                </td>
                <td>
                    <strong><?= e($row["nama"]) ?></strong>
                    <br><small class="text-body-secondary">pada : <?= $row["tanggal"] ?></small>
                    <br><small class="text-body-secondary">oleh : <?= e($row["username"]) ?></small>
                </td>
                <td class="text-nowrap"><?= rupiah($row["harga"]) ?></td>
                <td><?= e($row["type"]) ?></td>
                <td><?= e($row["ukuran"]) ?></td>
                <td class="text-nowrap">
                    <button type="button" class="btn btn-garis" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>">Edit</button>
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>">Hapus</button>

                    <!-- Awal Modal Edit -->
                    <div class="modal fade" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" tabindex="-1" aria-labelledby="judulEdit<?= $row["id"] ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content text-start">
                                <div class="modal-header">
                                    <h2 class="modal-title fs-5" id="judulEdit<?= $row["id"] ?>">Edit Product</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <form method="post" action="" enctype="multipart/form-data">
                                    <?= csrf_input() ?>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                        <div class="mb-3">
                                            <label for="nama<?= $row["id"] ?>" class="form-label">Nama Product</label>
                                            <input type="text" class="form-control" id="nama<?= $row["id"] ?>" name="nama" maxlength="100" value="<?= e($row["nama"]) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="harga<?= $row["id"] ?>" class="form-label">Harga (Rp)</label>
                                            <input type="number" class="form-control" id="harga<?= $row["id"] ?>" name="harga" min="0" step="500" value="<?= (int) $row["harga"] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="type<?= $row["id"] ?>" class="form-label">Type</label>
                                            <input type="text" class="form-control" id="type<?= $row["id"] ?>" name="type" maxlength="100" value="<?= e($row["type"]) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="ukuran<?= $row["id"] ?>" class="form-label">Ukuran</label>
                                            <input type="text" class="form-control" id="ukuran<?= $row["id"] ?>" name="ukuran" maxlength="100" value="<?= e($row["ukuran"]) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="gambar<?= $row["id"] ?>" class="form-label">Ganti Gambar (maks. 500KB, JPG/PNG/GIF)</label>
                                            <input type="file" class="form-control" id="gambar<?= $row["id"] ?>" name="gambar" accept=".jpg,.jpeg,.png,.gif">
                                        </div>
                                        <div class="mb-3">
                                            <p class="mb-1">Gambar Lama</p>
                                            <?php
                                            if ($row["gambar"] != '' && file_exists('img/' . $row["gambar"])) {
                                            ?>
                                                <img src="img/<?= e($row["gambar"]) ?>" width="100" loading="lazy" alt="">
                                            <?php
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
                                    <h2 class="modal-title fs-5" id="judulHapus<?= $row["id"] ?>">Konfirmasi Hapus Product</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <form method="post" action="">
                                    <?= csrf_input() ?>
                                    <div class="modal-body">
                                        <p class="text-wrap">Yakin akan menghapus product "<strong><?= e($row["nama"]) ?></strong>"?</p>
                                        <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                        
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
$stmt1 = $conn->prepare("SELECT * FROM product WHERE nama LIKE ? OR type LIKE ? OR ukuran LIKE ?");
$stmt1->bind_param("sss", $cari, $cari, $cari);
$stmt1->execute();
$total_records = $stmt1->get_result()->num_rows;
?>
<p>Total product : <?php echo $total_records; ?>
    <?php if ($keyword != '') { ?>
        <span class="text-body-secondary">(hasil pencarian "<?= e($keyword) ?>")</span>
    <?php } ?>
</p>
<?= pagination($hlm, max(1, (int) ceil($total_records / $limit))) ?>
