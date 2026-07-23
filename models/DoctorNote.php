<?php
class DoctorNote extends Model
{
    protected string $table = 'doctor_notes';

    private function baseSelect(): string
    {
        return "SELECT dn.*, p.name AS patient_name, u.name AS doctor_name
                FROM doctor_notes dn
                JOIN patients p ON p.id = dn.patient_id
                JOIN doctors d ON d.id = dn.doctor_id
                JOIN users u ON u.id = d.user_id";
    }

    public function forPatient(int $patientId): array
    {
        return $this->raw($this->baseSelect() . " WHERE dn.patient_id = :id ORDER BY dn.created_at DESC", ['id' => $patientId])->fetchAll();
    }

    public function recentAll(int $limit = 20): array
    {
        return $this->raw($this->baseSelect() . " ORDER BY dn.created_at DESC LIMIT " . (int) $limit)->fetchAll();
    }
}
