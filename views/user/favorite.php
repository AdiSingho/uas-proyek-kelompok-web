<?php include 'views/header.php'; ?>
<div class="container">
  <h2>📚 Buku Favorit Saya</h2>
  <?php if (count($favorit) == 0): ?>
    <p>Kamu belum menandai buku apapun sebagai favorit.</p>
  <?php else: ?>
    <ul>
      <?php foreach ($favorit as $b): ?>
        <li>
          <strong><?= htmlspecialchars($b['judul']) ?></strong> oleh <?= htmlspecialchars($b['penulis']) ?>
          (<a href="index.php?page=favorit-hapus&buku_id=<?= $b['id'] ?>">Hapus</a>)
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
<?php include 'views/footer.php'; ?>