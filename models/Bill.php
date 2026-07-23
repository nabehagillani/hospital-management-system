<?php
class Bill extends Model
{
    protected string $table = 'bills';

    private function baseSelect(): string
    {
        return "SELECT b.*, p.name AS patient_name, p.phone AS patient_phone
                FROM bills b JOIN patients p ON p.id = b.patient_id";
    }

    public function allDetailed(): array
    {
        return $this->raw($this->baseSelect() . " ORDER BY b.id DESC")->fetchAll();
    }

    public function findDetailed(int $id): ?array
    {
        $row = $this->raw($this->baseSelect() . " WHERE b.id = :id", ['id' => $id])->fetch();
        return $row ?: null;
    }

    public function forPatient(int $patientId): array
    {
        return $this->raw($this->baseSelect() . " WHERE b.patient_id = :id ORDER BY b.id DESC", ['id' => $patientId])->fetchAll();
    }

    public function totalRevenue(): float
    {
        $stmt = $this->raw("SELECT COALESCE(SUM(paid_amount),0) AS total FROM bills");
        return (float) $stmt->fetch()['total'];
    }

    public function totalHospitalShare(): float
    {
        $stmt = $this->raw("SELECT COALESCE(SUM(hospital_share),0) AS total FROM bills");
        return (float) $stmt->fetch()['total'];
    }

    public function totalDoctorShare(): float
    {
        $stmt = $this->raw("SELECT COALESCE(SUM(doctor_share),0) AS total FROM bills");
        return (float) $stmt->fetch()['total'];
    }

    public function revenueLast7Days(): array
    {
        $sql = "SELECT DATE(created_at) AS d, SUM(paid_amount) AS total
                FROM bills
                WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                GROUP BY DATE(created_at) ORDER BY d ASC";
        return $this->raw($sql)->fetchAll();
    }

    public function refreshStatus(int $billId): void
    {
        $bill = $this->find($billId);
        if (!$bill) return;
        $status = 'unpaid';
        if ($bill['paid_amount'] >= $bill['total_amount'] && $bill['total_amount'] > 0) {
            $status = 'paid';
        } elseif ($bill['paid_amount'] > 0) {
            $status = 'partial';
        }
        $this->update($billId, ['status' => $status]);
    }
}
