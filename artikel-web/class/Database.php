<?php
class Database {
    private PDO $pdo;
    public function __construct(array $c) {
        $this->pdo = new PDO("mysql:host={$c['host']};dbname={$c['db']};charset=utf8mb4", $c['user'], $c['pass'],
            [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    }
    public function run(string $sql, array $params = []): PDOStatement {
        $s = $this->pdo->prepare($sql);
        $s->execute($params);
        return $s;
    }
}
