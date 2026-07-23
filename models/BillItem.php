<?php
class BillItem extends Model
{
    protected string $table = 'bill_items';

    public function forBill(int $billId): array
    {
        return $this->where(['bill_id' => $billId], 'id ASC');
    }
}
