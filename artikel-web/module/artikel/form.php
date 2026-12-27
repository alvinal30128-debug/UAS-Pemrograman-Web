<?php
$id = isset($params[0]) ? (int)$params[0] : null;
$d = $id ? $artikel->find($id) : ['judul'=>'', 'kategori'=>'', 'isi'=>''];
if (!$d) redirect('/admin');
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['judul','kategori','isi'] as $k) $d[$k] = trim($_POST[$k] ?? '');
    if ($d['judul'] && $d['kategori'] && $d['isi']) { $artikel->save($d, $id); redirect('/admin'); }
    $error = 'Semua kolom wajib diisi.';
}
view('artikel/input', compact('d', 'id', 'error'));
