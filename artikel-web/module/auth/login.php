<?php
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth->login(trim($_POST['username']), $_POST['password']))
        redirect($_SESSION['user']['role'] === 'admin' ? '/admin' : '/');
    $error = 'Username atau password salah.';
}
view('auth/form', ['judul'=>'Login', 'error'=>$error]);
