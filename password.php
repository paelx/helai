<div class="container">
    <form action="" method="post">
        <?= csrf_input() ?>
        <input type="password" name="password_lama" class="form-control my-4 py-2 rounded-4" placeholder="Password Lama" required />
        <input type="password" name="password_baru" class="form-control my-4 py-2 rounded-4" placeholder="Password Baru" required />
        <input type="password" name="password_baru_konfirmasi" class="form-control my-4 py-2 rounded-4" placeholder="Konfirmasi Password Baru" required />
        <div class="text-center my-3 d-grid">
            <input type="submit" value="Ganti Password" name="simpan" class="btn btn-primary rounded-4">
        </div>
    </form>
</div>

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
