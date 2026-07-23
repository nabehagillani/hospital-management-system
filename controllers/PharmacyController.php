<?php
class PharmacyController extends Controller
{
    private Medicine $medicineModel;

    public function __construct()
    {
        $this->requireRole(['admin', 'receptionist']);
        $this->medicineModel = new Medicine();
    }

    public function index()
    {
        $term = trim($this->input('q', ''));
        $medicines = $term ? $this->medicineModel->search($term) : $this->medicineModel->all('name ASC');
        $lowStock = $this->medicineModel->lowStock();
        $this->view('pharmacy.index', compact('medicines', 'term', 'lowStock'));
    }

    public function create()
    {
        $this->view('pharmacy.form', ['medicine' => null]);
    }

    public function store()
    {
        verify_csrf();
        $data = $this->collect();
        if (!$data['name']) { $this->flash('error', 'Medicine name is required.'); $this->back(); }

        $this->medicineModel->create($data);
        ActivityLog::record("Added medicine: {$data['name']}");
        $this->flash('success', 'Medicine added to inventory.');
        $this->redirect('pharmacy');
    }

    public function edit($id)
    {
        $medicine = $this->medicineModel->find((int) $id);
        if (!$medicine) { $this->flash('error', 'Medicine not found.'); $this->redirect('pharmacy'); }
        $this->view('pharmacy.form', compact('medicine'));
    }

    public function update($id)
    {
        verify_csrf();
        $this->medicineModel->update((int) $id, $this->collect());
        ActivityLog::record("Updated medicine #{$id}");
        $this->flash('success', 'Medicine updated.');
        $this->redirect('pharmacy');
    }

    public function delete($id)
    {
        $this->medicineModel->delete((int) $id);
        ActivityLog::record("Removed medicine #{$id}");
        $this->flash('success', 'Medicine removed.');
        $this->redirect('pharmacy');
    }

    public function stockIn($id)
    {
        verify_csrf();
        $qty = (int) $this->input('quantity', 0);
        if ($qty > 0) {
            $this->medicineModel->adjustStock((int) $id, $qty);
            ActivityLog::record("Stocked in {$qty} units for medicine #{$id}");
            $this->flash('success', 'Stock updated.');
        }
        $this->redirect('pharmacy');
    }

    private function collect(): array
    {
        return [
            'name'          => trim($this->input('name')),
            'category'      => trim($this->input('category')),
            'manufacturer'  => trim($this->input('manufacturer')),
            'unit_price'    => (float) $this->input('unit_price', 0),
            'quantity'      => (int) $this->input('quantity', 0),
            'reorder_level' => (int) $this->input('reorder_level', 10),
            'expiry_date'   => $this->input('expiry_date') ?: null,
        ];
    }
}
