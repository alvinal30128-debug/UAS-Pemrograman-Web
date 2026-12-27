<div class="mb-4 flex items-center justify-between"><h1 class="title">Kelola Artikel</h1><a class="btn" href="<?= BASE ?>/admin/tambah">+ Tambah</a></div>
<?php require __DIR__ . '/../../template/filter.php'; ?>
<div class="space-y-3">
<?php foreach ($rows as $a): ?>
  <div class="card flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
    <div><b><?= e($a['judul']) ?></b><br><span class="tag"><?= e($a['kategori']) ?></span></div>
    <div class="flex gap-4"><a class="link" href="<?= BASE ?>/admin/ubah/<?= $a['id'] ?>">Ubah</a><a class="text-red-600" href="<?= BASE ?>/admin/hapus/<?= $a['id'] ?>">Hapus</a></div>
  </div>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/../../template/pagination.php'; ?>
