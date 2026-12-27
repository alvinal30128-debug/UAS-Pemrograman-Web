<form method="post" class="card mx-auto max-w-sm space-y-3">
  <h1 class="title"><?= $judul ?></h1>
  <?php if (isset($_GET['baru'])): ?><p class="text-green-700">Akun dibuat, silakan login.</p><?php endif; ?>
  <?php if ($error): ?><p class="text-red-600"><?= e($error) ?></p><?php endif; ?>
  <input type="hidden" name="csrf" value="<?= csrf() ?>">
  <input class="input" name="username" placeholder="Username" required>
  <input class="input" type="password" name="password" placeholder="Password" required>
  <button class="btn w-full"><?= $judul ?></button>
  <?php if ($judul === 'Login'): ?><a class="link block text-center" href="<?= BASE ?>/register">Belum punya akun? Daftar</a><?php endif; ?>
</form>
