<?php
//jam tersimpan sesuai WIB
date_default_timezone_set('Asia/Jakarta');

//di Docker nilainya dari docker-compose.yml, di XAMPP memakai nilai default
$servername = getenv("DB_HOST") ?: "127.0.0.1";
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASSWORD") ?: "";
$db = getenv("DB_NAME") ?: "toko_baju";

//create connection
//(di PHP 8 mysqli langsung "melempar" error -> muncul HTTP 500,
// jadi ditangkap pakai try-catch supaya pesannya kelihatan)
try {
    $conn = new mysqli($servername, $username, $password, $db);
} catch (mysqli_sql_exception $e) {
    die("Koneksi database gagal: " . $e->getMessage() .
        "<br>Cek: MySQL di XAMPP sudah Start? Database 'toko_baju' sudah di-import?");
}

//check connection
if ($conn->connect_error) {
    die("Connection failed :" . $conn->connect_error);
}

//fungsi bantu: amankan teks sebelum ditampilkan ke HTML
if (!function_exists('e')) {
    function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}

//fungsi bantu: token CSRF, memastikan form dikirim dari halaman kita sendiri
if (!function_exists('csrf_input')) {
    function csrf_input()
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
    }

    function csrf_valid()
    {
        return !empty($_SESSION['csrf']) && isset($_POST['csrf']) && is_string($_POST['csrf'])
            && hash_equals($_SESSION['csrf'], $_POST['csrf']);
    }
}

//fungsi bantu: nama gambar diambil dari database, bukan dari form
//($tabel hanya diisi dari kode: "product" atau "gallery")
if (!function_exists('ambil_gambar')) {
    function ambil_gambar($conn, $tabel, $id)
    {
        $stmt = $conn->prepare("SELECT gambar FROM $tabel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ? $data['gambar'] : '';
    }

    //basename() membuang nama folder, sehingga hanya file di img/ yang bisa dihapus
    function hapus_gambar($nama)
    {
        $file = "img/" . basename($nama);
        if ($nama != '' && is_file($file)) {
            unlink($file);
        }
    }
}

//fungsi bantu: tombol pagination, dipakai product_data.php dan gallery_data.php
if (!function_exists('pagination')) {
    function tombol_halaman($tujuan, $teks, $label, $status = '')
    {
        $mati = ($status == 'disabled') ? ' disabled' : '';
        $aktif = ($status == 'active') ? ' aria-current="page"' : '';
        return '<li class="page-item ' . $status . '"><button type="button" class="page-link halaman" data-hlm="' . $tujuan . '" aria-label="' . $label . '"' . $mati . $aktif . '>' . $teks . '</button></li>';
    }

    function pagination($hlm, $jumlah_page)
    {
        $awal = ($hlm <= 1) ? 'disabled' : '';
        $akhir = ($hlm >= $jumlah_page) ? 'disabled' : '';

        $html = '<nav aria-label="Halaman data"><ul class="pagination justify-content-end flex-wrap">';
        $html .= tombol_halaman(1, 'First', 'Halaman pertama', $awal);
        $html .= tombol_halaman(max(1, $hlm - 1), '&laquo;', 'Halaman sebelumnya', $awal);
        //tampilkan 1 halaman ke kiri dan ke kanan dari halaman yang aktif
        for ($i = max(1, $hlm - 1); $i <= min($jumlah_page, $hlm + 1); $i++) {
            $html .= tombol_halaman($i, $i, 'Halaman ' . $i, ($i == $hlm) ? 'active' : '');
        }
        $html .= tombol_halaman(min($jumlah_page, $hlm + 1), '&raquo;', 'Halaman berikutnya', $akhir);
        $html .= tombol_halaman($jumlah_page, 'Last', 'Halaman terakhir', $akhir);
        return $html . '</ul></nav>';
    }
}

//fungsi bantu: format harga ke Rupiah, contoh 15000 -> Rp 15.000
if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return "Rp " . number_format((int) $angka, 0, ',', '.');
    }
}
?>
