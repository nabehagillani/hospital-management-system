<?php
class DoctorPayout extends Model
{
    protected string $table = 'doctor_payouts';

    private function baseSelect(): string
    {
        return "SELECT dp.*, u.name AS doctor_name, ru.name AS recorded_by_name
                FROM doctor_payouts dp
                JOIN doctors d ON d.id = dp.doctor_id
                JOIN users u ON u.id = d.user_id
                LEFT JOIN users ru ON ru.id = dp.recorded_by";
    }

    public function allDetailed(): array
    {
        return $this->raw($this->baseSelect() . " ORDER BY dp.paid_at DESC, dp.id DESC")->fetchAll();
    }

    public function forDoctor(int $doctorId): array
    {
        return $this->raw($this->baseSelect() . " WHERE dp.doctor_id = :id ORDER BY dp.paid_at DESC", ['id' => $doctorId])->fetchAll();
    }

    public function totalPaidToDoctor(int $doctorId): float
    {
        $stmt = $this->raw("SELECT COALESCE(SUM(amount),0) AS total FROM doctor_payouts WHERE doctor_id = :id", ['id' => $doctorId]);
        return (float) $stmt->fetch()['total'];
    }

    public function totalPaidOut(): float
    {
        $stmt = $this->raw("SELECT COALESCE(SUM(amount),0) AS total FROM doctor_payouts");
        return (float) $stmt->fetch()['total'];
    }

    /** Map of doctor_id => total amount already paid out, for quick lookups in reports. */
    public function totalsByDoctor(): array
    {
        $rows = $this->raw("SELECT doctor_id, COALESCE(SUM(amount),0) AS total FROM doctor_payouts GROUP BY doctor_id")->fetchAll();
        $map = [];
        foreach ($rows as $r) {
            $map[$r['doctor_id']] = (float) $r['total'];
        }
        return $map;
    }
}
