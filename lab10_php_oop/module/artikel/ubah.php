<h2>Ubah Artikel</h2>
<?php
require_once __DIR__ . "/_form.php";

$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$row = null;
try {
    $db = new Database();
    if ($id) $row = $db->getArtikel($id);
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo '<p class="err">Terjadi kesalahan koneksi database.</p>';
    return;
}

if (!$row) {
    http_response_code(404);
    echo '<p class="err">Artikel tidak ditemukan.</p>';
    return;
}

$val = $row;
$err = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $val = artikel_input();
    if (!csrf_valid()) {
        $err["judul"] = "Token tidak valid, muat ulang halaman.";
    } else {
        $err = artikel_validasi($val);
    }
    if (!$err) {
        if ($db->updateArtikel($id, $val["judul"], $val["kategori"], $val["status"], $val["isi"])) {
            flash("Artikel berhasil diperbarui.");
            redirect(BASE_URL . "/artikel/index");
        }
        echo '<p class="err">Data gagal diperbarui.</p>';
    }
}
artikel_form("Perbarui", $val, $err);
