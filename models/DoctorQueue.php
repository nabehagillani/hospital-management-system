<?php
class DoctorQueue extends Model
{
    protected string $table = 'doctor_queue';

    public function currentToken(int $doctorId, ?string $date = null): int
    {
        $date = $date ?: date('Y-m-d');
        $row = $this->firstWhere(['doctor_id' => $doctorId, 'queue_date' => $date]);
        return $row ? (int) $row['current_token'] : 0;
    }

    public function callNext(int $doctorId, ?string $date = null): int
    {
        $date = $date ?: date('Y-m-d');
        $row = $this->firstWhere(['doctor_id' => $doctorId, 'queue_date' => $date]);
        if ($row) {
            $next = (int) $row['current_token'] + 1;
            $this->update($row['id'], ['current_token' => $next]);
            return $next;
        }
        $this->create(['doctor_id' => $doctorId, 'queue_date' => $date, 'current_token' => 1]);
        return 1;
    }

    /** Next token number to hand out for a new appointment booking (max booked token + 1 for that doctor/date). */
    public function nextBookingToken(int $doctorId, string $date): int
    {
        $stmt = $this->raw(
            "SELECT COALESCE(MAX(token_number),0) AS m FROM appointments WHERE doctor_id = :d AND appointment_date = :dt",
            ['d' => $doctorId, 'dt' => $date]
        );
        return (int) $stmt->fetch()['m'] + 1;
    }
}
