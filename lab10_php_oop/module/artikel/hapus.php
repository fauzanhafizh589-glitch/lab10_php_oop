<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid()) {
    http_response_code(405);
    echo '<p class="err">Permintaan tidak valid.</p>';
    return;
}
$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
try {
    $db = new Database();
    flash($id && $db->deleteArtikel($id) ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.");
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    flash("Terjadi kesalahan saat menghapus data.");
}
redirect(BASE_URL . "/artikel/index");
