<div class="mt-6 flex flex-wrap justify-center gap-2">
<?php for ($i = 1; $i <= $pages; $i++): ?>
  <a class="rounded px-4 py-2 <?= $i === $page ? 'bg-indigo-700 text-white' : 'bg-white' ?>" href="?<?= e(http_build_query(['q'=>$q, 'kategori'=>$kategori, 'page'=>$i])) ?>"><?= $i ?></a>
<?php endfor; ?>
</div>
