<?php
//jumlah data dan 4 gambar terbaru dari tabel product dan gallery
$ringkasan = [];
foreach (["product" => "Product", "gallery" => "Gallery"] as $tabel => $judul) {
    $ringkasan[$tabel] = [
        "judul" => $judul,
        "jumlah" => $conn->query("SELECT COUNT(*) FROM $tabel")->fetch_row()[0],
        "gambar" => $conn->query("SELECT gambar FROM $tabel WHERE gambar != '' ORDER BY tanggal DESC LIMIT 4")->fetch_all(MYSQLI_ASSOC),
    ];
}
?>
<div class="row g-4">
    <?php foreach ($ringkasan as $tabel => $r) { ?>
        <div class="col-md-6">
            <div class="panel">
                <h2 class="h4 mb-1"><?= $r["judul"] ?></h2>
                <p class="mb-0"><span class="angka"><?= $r["jumlah"] ?></span> <?= ($tabel == "product") ? "baju dijual" : "gambar tampil" ?></p>
                <div class="panel-gambar">
                    <?php foreach ($r["gambar"] as $g) {
                        if (file_exists('img/' . $g["gambar"])) { ?>
                            <img src="img/<?= e($g["gambar"]) ?>" width="120" height="120" alt="" />
                    <?php }
                    } ?>
                </div>
                <a href="admin.php?page=<?= $tabel ?>" class="btn btn-primary">Kelola <?= $r["judul"] ?></a>
            </div>
        </div>
    <?php } ?>
</div>
