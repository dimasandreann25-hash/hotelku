<?php
namespace App\Core;

use PDO;
use PDOStatement;

/** Model dasar: pembungkus PDO untuk query PostgreSQL (selalu prepared statement). */
abstract class Model
{
    protected PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    protected function run(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    protected function all(string $sql, array $params = []): array
    {
        return $this->run($sql, $params)->fetchAll();
    }

    protected function one(string $sql, array $params = []): ?array
    {
        $row = $this->run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    protected function scalar(string $sql, array $params = [])
    {
        return $this->run($sql, $params)->fetchColumn();
    }

    protected function exec(string $sql, array $params = []): int
    {
        return $this->run($sql, $params)->rowCount();
    }

    public function lastInsertId(?string $seq = null): string
    {
        return (string) $this->db->lastInsertId($seq);
    }

    public function begin(): void { if (!$this->db->inTransaction()) { $this->db->beginTransaction(); } }
    public function commit(): void { if ($this->db->inTransaction()) { $this->db->commit(); } }
    public function rollBack(): void { if ($this->db->inTransaction()) { $this->db->rollBack(); } }
    public function pdo(): PDO { return $this->db; }
}
