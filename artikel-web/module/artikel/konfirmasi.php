<form method="post" class="card mx-auto max-w-md space-y-4 text-center">
  <p>Hapus artikel <b><?= e($a['judul']) ?></b>?</p>
  <input type="hidden" name="csrf" value="<?= csrf() ?>">
  <button class="btn !bg-red-600">Ya, hapus</button> <a class="link ml-3" href="<?= BASE ?>/admin">Batal</a>
</form>
