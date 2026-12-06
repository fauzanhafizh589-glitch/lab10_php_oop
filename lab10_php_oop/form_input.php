<?php
// Latihan 2 - Penggunaan class Form
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email");
$form->addField("pass", "Password", "password");
$form->addField("tgl_lahir", "Tanggal Lahir", "date");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], ["value" => "L"]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["value" => "Cikarang"]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<p>Fauzan Dwi Nur Hafizh - 312510180</p>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "<h3>Data diterima</h3><ul>";
    foreach ($_POST as $k => $v) {
        if ($k === "pass") continue; // jangan tampilkan password
        $v = is_array($v) ? implode(", ", $v) : $v;
        echo "<li>" . htmlspecialchars($k) . ": " . htmlspecialchars($v) . "</li>";
    }
    echo "</ul>";
}
$form->displayForm();
?>
</body>
</html>
