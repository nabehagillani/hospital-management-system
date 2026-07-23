<?php
class LabReport extends Model
{
    protected string $table = 'lab_reports';

    private function baseSelect(): string
    {
        return "SELECT lr.*, p.name AS patient_name, u.name AS doctor_name
                FROM lab_reports lr
                JOIN patients p ON p.id = lr.patient_id
                LEFT JOIN doctors d ON d.id = lr.doctor_id
                LEFT JOIN users u ON u.id = d.user_id";
    }

    public function allDetailed(): array
    {
        return $this->raw($this->baseSelect() . " ORDER BY lr.id DESC")->fetchAll();
    }

    public function forPatient(int $patientId): array
    {
        return $this->raw($this->baseSelect() . " WHERE lr.patient_id = :id ORDER BY lr.id DESC", ['id' => $patientId])->fetchAll();
    }

    public function findDetailed(int $id): ?array
    {
        $row = $this->raw($this->baseSelect() . " WHERE lr.id = :id", ['id' => $id])->fetch();
        return $row ?: null;
    }
}
