<?php
class PatientController extends Controller
{
    private Patient $patientModel;

    public function __construct()
    {
        $this->requireRole(['admin', 'receptionist', 'doctor', 'nurse']);
        $this->patientModel = new Patient();
    }

    public function index()
    {
        $term = trim($this->input('q', ''));
        $patients = $term ? $this->patientModel->search($term) : $this->patientModel->all('name ASC');
        $this->view('patients.index', compact('patients', 'term'));
    }

    public function create()
    {
        $this->requireRole(['admin', 'receptionist']);
        $this->view('patients.form', ['patient' => null]);
    }

    public function store()
    {
        $this->requireRole(['admin', 'receptionist']);
        verify_csrf();

        $data = $this->collect();
        if (!$data['name']) {
            $this->flash('error', 'Patient name is required.');
            $this->back();
        }

        $this->patientModel->create($data);
        ActivityLog::record("Registered new patient: {$data['name']}");
        $this->flash('success', 'Patient registered successfully.');
        $this->redirect('patient');
    }

    public function show($id)
    {
        $patient = $this->patientModel->find((int) $id);
        if (!$patient) { $this->flash('error', 'Patient not found.'); $this->redirect('patient'); }

        $appointments = (new Appointment())->forPatient((int) $id);
        $bills = (new Bill())->forPatient((int) $id);
        $prescriptions = (new Prescription())->forPatient((int) $id);
        $labReports = (new LabReport())->forPatient((int) $id);

        $this->view('patients.show', compact('patient', 'appointments', 'bills', 'prescriptions', 'labReports'));
    }

    public function edit($id)
    {
        $this->requireRole(['admin', 'receptionist']);
        $patient = $this->patientModel->find((int) $id);
        if (!$patient) { $this->flash('error', 'Patient not found.'); $this->redirect('patient'); }
        $this->view('patients.form', compact('patient'));
    }

    public function update($id)
    {
        $this->requireRole(['admin', 'receptionist']);
        verify_csrf();
        $data = $this->collect();
        $this->patientModel->update((int) $id, $data);
        ActivityLog::record("Updated patient record #{$id}");
        $this->flash('success', 'Patient record updated.');
        $this->redirect('patient');
    }

    public function delete($id)
    {
        $this->requireRole(['admin']);
        $this->patientModel->delete((int) $id);
        ActivityLog::record("Deleted patient record #{$id}");
        $this->flash('success', 'Patient record deleted.');
        $this->redirect('patient');
    }

    private function collect(): array
    {
        return [
            'name'          => trim($this->input('name')),
            'gender'        => $this->input('gender', 'male'),
            'dob'           => $this->input('dob') ?: null,
            'blood_group'   => trim($this->input('blood_group')),
            'phone'         => trim($this->input('phone')),
            'email'         => trim($this->input('email')),
            'address'       => trim($this->input('address')),
            'guardian_name' => trim($this->input('guardian_name')),
            'blood_pressure'=> trim($this->input('blood_pressure')),
            'allergies'     => trim($this->input('allergies')),
        ];
    }
}
