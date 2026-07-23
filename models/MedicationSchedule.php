<?php
class MedicationSchedule extends Model
{
    protected string $table = 'medication_schedule';

    private function baseSelect(): string
    {
        return "SELECT ms.*, p.name AS patient_name, u.name AS given_by_name
                FROM medication_schedule ms
                JOIN patients p ON p.id = ms.patient_id
                LEFT JOIN users u ON u.id = ms.given_by";
    }

    public function forPatient(int $patientId): array
    {
        return $this->raw($this->baseSelect() . " WHERE ms.patient_id = :id ORDER BY ms.scheduled_date DESC, ms.scheduled_time ASC", ['id' => $patientId])->fetchAll();
    }

    public function forDate(string $date): array
    {
        return $this->raw($this->baseSelect() . " WHERE ms.scheduled_date = :d ORDER BY ms.scheduled_time ASC, p.name ASC", ['d' => $date])->fetchAll();
    }

    public function todayForPatient(int $patientId): array
    {
        return $this->raw(
            $this->baseSelect() . " WHERE ms.patient_id = :id AND ms.scheduled_date = CURDATE() ORDER BY ms.scheduled_time ASC",
            ['id' => $patientId]
        )->fetchAll();
    }

    public function markGiven(int $id, int $givenBy): bool
    {
        return $this->update($id, ['status' => 'given', 'given_by' => $givenBy, 'given_at' => date('Y-m-d H:i:s')]);
    }

    public function markMissed(int $id): bool
    {
        return $this->update($id, ['status' => 'missed']);
    }
}
