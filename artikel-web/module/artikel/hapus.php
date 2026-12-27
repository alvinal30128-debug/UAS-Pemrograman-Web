<?php
$a = $artikel->find((int)$params[0]);
if (!$a) redirect('/admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') { $artikel->delete($a['id']); redirect('/admin'); }
view('artikel/konfirmasi', ['a'=>$a]);
