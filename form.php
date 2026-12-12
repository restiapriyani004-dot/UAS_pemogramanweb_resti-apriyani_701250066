<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
$jadwalValue = isset($film['jadwal']) ? date('H:i', strtotime($film['jadwal'])) : '';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?= e($pageTitle) ?></title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container form-container">
  <a class="back" href="index.php">← Kembali ke daftar film</a>
  <section class="form-panel"><p class="eyebrow">MANAJEMEN FILM</p><h1><?= e($pageTitle) ?></h1><p class="sub">Isi informasi film di bawah ini.</p>
  <?php if ($errors): ?><div class="error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
  <form method="post" class="film-form">
    <label>Judul Film<input type="text" name="judul" maxlength="150" required value="<?= e($film['judul'] ?? '') ?>" placeholder="Contoh: Petualangan Senja"></label>
    <label>Genre<input type="text" name="genre" maxlength="80" required value="<?= e($film['genre'] ?? '') ?>" placeholder="Contoh: Action"></label>
    <div class="two-col">
      <label>Durasi (menit)<input type="number" name="durasi" min="1" required value="<?= e($film['durasi'] ?? '') ?>"></label>
      <label>Harga (Rupiah)<input type="number" name="harga" min="0" required value="<?= e($film['harga'] ?? '') ?>"></label>
    </div>
    <label>Jadwal Tayang<input type="time" name="jadwal" required value="<?= e($jadwalValue) ?>"></label>
    <button class="btn btn-primary submit" type="submit">Simpan Film</button>
  </form></section>
</main></body></html>
