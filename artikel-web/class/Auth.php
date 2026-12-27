<?php
class Auth {
    public function __construct(private Database $db) {}
    public function login(string $u, string $p): bool {
        $row = $this->db->run('SELECT * FROM users WHERE username=?', [$u])->fetch();
        if (!$row || !password_verify($p, $row['password'])) return false;
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$row['id'], 'username'=>$row['username'], 'role'=>$row['role']];
        return true;
    }
    // Akun baru selalu berperan "user"
    public function register(string $u, string $p): ?string {
        if (!preg_match('/^\w{3,30}$/', $u)) return 'Username 3-30 karakter (huruf, angka, _).';
        if (strlen($p) < 6) return 'Password minimal 6 karakter.';
        if ($this->db->run('SELECT 1 FROM users WHERE username=?', [$u])->fetch()) return 'Username sudah dipakai.';
        $this->db->run('INSERT INTO users(username,password) VALUES(?,?)', [$u, password_hash($p, PASSWORD_DEFAULT)]);
        return null;
    }
    public function require(string $role): void {
        if (empty($_SESSION['user'])) redirect('/login');
        if ($_SESSION['user']['role'] !== $role) {
            http_response_code(403); view('home/pesan', ['pesan'=>'403 - Halaman ini khusus admin']); exit;
        }
    }
}
