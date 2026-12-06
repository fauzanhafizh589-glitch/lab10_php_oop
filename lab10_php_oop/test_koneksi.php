<?php
// Latihan 3 - Uji koneksi class Database
require_once __DIR__ . '/class/Database.php';
try {
    $db = new Database();
    echo "Koneksi database berhasil.";
} catch (RuntimeException $e) {
    echo htmlspecialchars($e->getMessage());
}
