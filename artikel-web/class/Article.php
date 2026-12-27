<?php
class Article {
    const PER_PAGE = 4;
    public function __construct(private Database $db) {}
    // Filter pencarian + pagination
    public function paginate(string $q, string $kategori, int $page): array {
        $where = ' WHERE (judul LIKE ? OR isi LIKE ?)';
        $p = ["%$q%", "%$q%"];
        if ($kategori !== '') { $where .= ' AND kategori=?'; $p[] = $kategori; }
        $total = (int)$this->db->run("SELECT COUNT(*) FROM artikel$where", $p)->fetchColumn();
        $pages = max(1, (int)ceil($total / self::PER_PAGE));
        $page = min(max(1, $page), $pages);
        $offset = ($page - 1) * self::PER_PAGE;
        $rows = $this->db->run("SELECT * FROM artikel$where ORDER BY id DESC LIMIT " . self::PER_PAGE . " OFFSET $offset", $p)->fetchAll();
        return compact('rows', 'total', 'pages', 'page', 'q', 'kategori') + ['list' => $this->categories()];
    }
    public function categories(): array {
        return $this->db->run('SELECT DISTINCT kategori FROM artikel ORDER BY 1')->fetchAll(PDO::FETCH_COLUMN);
    }
    public function find(int $id): ?array {
        return $this->db->run('SELECT * FROM artikel WHERE id=?', [$id])->fetch() ?: null;
    }
    public function save(array $d, ?int $id = null): void {
        $p = [$d['judul'], $d['kategori'], $d['isi']];
        if ($id) $this->db->run('UPDATE artikel SET judul=?,kategori=?,isi=? WHERE id=?', [...$p, $id]);
        else $this->db->run('INSERT INTO artikel(judul,kategori,isi) VALUES(?,?,?)', $p);
    }
    public function delete(int $id): void { $this->db->run('DELETE FROM artikel WHERE id=?', [$id]); }
}
