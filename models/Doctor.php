<?php
class Doctor extends Model
{
    protected string $table = 'doctors';

    /** All doctors joined with their user account info. */
    public function allWithUser(): array
    {
        $sql = "SELECT d.*, u.name, u.email, u.phone, u.photo, u.status
                FROM doctors d JOIN users u ON u.id = d.user_id
                ORDER BY u.name ASC";
        return $this->raw($sql)->fetchAll();
    }

    public function findWithUser(int $doctorId): ?array
    {
        $sql = "SELECT d.*, u.name, u.email, u.phone, u.photo, u.status
                FROM doctors d JOIN users u ON u.id = d.user_id
                WHERE d.id = :id LIMIT 1";
        $row = $this->raw($sql, ['id' => $doctorId])->fetch();
        return $row ?: null;
    }

    public function findByUserId(int $userId): ?array
    {
        return $this->firstWhere(['user_id' => $userId]);
    }

    public function distinctSpecializations(): array
    {
        $stmt = $this->raw("SELECT DISTINCT specialization FROM doctors ORDER BY specialization");
        return array_column($stmt->fetchAll(), 'specialization');
    }

    /** Fee-split earnings report: how much each doctor has earned vs. the hospital, from consultation bill items. */
    public function earningsReport(): array
    {
        $sql = "SELECT d.id, u.name, d.specialization, d.doctor_share_percent,
                       COALESCE(SUM(bi.doctor_share),0) AS total_doctor_share,
                       COALESCE(SUM(bi.hospital_share),0) AS total_hospital_share,
                       COALESCE(SUM(bi.amount),0) AS total_billed,
                       COUNT(bi.id) AS consultation_count
                FROM doctors d
                JOIN users u ON u.id = d.user_id
                LEFT JOIN bill_items bi ON bi.doctor_id = d.id AND bi.item_type = 'consultation'
                GROUP BY d.id, u.name, d.specialization, d.doctor_share_percent
                ORDER BY total_doctor_share DESC";
        $rows = $this->raw($sql)->fetchAll();

        $paidOut = (new DoctorPayout())->totalsByDoctor();
        foreach ($rows as &$row) {
            $row['total_paid_out'] = $paidOut[$row['id']] ?? 0.0;
            $row['pending_balance'] = round((float) $row['total_doctor_share'] - $row['total_paid_out'], 2);
        }
        return $rows;
    }
}
