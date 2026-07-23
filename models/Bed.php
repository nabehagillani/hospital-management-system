<?php
class Bed extends Model
{
    protected string $table = 'beds';

    public function allWithWard(): array
    {
        $sql = "SELECT b.*, w.name AS ward_name, w.type, w.charge_per_day
                FROM beds b JOIN wards w ON w.id = b.ward_id
                ORDER BY w.name, b.bed_number";
        return $this->raw($sql)->fetchAll();
    }

    public function availableForWard(int $wardId): array
    {
        return $this->where(['ward_id' => $wardId, 'status' => 'available'], 'bed_number ASC');
    }
}
