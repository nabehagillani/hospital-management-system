<?php
class ShiftHandover extends Model
{
    protected string $table = 'shift_handovers';

    private function baseSelect(): string
    {
        return "SELECT sh.*, u.name AS user_name, u.role, w.name AS ward_name
                FROM shift_handovers sh
                JOIN users u ON u.id = sh.user_id
                LEFT JOIN wards w ON w.id = sh.ward_id";
    }

    public function recent(int $limit = 20): array
    {
        return $this->raw($this->baseSelect() . " ORDER BY sh.created_at DESC LIMIT " . (int) $limit)->fetchAll();
    }
}
