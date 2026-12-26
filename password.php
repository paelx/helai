<form action="" method="post" class="isian">
    <?= csrf_input() ?>
    <div class="mb-3">
        <label for="password_lama" class="form-label">Password lama</label>
        <input type="password" id="password_lama" name="password_lama" class="form-control" autocomplete="current-password" required>
    </div>
    <div class="mb-3">
        <label for="password_baru" class="form-label">Password baru</label>
        <input type="password" id="password_baru" name="password_baru" class="form-control" autocomplete="new-password" required>
    </div>
    <div class="mb-3">
        <label for="password_baru_konfirmasi" class="form-label">Ulangi password baru</label>
        <input type="password" id="password_baru_konfirmasi" name="password_baru_konfirmasi" class="form-control" autocomplete="new-password" required>
    </div>
    <input type="submit" value="Ganti Password" name="simpan" class="btn btn-primary mt-2">
</form>

<?php
//jika tombol Reset Password diklik
if (isset($_POST['simpan'])) {
    $username = $_SESSION['username'];
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $password_baru_konfirmasi = $_POST['password_baru_konfirmasi'];

    //cek password lama
    $stmt = $conn->prepare("SELECT password FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $cek = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$cek || !password_verify($password_lama, $cek['password'])) {
        echo "<script>
            alert('Password lama salah!');
            document.location='admin.php?page=password';
        </script>";
    } else if ($password_baru !== $password_baru_konfirmasi) {
        echo "<script>
            alert('Konfirmasi password baru tidak sama!');
            document.location='admin.php?page=password';
        </script>";
    } else {
        //simpan password baru dalam bentuk hash
        $hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE user SET password = ? WHERE username = ?");
        $stmt->bind_param("ss", $hash, $username);
        $simpan = $stmt->execute();
        $stmt->close();

        if ($simpan) {
            echo "<script>
                alert('Ganti password sukses');
                document.location='admin.php?page=password';
            </script>";
        } else {
            echo "<script>
                alert('Ganti password gagal');
                document.location='admin.php?page=password';
            </script>";
        }
    }
}
?>
