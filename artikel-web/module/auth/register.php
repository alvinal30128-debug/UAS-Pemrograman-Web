<?php
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = $auth->register(trim($_POST['username']), $_POST['password']);
    if (!$error) redirect('/login?baru=1');
}
view('auth/form', ['judul'=>'Daftar', 'error'=>$error]);
