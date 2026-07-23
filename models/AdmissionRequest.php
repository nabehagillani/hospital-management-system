<?php
class AdmissionRequest extends Model
{
    protected string $table = 'admission_requests';

    private function baseSelect(): string
    {
        return "SELECT ar.*, p.name AS patient_name, u.name AS doctor_name
                FROM admission_requests ar
                JOIN patients p ON p.id = ar.patient_id
                JOIN doctors d ON d.id = ar.doctor_id
                JOIN users u ON u.id = d.user_id";
    }

    public function pending(): array
    {
        return $this->raw($this->baseSelect() . " WHERE ar.status = 'pending' ORDER BY ar.created_at ASC")->fetchAll();
    }

    public function allDetailed(): array
    {
        return $this->raw($this->baseSelect() . " ORDER BY ar.created_at DESC")->fetchAll();
    }

    public function forDoctor(int $doctorId): array
    {
        return $this->raw($this->baseSelect() . " WHERE ar.doctor_id = :id ORDER BY ar.created_at DESC", ['id' => $doctorId])->fetchAll();
    }

    public function resolve(int $id, string $status, int $resolvedBy): bool
    {
        return $this->update($id, ['status' => $status, 'resolved_by' => $resolvedBy, 'resolved_at' => date('Y-m-d H:i:s')]);
    }
}
