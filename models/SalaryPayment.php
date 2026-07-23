<?php
class SalaryPayment extends Model
{
    protected string $table = 'salary_payments';

    private function baseSelect(): string
    {
        return "SELECT sp.*, u.name AS user_name, u.role, ru.name AS recorded_by_name
                FROM salary_payments sp
                JOIN users u ON u.id = sp.user_id
                LEFT JOIN users ru ON ru.id = sp.recorded_by";
    }

    public function allDetailed(): array
    {
        return $this->raw($this->baseSelect() . " ORDER BY sp.paid_at DESC, sp.id DESC")->fetchAll();
    }

    public function forUser(int $userId): array
    {
        return $this->raw($this->baseSelect() . " WHERE sp.user_id = :id ORDER BY sp.salary_month DESC", ['id' => $userId])->fetchAll();
    }

    public function isPaidForMonth(int $userId, string $month): bool
    {
        return (bool) $this->firstWhere(['user_id' => $userId, 'salary_month' => $month]);
    }

    public function totalPaidThisMonth(): float
    {
        $stmt = $this->raw(
            "SELECT COALESCE(SUM(amount),0) AS total FROM salary_payments WHERE salary_month = :m",
            ['m' => date('Y-m')]
        );
        return (float) $stmt->fetch()['total'];
    }
}
