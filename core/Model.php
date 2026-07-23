<?php
/**
 * Model (Abstract Base)
 * ----------------------------------------------------------------
 * Every entity model (Patient, Doctor, Appointment, ...) extends
 * this class and inherits a small, safe query-builder that always
 * uses PDO prepared statements — no raw string concatenation of
 * user input ever reaches SQL.
 */
abstract class Model
{
    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Return every row, newest first. */
    public function all(string $orderBy = null): array
    {
        $order = $orderBy ?? $this->primaryKey . ' DESC';
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY {$order}");
        return $stmt->fetchAll();
    }

    /** Find a single row by primary key. */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Find rows matching a simple [column => value] condition set. */
    public function where(array $conditions, string $orderBy = null): array
    {
        [$sql, $params] = $this->buildWhere($conditions);
        $order = $orderBy ? " ORDER BY {$orderBy}" : '';
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} {$sql}{$order}");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Find the first row matching conditions, or null. */
    public function firstWhere(array $conditions): ?array
    {
        $rows = $this->where($conditions);
        return $rows[0] ?? null;
    }

    /** Insert a new row. Returns the new primary key. */
    public function create(array $data): int
    {
        $columns = array_keys($data);
        $placeholders = array_map(fn($c) => ':' . $c, $columns);

        $sql = "INSERT INTO {$this->table} (" . implode(',', $columns) . ") 
                VALUES (" . implode(',', $placeholders) . ")";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        return (int) $this->db->lastInsertId();
    }

    /** Update a row by primary key. */
    public function update(int $id, array $data): bool
    {
        $set = implode(',', array_map(fn($c) => "{$c} = :{$c}", array_keys($data)));
        $data[$this->primaryKey] = $id;

        $sql = "UPDATE {$this->table} SET {$set} WHERE {$this->primaryKey} = :{$this->primaryKey}";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    /** Delete a row by primary key. */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id");
        return $stmt->execute(['id' => $id]);
    }

    /** Count all rows, optionally filtered. */
    public function count(array $conditions = []): int
    {
        [$sql, $params] = $this->buildWhere($conditions);
        $stmt = $this->db->prepare("SELECT COUNT(*) AS c FROM {$this->table} {$sql}");
        $stmt->execute($params);
        return (int) $stmt->fetch()['c'];
    }

    /** Run a raw, fully-parameterised query when the helpers above aren't enough. */
    protected function raw(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /** Build a "WHERE col = :col AND ..." fragment safely. */
    private function buildWhere(array $conditions): array
    {
        if (empty($conditions)) {
            return ['', []];
        }
        $parts = [];
        foreach ($conditions as $col => $val) {
            $parts[] = "{$col} = :{$col}";
        }
        return [' WHERE ' . implode(' AND ', $parts), $conditions];
    }
}
