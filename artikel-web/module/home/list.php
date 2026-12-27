<h1 class="title">Baca Artikel Terbaru</h1>
<?php require __DIR__ . '/../../template/filter.php'; ?>
<div class="grid gap-4 md:grid-cols-2">
<?php foreach ($rows as $a): ?>
  <a href="<?= BASE ?>/baca/<?= $a['id'] ?>" class="card hover:shadow-md">
    <span class="tag"><?= e($a['kategori']) ?></span>
    <h2 class="mt-2 text-lg font-bold"><?= e($a['judul']) ?></h2>
    <p class="mt-1 text-slate-600"><?= e(mb_strimwidth($a['isi'], 0, 110, '...')) ?></p>
  </a>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/../../template/pagination.php'; ?>
