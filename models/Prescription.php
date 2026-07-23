<?php
class Prescription extends Model
{
    protected string $table = 'prescriptions';

    private function baseSelect(): string
    {
        return "SELECT pr.*, p.name AS patient_name, u.name AS doctor_name
                FROM prescriptions pr
                JOIN patients p ON p.id = pr.patient_id
                JOIN doctors d ON d.id = pr.doctor_id
                JOIN users u ON u.id = d.user_id";
    }

    public function forPatient(int $patientId): array
    {
        return $this->raw($this->baseSelect() . " WHERE pr.patient_id = :id ORDER BY pr.id DESC", ['id' => $patientId])->fetchAll();
    }

    public function findDetailed(int $id): ?array
    {
        $row = $this->raw($this->baseSelect() . " WHERE pr.id = :id", ['id' => $id])->fetch();
        return $row ?: null;
    }
}
