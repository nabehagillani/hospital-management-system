<?php
class PatientVital extends Model
{
    protected string $table = 'patient_vitals';

    private function baseSelect(): string
    {
        return "SELECT pv.*, p.name AS patient_name, u.name AS recorded_by_name
                FROM patient_vitals pv
                JOIN patients p ON p.id = pv.patient_id
                LEFT JOIN users u ON u.id = pv.recorded_by";
    }

    public function forPatient(int $patientId, int $limit = 20): array
    {
        $sql = $this->baseSelect() . " WHERE pv.patient_id = :id ORDER BY pv.recorded_at DESC LIMIT " . (int) $limit;
        return $this->raw($sql, ['id' => $patientId])->fetchAll();
    }

    public function latestForPatient(int $patientId): ?array
    {
        $rows = $this->forPatient($patientId, 1);
        return $rows[0] ?? null;
    }

    public function recentAll(int $limit = 20): array
    {
        return $this->raw($this->baseSelect() . " ORDER BY pv.recorded_at DESC LIMIT " . (int) $limit)->fetchAll();
    }
}
