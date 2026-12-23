<div>
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Tambah Product
        </button>

        <!-- Fitur pencarian (jQuery AJAX) -->
        <div class="input-group" style="max-width: 360px;">
            <input type="text" id="search" class="form-control" placeholder="Cari nama atau ukuran...">
            <button type="button" id="tombolCari" class="btn btn-secondary"><i class="bi bi-search"></i> Cari</button>
        </div>
    </div>
    <div class="row">
        <div class="table-responsive" id="product_data">

        </div>

        <!-- Awal Modal Tambah-->
        <div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Product</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <?= csrf_input() ?>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Nama Product</label>
                                <input type="text" class="form-control" name="nama" placeholder="Contoh: Kemeja Linen" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" class="form-control" name="harga" min="0" step="500" placeholder="Contoh: 189000" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ukuran</label>
                                <input type="text" class="form-control" name="ukuran" value="" placeholder="Contoh: S, M, L, XL" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="deskripsi" placeholder="Tuliskan bahan dan keterangan produk" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gambar</label>
                                <input type="file" class="form-control" name="gambar" accept=".jpg,.jpeg,.png,.gif">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <input type="submit" value="Simpan" name="simpan" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Akhir Modal Tambah-->
    </div>
</div>

<script>
    $(document).ready(function() {
        load_data();

        //ambil data product lewat AJAX (method POST)
        //hlm = halaman, keyword = kata kunci pencarian
        function load_data(hlm, keyword) {
            $.ajax({
                url: "product_data.php",
                type: "POST",
                data: {
                    hlm: hlm,
                    keyword: keyword
                },
                success: function(data) {
                    $('#product_data').html(data);
                }
            })
        }

        //pencarian: saat tombol Cari diklik
        $("#tombolCari").on("click", function() {
            let keyword = $("#search").val();
            load_data(1, keyword);
        });

        //pencarian: langsung jalan saat mengetik (seperti autocomplete)
        $("#search").on("keyup", function() {
            let keyword = $(this).val();
            load_data(1, keyword);
        });

        //pagination: pindah halaman, kata kunci pencarian tetap dibawa
        $(document).on('click', '.halaman', function(e) {
            e.preventDefault();
            var hlm = $(this).attr("id");
            load_data(hlm, $("#search").val());
        });
    });
</script>

<?php
include "upload_foto.php";

//jika tombol simpan diklik
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = (int) $_POST['harga'];
    $ukuran = $_POST['ukuran'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];

    //upload gambar
    if ($nama_gambar != '') {
        $cek_upload = upload_foto($_FILES["gambar"]);

        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
        } else {
            echo "<script>
                alert('" . $cek_upload['message'] . "');
                document.location='admin.php?page=product';
            </script>";
            die;
        }
    }

    if (isset($_POST['id'])) {
        //update data
        $id = (int) $_POST['id'];
        $gambar_lama = ambil_gambar($conn, "product", $id);

        if ($nama_gambar == '') {
            //jika tidak ganti gambar
            $gambar = $gambar_lama;
        }

        $stmt = $conn->prepare("UPDATE product
                                SET
                                nama = ?,
                                harga = ?,
                                ukuran = ?,
                                deskripsi = ?,
                                gambar = ?,
                                tanggal = ?,
                                username = ?
                                WHERE id = ?");

        $stmt->bind_param("sisssssi", $nama, $harga, $ukuran, $deskripsi, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute() && $stmt->affected_rows > 0;
    } else {
        //insert data
        $stmt = $conn->prepare("INSERT INTO product (nama, harga, ukuran, deskripsi, gambar, tanggal, username)
                                VALUES (?,?,?,?,?,?,?)");

        $stmt->bind_param("sisssss", $nama, $harga, $ukuran, $deskripsi, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
    }

    if ($simpan) {
        //data sudah tersimpan, baru hapus gambar lama yang diganti
        if (isset($gambar_lama) && $gambar_lama != $gambar) {
            hapus_gambar($gambar_lama);
        }
        echo "<script>
            alert('Simpan data sukses');
            document.location='admin.php?page=product';
        </script>";
    } else {
        //data gagal disimpan, gambar yang terlanjur diupload dihapus lagi
        if ($nama_gambar != '') {
            hapus_gambar($gambar);
        }
        echo "<script>
            alert('Simpan data gagal');
            document.location='admin.php?page=product';
        </script>";
    }
    $stmt->close();
    $conn->close();
}

//jika tombol hapus diklik
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];
    $gambar = ambil_gambar($conn, "product", $id);

    //hapus data
    $stmt = $conn->prepare("DELETE FROM product WHERE id = ?");

    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();

    if ($hapus) {
        hapus_gambar($gambar);
        echo "<script>
            alert('Hapus data sukses');
            document.location='admin.php?page=product';
        </script>";
    } else {
        echo "<script>
            alert('Hapus data gagal');
            document.location='admin.php?page=product';
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
