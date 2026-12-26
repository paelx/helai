<div>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Gallery
    </button>
    <div class="row">
        <div class="table-responsive" id="gallery_data">
            <p class="py-4">Memuat data gallery...</p>
        </div>

        <!-- Awal Modal Tambah-->
        <div class="modal fade" id="modalTambah" data-bs-backdrop="static" tabindex="-1" aria-labelledby="judulTambah" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="judulTambah">Tambah Gallery</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <?= csrf_input() ?>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="gambar" class="form-label">Gambar (maks. 500KB, JPG/PNG/GIF)</label>
                                <input type="file" class="form-control" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.gif" required>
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
        <!-- Akhir Modal Tambah-->
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        load_data();

        function load_data(hlm) {
            $.ajax({
                url: "gallery_data.php",
                method: "POST",
                data: {
                    hlm: hlm
                },
                success: function(data) {
                    $('#gallery_data').html(data);
                },
                error: function() {
                    $('#gallery_data').html('<div class="alert alert-danger">Data gallery gagal dimuat. Muat ulang halaman ini, lalu cek apakah MySQL masih menyala.</div>');
                }
            })
        }
        $(document).on('click', '.halaman', function(e) {
            e.preventDefault();
            var hlm = $(this).data("hlm");
            load_data(hlm);
        });
    });
</script>

<?php
include "upload_foto.php";

//jika tombol simpan diklik
if (isset($_POST['simpan'])) {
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
                document.location='admin.php?page=gallery';
            </script>";
            die;
        }
    }

    if (isset($_POST['id'])) {
        //update data
        $id = (int) $_POST['id'];
        $gambar_lama = ambil_gambar($conn, "gallery", $id);

        if ($nama_gambar == '') {
            //jika tidak ganti gambar
            $gambar = $gambar_lama;
        }

        $stmt = $conn->prepare("UPDATE gallery 
                                SET  
                                gambar = ?,
                                tanggal = ?,
                                username = ?
                                WHERE id = ?");

        $stmt->bind_param("sssi", $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute() && $stmt->affected_rows > 0;
    } else {
        //insert data
        $stmt = $conn->prepare("INSERT INTO gallery (gambar,tanggal,username)
                                VALUES (?,?,?)");

        $stmt->bind_param("sss", $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
    }

    if ($simpan) {
        //data sudah tersimpan, baru hapus gambar lama yang diganti
        if (isset($gambar_lama) && $gambar_lama != $gambar) {
            hapus_gambar($gambar_lama);
        }
        echo "<script>
            alert('Simpan data sukses');
            document.location='admin.php?page=gallery';
        </script>";
    } else {
        //data gagal disimpan, gambar yang terlanjur diupload dihapus lagi
        if ($nama_gambar != '') {
            hapus_gambar($gambar);
        }
        echo "<script>
            alert('Simpan data gagal');
            document.location='admin.php?page=gallery';
        </script>";
    }

    $stmt->close();
    $conn->close();
}

//jika tombol hapus diklik
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];
    $gambar = ambil_gambar($conn, "gallery", $id);

    //hapus data 
    $stmt = $conn->prepare("DELETE FROM gallery WHERE id =?");

    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();

    if ($hapus) {
        hapus_gambar($gambar);
        echo "<script>
            alert('Hapus data sukses');
            document.location='admin.php?page=gallery';
        </script>";
    } else {
        echo "<script>
            alert('Hapus data gagal');
            document.location='admin.php?page=gallery';
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>