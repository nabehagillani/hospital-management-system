<?php
class Attendance extends Model
{
    protected string $table = 'attendance';

    private function baseSelect(): string
    {
        return "SELECT a.*, u.name AS user_name, u.role, u.designation, u.department
                FROM attendance a JOIN users u ON u.id = a.user_id";
    }

    public function todayFor(int $userId): ?array
    {
        return $this->firstWhere(['user_id' => $userId, 'attendance_date' => date('Y-m-d')]);
    }

    public function historyFor(int $userId, int $limit = 30): array
    {
        $sql = "SELECT * FROM attendance WHERE user_id = :id ORDER BY attendance_date DESC LIMIT " . (int) $limit;
        return $this->raw($sql, ['id' => $userId])->fetchAll();
    }

    public function forDate(string $date): array
    {
        return $this->raw($this->baseSelect() . " WHERE a.attendance_date = :d ORDER BY u.name ASC", ['d' => $date])->fetchAll();
    }

    public function checkIn(int $userId): int
    {
        $existing = $this->todayFor($userId);
        if ($existing) {
            $this->update($existing['id'], ['check_in' => date('H:i:s'), 'status' => 'present']);
            return $existing['id'];
        }
        return $this->create([
            'user_id' => $userId,
            'attendance_date' => date('Y-m-d'),
            'check_in' => date('H:i:s'),
            'status' => 'present',
        ]);
    }

    public function checkOut(int $userId): bool
    {
        $existing = $this->todayFor($userId);
        if (!$existing) return false;
        return $this->update($existing['id'], ['check_out' => date('H:i:s')]);
    }

    /** Monthly presence count for a user, e.g. for a quick attendance summary. */
    public function presentDaysThisMonth(int $userId): int
    {
        $sql = "SELECT COUNT(*) c FROM attendance 
                WHERE user_id = :id AND status IN ('present','half_day') 
                AND attendance_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')";
        return (int) $this->raw($sql, ['id' => $userId])->fetch()['c'];
    }
}
