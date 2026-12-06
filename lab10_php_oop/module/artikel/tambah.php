<h2>Tambah Artikel</h2>
<?php
require_once __DIR__ . "/_form.php";

$val = ["judul" => "", "kategori" => "", "status" => "draft", "isi" => ""];
$err = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $val = artikel_input();
    if (!csrf_valid()) {
        $err["judul"] = "Token tidak valid, muat ulang halaman.";
    } else {
        $err = artikel_validasi($val);
    }
    if (!$err) {
        try {
            $db = new Database();
            if ($db->insertArtikel($val["judul"], $val["kategori"], $val["status"], $val["isi"])) {
                flash("Artikel berhasil ditambahkan.");
                redirect(BASE_URL . "/artikel/index");
            }
            echo '<p class="err">Data gagal disimpan.</p>';
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            echo '<p class="err">Terjadi kesalahan saat menyimpan data.</p>';
        }
    }
}
artikel_form("Simpan", $val, $err);
