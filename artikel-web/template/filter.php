<form method="get" class="mb-4 flex flex-col gap-2 sm:flex-row">
  <input class="input" name="q" placeholder="Cari artikel..." value="<?= e($q) ?>">
  <select class="input sm:!w-48" name="kategori"><option value="">Semua kategori</option>
  <?php foreach ($list as $k): ?><option <?= $k === $kategori ? 'selected' : '' ?>><?= e($k) ?></option><?php endforeach; ?></select>
  <button class="btn">Cari</button>
</form>
<p class="mb-3 text-sm text-slate-500"><?= $total ?> artikel ditemukan</p>
