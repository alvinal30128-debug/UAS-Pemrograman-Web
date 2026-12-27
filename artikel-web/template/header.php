<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>RuangBaca</title><link rel="stylesheet" href="<?= BASE ?>/assets/style.css"></head>
<body class="bg-slate-100 text-slate-800">
<nav class="bg-indigo-700 text-white"><div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-2 p-4">
  <a href="<?= BASE ?>/" class="text-xl font-bold">RuangBaca</a>
  <div class="flex items-center gap-4">
  <?php if ($u = $_SESSION['user'] ?? null): ?>
    <?php if ($u['role'] === 'admin'): ?><a href="<?= BASE ?>/admin">Kelola</a><?php endif; ?>
    <span class="text-indigo-200"><?= e($u['username']) ?></span>
    <form method="post" action="<?= BASE ?>/logout"><input type="hidden" name="csrf" value="<?= csrf() ?>"><button>Logout</button></form>
  <?php else: ?><a href="<?= BASE ?>/login">Login</a><a href="<?= BASE ?>/register">Daftar</a><?php endif; ?>
  </div></div></nav>
<main class="mx-auto max-w-4xl p-4">
