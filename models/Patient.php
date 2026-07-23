<?php
class Patient extends Model
{
    protected string $table = 'patients';

    public function findByUserId(int $userId): ?array
    {
        return $this->firstWhere(['user_id' => $userId]);
    }

    public function search(string $term): array
    {
        $sql = "SELECT * FROM patients 
                WHERE name LIKE :term OR phone LIKE :term OR email LIKE :term
                ORDER BY id DESC";
        return $this->raw($sql, ['term' => "%{$term}%"])->fetchAll();
    }
}
