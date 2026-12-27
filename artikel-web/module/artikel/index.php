<?php view('artikel/list', $artikel->paginate(trim($_GET['q'] ?? ''), $_GET['kategori'] ?? '', (int)($_GET['page'] ?? 1)));
