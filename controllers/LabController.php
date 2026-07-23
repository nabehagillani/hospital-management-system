<?php
class LabController extends Controller
{
    private LabTest $testModel;
    private LabReport $reportModel;

    public function __construct()
    {
        $this->requireRole(['admin', 'receptionist', 'doctor', 'nurse', 'staff']);
        $this->testModel = new LabTest();
        $this->reportModel = new LabReport();
    }

    public function index()
    {
        $reports = $this->reportModel->allDetailed();
        $tests = $this->testModel->all('name ASC');
        $this->view('lab.index', compact('reports', 'tests'));
    }

    public function storeTest()
    {
        $this->requireRole(['admin']);
        verify_csrf();
        $name = trim($this->input('name'));
        $price = (float) $this->input('price', 0);
        if ($name) {
            $this->testModel->create(['name' => $name, 'price' => $price]);
            ActivityLog::record("Added lab test: {$name}");
            $this->flash('success', 'Lab test added.');
        }
        $this->redirect('lab');
    }

    public function order()
    {
        $this->requireRole(['admin', 'receptionist', 'doctor', 'nurse']);
        $patients = (new Patient())->all('name ASC');
        $tests = $this->testModel->all('name ASC');
        $this->view('lab.form', compact('patients', 'tests'));
    }

    public function storeReport()
    {
        verify_csrf();
        $patientId = (int) $this->input('patient_id');
        $testId = (int) $this->input('test_id');
        $test = $this->testModel->find($testId);
        $doctorId = null;

        if (Auth::role() === 'doctor') {
            $doctorId = (new Doctor())->findByUserId(Auth::id())['id'] ?? null;
        } else {
            $doctorId = $this->input('doctor_id') ?: null;
        }

        if (!$patientId || !$test) {
            $this->flash('error', 'Please select a patient and a test.');
            $this->back();
        }

        $this->reportModel->create([
            'patient_id' => $patientId, 'doctor_id' => $doctorId,
            'test_id' => $testId, 'test_name' => $test['name'],
            'status' => 'pending',
        ]);

        ActivityLog::record("Ordered lab test '{$test['name']}' for patient #{$patientId}");
        $this->flash('success', 'Lab test ordered successfully.');
        $this->redirect('lab');
    }

    public function updateResult($id)
    {
        $this->requireRole(['admin', 'receptionist', 'staff']);
        $this->reportModel->update((int) $id, [
            'result' => $result, 'status' => 'completed', 'report_date' => date('Y-m-d'),
        ]);
        ActivityLog::record("Updated lab report #{$id} result");
        $this->flash('success', 'Report result saved.');
        $this->redirect('lab');
    }
}
