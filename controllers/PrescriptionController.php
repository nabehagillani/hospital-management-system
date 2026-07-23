<?php
class PrescriptionController extends Controller
{
    private Prescription $prescriptionModel;
    private PrescriptionItem $itemModel;

    public function __construct()
    {
        $this->requireRole(['doctor', 'admin', 'receptionist', 'patient']);
        $this->prescriptionModel = new Prescription();
        $this->itemModel = new PrescriptionItem();
    }

    public function create($appointmentId = null)
    {
        $this->requireRole(['doctor']);
        $appointment = $appointmentId ? (new Appointment())->findDetailed((int) $appointmentId) : null;
        $medicines = (new Medicine())->all('name ASC');
        $this->view('prescriptions.form', compact('appointment', 'medicines'));
    }

    public function store()
    {
        $this->requireRole(['doctor']);
        verify_csrf();

        $doctor = (new Doctor())->findByUserId(Auth::id());
        $patientId = (int) $this->input('patient_id');
        $appointmentId = $this->input('appointment_id') ?: null;
        $diagnosis = trim($this->input('diagnosis'));
        $notes = trim($this->input('notes'));

        if (!$patientId || !$doctor) {
            $this->flash('error', 'Patient is required.');
            $this->back();
        }

        $prescriptionId = $this->prescriptionModel->create([
            'appointment_id' => $appointmentId, 'patient_id' => $patientId,
            'doctor_id' => $doctor['id'], 'diagnosis' => $diagnosis, 'notes' => $notes,
        ]);

        $names = $this->input('medicine_name') ?? [];
        $dosages = $this->input('dosage') ?? [];
        $durations = $this->input('duration') ?? [];

        foreach ($names as $i => $medName) {
            if (trim($medName) === '') continue;
            $this->itemModel->create([
                'prescription_id' => $prescriptionId,
                'medicine_name' => trim($medName),
                'dosage' => trim($dosages[$i] ?? ''),
                'duration' => trim($durations[$i] ?? ''),
            ]);
        }

        if ($appointmentId) {
            (new Appointment())->update((int) $appointmentId, ['status' => 'completed']);
        }

        ActivityLog::record("Created prescription #{$prescriptionId}");
        $this->flash('success', 'Prescription saved successfully.');
        $this->redirect('doctorPortal/dashboard');
    }

    public function show($id)
    {
        $prescription = $this->prescriptionModel->findDetailed((int) $id);
        if (!$prescription) { $this->flash('error', 'Prescription not found.'); $this->back(); }

        if (Auth::role() === 'patient') {
            $patient = (new Patient())->findByUserId(Auth::id());
            if (!$patient || $patient['id'] != $prescription['patient_id']) {
                http_response_code(403);
                require ROOT_PATH . '/views/errors/403.php';
                exit;
            }
        }

        $items = $this->itemModel->forPrescription((int) $id);
        $this->view('prescriptions.show', compact('prescription', 'items'));
    }
}
