<?php
class Admission extends Model
{
    protected string $table = 'admissions';

    private function baseSelect(): string
    {
        return "SELECT ad.*, p.name AS patient_name, b.bed_number, w.name AS ward_name, w.charge_per_day,
                        u.name AS doctor_name
                 FROM admissions ad
                 JOIN patients p ON p.id = ad.patient_id
                 JOIN beds b ON b.id = ad.bed_id
                 JOIN wards w ON w.id = b.ward_id
                 LEFT JOIN doctors d ON d.id = ad.doctor_id
                 LEFT JOIN users u ON u.id = d.user_id";
    }

    public function allDetailed(): array
    {
        return $this->raw($this->baseSelect() . " ORDER BY ad.admit_date DESC")->fetchAll();
    }

    public function activeDetailed(): array
    {
        return $this->raw($this->baseSelect() . " WHERE ad.status = 'admitted' ORDER BY ad.admit_date DESC")->fetchAll();
    }

    public function findDetailed(int $id): ?array
    {
        $row = $this->raw($this->baseSelect() . " WHERE ad.id = :id", ['id' => $id])->fetch();
        return $row ?: null;
    }
}
