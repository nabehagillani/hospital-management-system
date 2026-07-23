<?php
class Medicine extends Model
{
    protected string $table = 'medicines';

    public function lowStock(): array
    {
        $sql = "SELECT * FROM medicines WHERE quantity <= reorder_level ORDER BY quantity ASC";
        return $this->raw($sql)->fetchAll();
    }

    public function expiringSoon(int $days = 60): array
    {
        $sql = "SELECT * FROM medicines WHERE expiry_date IS NOT NULL 
                AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL :days DAY)
                ORDER BY expiry_date ASC";
        return $this->raw($sql, ['days' => $days])->fetchAll();
    }

    public function adjustStock(int $id, int $delta): bool
    {
        $sql = "UPDATE medicines SET quantity = quantity + :delta WHERE id = :id";
        return $this->raw($sql, ['delta' => $delta, 'id' => $id])->rowCount() > 0;
    }

    public function search(string $term): array
    {
        return $this->raw("SELECT * FROM medicines WHERE name LIKE :t ORDER BY name ASC", ['t' => "%{$term}%"])->fetchAll();
    }
}
