<?php
class BillingController extends Controller
{
    private Bill $billModel;
    private BillItem $itemModel;

    public function __construct()
    {
        $this->requireRole(['admin', 'receptionist', 'patient']);
        $this->billModel = new Bill();
        $this->itemModel = new BillItem();
    }

    public function index()
    {
        $this->requireRole(['admin', 'receptionist']);
        $bills = $this->billModel->allDetailed();
        $this->view('billing.index', compact('bills'));
    }

    public function create()
    {
        $this->requireRole(['admin', 'receptionist']);
        $patients = (new Patient())->all('name ASC');
        $doctors = (new Doctor())->allWithUser();
        $medicines = (new Medicine())->all('name ASC');
        $this->view('billing.form', compact('patients', 'doctors', 'medicines'));
    }

    public function store()
    {
        $this->requireRole(['admin', 'receptionist']);
        verify_csrf();

        $patientId = (int) $this->input('patient_id');
        $itemTypes  = $this->input('item_type') ?? [];
        $descriptions = $this->input('description') ?? [];
        $quantities = $this->input('quantity') ?? [];
        $unitPrices = $this->input('unit_price') ?? [];
        $medicineIds = $this->input('medicine_id') ?? [];
        $doctorIds  = $this->input('doctor_id') ?? [];
        $discount = (float) $this->input('discount', 0);

        if (!$patientId || empty($descriptions)) {
            $this->flash('error', 'Please select a patient and add at least one item.');
            $this->back();
        }

        $medicineModel = new Medicine();
        $doctorModel = new Doctor();

        // ---- Build & validate line items first (so we can bail out before writing anything) ----
        $lines = [];
        $subtotal = 0.0;
        $totalDoctorShare = 0.0;

        foreach ($descriptions as $i => $desc) {
            if (trim($desc) === '') continue;

            $type = $itemTypes[$i] ?? 'other';
            $qty = max(1, (int) ($quantities[$i] ?? 1));
            $unitPrice = (float) ($unitPrices[$i] ?? 0);
            $medicineId = $medicineIds[$i] ?? null;
            $doctorId = $doctorIds[$i] ?? null;
            $doctorShare = 0.0;
            $hospitalShare = 0.0;

            if ($type === 'medicine' && $medicineId) {
                $medicine = $medicineModel->find((int) $medicineId);
                if (!$medicine) {
                    $this->flash('error', "Selected medicine not found for item: {$desc}");
                    $this->back();
                }
                if ($medicine['quantity'] < $qty) {
                    $this->flash('error', "Not enough stock for {$medicine['name']} (available: {$medicine['quantity']}).");
                    $this->back();
                }
                $unitPrice = $unitPrice ?: (float) $medicine['unit_price'];
            }

            $amount = round($qty * $unitPrice, 2);

            if ($type === 'consultation' && $doctorId) {
                $doctor = $doctorModel->find((int) $doctorId);
                if ($doctor) {
                    $pct = (float) $doctor['doctor_share_percent'];
                    $doctorShare = round($amount * $pct / 100, 2);
                    $hospitalShare = round($amount - $doctorShare, 2);
                }
            } else {
                $hospitalShare = $amount;
            }

            $subtotal += $amount;
            $totalDoctorShare += $doctorShare;

            $lines[] = [
                'item_type' => in_array($type, ['consultation','medicine','lab_test','room_charge','other'], true) ? $type : 'other',
                'description' => trim($desc),
                'medicine_id' => $type === 'medicine' ? ($medicineId ?: null) : null,
                'doctor_id' => $type === 'consultation' ? ($doctorId ?: null) : null,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'amount' => $amount,
                'doctor_share' => $doctorShare,
                'hospital_share' => $hospitalShare,
            ];
        }

        if (empty($lines)) {
            $this->flash('error', 'Please add at least one valid bill item.');
            $this->back();
        }

        $discount = max(0, min($subtotal, $discount));
        $total = round($subtotal - $discount, 2);
        $hospitalShareTotal = round($total - $totalDoctorShare, 2);

        $billId = $this->billModel->create([
            'patient_id' => $patientId,
            'appointment_id' => $this->input('appointment_id') ?: null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total_amount' => $total,
            'paid_amount' => 0,
            'hospital_share' => max(0, $hospitalShareTotal),
            'doctor_share' => $totalDoctorShare,
            'status' => 'unpaid',
            'payment_method' => $this->input('payment_method', 'cash'),
        ]);

        foreach ($lines as $line) {
            $line['bill_id'] = $billId;
            $this->itemModel->create($line);

            // Dispense medicine: deduct stock now that the bill line is committed.
            if ($line['item_type'] === 'medicine' && $line['medicine_id']) {
                $medicineModel->adjustStock((int) $line['medicine_id'], -$line['quantity']);
            }
        }

        ActivityLog::record("Created bill #{$billId} (" . money($total) . ")");
        $this->flash('success', 'Bill generated successfully.');
        $this->redirect('billing/show/' . $billId);
    }

    public function show($id)
    {
        $bill = $this->billModel->findDetailed((int) $id);
        if (!$bill) { $this->flash('error', 'Bill not found.'); $this->redirect('billing'); }

        if (Auth::role() === 'patient') {
            $patient = (new Patient())->findByUserId(Auth::id());
            if (!$patient || $patient['id'] != $bill['patient_id']) {
                http_response_code(403);
                require ROOT_PATH . '/views/errors/403.php';
                exit;
            }
        }

        $items = $this->itemModel->forBill((int) $id);
        $this->view('billing.show', compact('bill', 'items'));
    }

    public function addPayment($id)
    {
        verify_csrf();
        $bill = $this->billModel->find((int) $id);
        if (!$bill) { $this->back(); }

        $isSelfPay = false;
        if (Auth::role() === 'patient') {
            $patient = (new Patient())->findByUserId(Auth::id());
            if (!$patient || $patient['id'] != $bill['patient_id']) {
                http_response_code(403);
                require ROOT_PATH . '/views/errors/403.php';
                exit;
            }
            $isSelfPay = true;
        } else {
            $this->requireRole(['admin', 'receptionist']);
        }

        $amount = (float) $this->input('amount', 0);
        if ($amount <= 0) { $this->back(); }

        $balance = $bill['total_amount'] - $bill['paid_amount'];
        $amount = min($amount, $balance);

        $newPaid = min($bill['total_amount'], $bill['paid_amount'] + $amount);
        $this->billModel->update((int) $id, ['paid_amount' => $newPaid]);
        if ($isSelfPay) {
            $this->billModel->update((int) $id, ['payment_method' => 'online']);
        }
        $this->billModel->refreshStatus((int) $id);

        $who = $isSelfPay ? 'Patient self-paid' : 'Recorded payment of';
        ActivityLog::record("{$who} " . money($amount) . " on bill #{$id}");
        $this->flash('success', $isSelfPay ? 'Payment successful — thank you!' : 'Payment recorded successfully.');
        $this->redirect('billing/show/' . $id);
    }

    public function delete($id)
    {
        $this->requireRole(['admin']);
        $this->billModel->delete((int) $id);
        ActivityLog::record("Deleted bill #{$id}");
        $this->flash('success', 'Bill deleted.');
        $this->redirect('billing');
    }
}
