<?php
class PrescriptionItem extends Model
{
    protected string $table = 'prescription_items';

    public function forPrescription(int $prescriptionId): array
    {
        return $this->where(['prescription_id' => $prescriptionId], 'id ASC');
    }
}
