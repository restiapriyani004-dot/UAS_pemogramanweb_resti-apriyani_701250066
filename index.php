<?php
require_once __DIR__ . '/config/database.php';
$stmt = $pdo->query("SELECT * FROM films ORDER BY id DESC");
$films = $stmt->fetchAll();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Film</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="container">
    <header class="topbar">
      <div><p class="eyebrow">DATABASE FILM</p><h1>Daftar Film</h1><p class="sub">Kelola koleksi film dengan mudah.</p></div>
      <a class="btn btn-primary" href="tambah.php">+ Tambah Film</a>
    </header>
    <?php if (isset($_GET['status']) && $_GET['status'] === 'tambah'): ?>
      <div class="alert">Film berhasil ditambahkan.</div>
    <?php elseif (isset($_GET['status']) && $_GET['status'] === 'edit'): ?>
      <div class="alert">Data film berhasil diperbarui.</div>
    <?php elseif (isset($_GET['status']) && $_GET['status'] === 'hapus'): ?>
      <div class="alert">Film berhasil dihapus.</div>
    <?php endif; ?>
    <section class="panel">
      <div class="panel-heading"><div><h2>Koleksi Film</h2><p><?= count($films) ?> film tersimpan</p></div></div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>No</th><th>Judul</th><th>Genre</th><th>Durasi</th><th>Harga</th><th>Jadwal</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php if (!$films): ?>
            <tr><td colspan="7" class="empty">Belum ada data film. Klik “Tambah Film” untuk memulai.</td></tr>
          <?php else: foreach ($films as $i => $film): ?>
            <tr>
              <td><?= $i + 1 ?></td><td class="film-title"><?= e($film['judul']) ?></td>
              <td><span class="genre"><?= e($film['genre']) ?></span></td>
              <td><?= (int)$film['durasi'] ?> menit</td>
              <td>Rp <?= number_format((int)$film['harga'], 0, ',', '.') ?></td>
              <td><?= e(date('H:i', strtotime($film['jadwal']))) ?></td>
              <td class="actions"><a class="btn btn-edit" href="edit.php?id=<?= (int)$film['id'] ?>">Edit</a>
                <form action="hapus.php" method="post" onsubmit="return confirm('Yakin ingin menghapus film ini?')">
                  <input type="hidden" name="id" value="<?= (int)$film['id'] ?>"><button class="btn btn-delete" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </section>
    <footer>Proyek UAS Pemrograman Web · PHP & MySQL</footer>
  </main>
</body>
</html>
