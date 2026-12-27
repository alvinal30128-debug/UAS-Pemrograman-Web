<?php
$a = $artikel->find((int)$params[0]);
if (!$a) { http_response_code(404); view('home/pesan', ['pesan'=>'Artikel tidak ditemukan']); exit; }
view('home/detail', ['a'=>$a]);
