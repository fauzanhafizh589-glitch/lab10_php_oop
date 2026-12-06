<h2>Daftar Artikel</h2>
<?php
if ($m = flash()) echo '<p class="ok">' . e($m) . '</p>';

try {
    $db = new Database();
    $data = $db->getAllArtikel();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo '<p class="err">Tidak dapat memuat data. Periksa konfigurasi database.</p>';
    $data = [];
}
?>
<p><a href="<?= BASE_URL ?>/artikel/tambah">+ Tambah Artikel</a></p>
<table>
  <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
  <?php if (!$data): ?>
    <tr><td colspan="5">Belum ada data.</td></tr>
  <?php endif; ?>
  <?php foreach ($data as $i => $row): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= e($row["judul"]) ?></td>
      <td><?= e($row["kategori"]) ?></td>
      <td><?= e($row["status"]) ?></td>
      <td>
        <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a>
        <form class="inline" method="post" action="<?= BASE_URL ?>/artikel/hapus"
              onsubmit="return confirm('Hapus artikel ini?')">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
          <button type="submit">Hapus</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
