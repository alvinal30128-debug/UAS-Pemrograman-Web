<form method="post" class="card mx-auto max-w-2xl space-y-3">
  <h1 class="title"><?= $id ? 'Ubah' : 'Tambah' ?> Artikel</h1>
  <p class="text-red-600"><?= e($error) ?></p>
  <input type="hidden" name="csrf" value="<?= csrf() ?>">
  <input class="input" name="judul" placeholder="Judul" maxlength="150" value="<?= e($d['judul']) ?>" required>
  <input class="input" name="kategori" placeholder="Kategori" maxlength="50" value="<?= e($d['kategori']) ?>" required>
  <textarea class="input" name="isi" rows="8" placeholder="Isi artikel" required><?= e($d['isi']) ?></textarea>
  <button class="btn">Simpan</button> <a class="link ml-3" href="<?= BASE ?>/admin">Batal</a>
</form>
