<article class="card mx-auto max-w-2xl">
  <span class="tag"><?= e($a['kategori']) ?></span>
  <h1 class="title mt-3"><?= e($a['judul']) ?></h1>
  <p class="text-sm text-slate-500"><?= date('d-m-Y', strtotime($a['dibuat'])) ?></p>
  <p class="mt-4 leading-7"><?= nl2br(e($a['isi'])) ?></p>
  <a class="link mt-6 inline-block" href="<?= BASE ?>/">&larr; Kembali</a>
</article>
