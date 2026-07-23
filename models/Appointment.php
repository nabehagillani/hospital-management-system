<?php
class Appointment extends Model
{
    protected string $table = 'appointments';

    private function baseSelect(): string
    {
        return "SELECT a.*, p.name AS patient_name, p.phone AS patient_phone,
                        u.name AS doctor_name, d.specialization
                 FROM appointments a
                 JOIN patients p ON p.id = a.patient_id
                 JOIN doctors  d ON d.id = a.doctor_id
                 JOIN users    u ON u.id = d.user_id";
    }

    public function allDetailed(): array
    {
        return $this->raw($this->baseSelect() . " ORDER BY a.appointment_date DESC, a.appointment_time DESC")->fetchAll();
    }

    public function findDetailed(int $id): ?array
    {
        $row = $this->raw($this->baseSelect() . " WHERE a.id = :id", ['id' => $id])->fetch();
        return $row ?: null;
    }

    public function forDoctor(int $doctorId): array
    {
        $sql = $this->baseSelect() . " WHERE a.doctor_id = :id ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        return $this->raw($sql, ['id' => $doctorId])->fetchAll();
    }

    public function forPatient(int $patientId): array
    {
        $sql = $this->baseSelect() . " WHERE a.patient_id = :id ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        return $this->raw($sql, ['id' => $patientId])->fetchAll();
    }

    public function todayCount(): int
    {
        $stmt = $this->raw("SELECT COUNT(*) c FROM appointments WHERE appointment_date = CURDATE()");
        return (int) $stmt->fetch()['c'];
    }

    public function todayForDoctor(int $doctorId): array
    {
        $sql = $this->baseSelect() . " WHERE a.doctor_id = :id AND a.appointment_date = CURDATE() 
                ORDER BY a.appointment_time ASC";
        return $this->raw($sql, ['id' => $doctorId])->fetchAll();
    }

    /** Appointment counts per day for the last N days — used by dashboard charts. */
    public function last7DaysStats(): array
    {
        $sql = "SELECT appointment_date AS d, COUNT(*) AS total
                FROM appointments
                WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                GROUP BY appointment_date
                ORDER BY appointment_date ASC";
        return $this->raw($sql)->fetchAll();
    }

    public function isSlotTaken(int $doctorId, string $date, string $time, ?int $exceptId = null): bool
    {
        $sql = "SELECT id FROM appointments 
                WHERE doctor_id = :d AND appointment_date = :date AND appointment_time = :time
                AND status != 'cancelled'";
        $params = ['d' => $doctorId, 'date' => $date, 'time' => $time];
        if ($exceptId) {
            $sql .= " AND id != :id";
            $params['id'] = $exceptId;
        }
        return (bool) $this->raw($sql, $params)->fetch();
    }
}
