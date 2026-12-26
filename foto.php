<?php
include_once "upload_foto.php";

$username = $_SESSION['username'];

//ambil foto profil user yang sedang login
$stmt = $conn->prepare("SELECT foto FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$data_user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$foto_lama = ($data_user && $data_user['foto'] != '') ? $data_user['foto'] : '';
$foto_tampil = ($foto_lama != '' && file_exists('img/' . $foto_lama)) ? $foto_lama : 'profile.jpg';
?>
<form action="" method="post" enctype="multipart/form-data" class="isian">
    <?= csrf_input() ?>
    <img src="img/<?= e($foto_tampil) ?>" class="mb-3" style="object-fit: cover;" alt="Foto profil saat ini" width="220" height="220" />
    <div class="mb-4">
        <label for="foto" class="form-label">Foto baru (maks. 500KB, JPG/PNG/GIF)</label>
        <input type="file" id="foto" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.gif" required>
    </div>
    <input type="submit" value="Ganti Foto" name="simpan" class="btn btn-primary">
</form>

<?php
//jika tombol Ganti Foto diklik
if (isset($_POST['simpan'])) {
    $cek_upload = upload_foto($_FILES["foto"]);

    if ($cek_upload['status']) {
        $foto_baru = $cek_upload['message'];

        //update nama foto di tabel user
        $stmt = $conn->prepare("UPDATE user SET foto = ? WHERE username = ?");
        $stmt->bind_param("ss", $foto_baru, $username);
        $simpan = $stmt->execute();
        $stmt->close();

        if ($simpan) {
            //hapus foto lama (selain foto default)
            if ($foto_lama != 'profile.jpg') {
                hapus_gambar($foto_lama);
            }
            echo "<script>
                alert('Ganti foto profil sukses');
                document.location='admin.php?page=foto';
            </script>";
        } else {
            echo "<script>
                alert('Ganti foto profil gagal');
                document.location='admin.php?page=foto';
            </script>";
        }
    } else {
        echo "<script>
            alert('" . $cek_upload['message'] . "');
            document.location='admin.php?page=foto';
        </script>";
    }
}
?>
