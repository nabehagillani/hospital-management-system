<?php
class ActivityLog extends Model
{
    protected string $table = 'activity_logs';

    public static function record(string $action): void
    {
        $model = new self();
        $model->create([
            'user_id' => Auth::id(),
            'action'  => $action,
        ]);
    }

    public function recent(int $limit = 10): array
    {
        $sql = "SELECT al.*, u.name AS user_name FROM activity_logs al
                LEFT JOIN users u ON u.id = al.user_id
                ORDER BY al.id DESC LIMIT " . (int) $limit;
        return $this->raw($sql)->fetchAll();
    }
}
