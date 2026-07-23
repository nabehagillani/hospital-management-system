<?php
class PatientPortalController extends Controller
{
    private Patient $patientModel;
    private array $patient;

    public function __construct()
    {
        $this->requireRole(['patient']);
        $this->patientModel = new Patient();
        $this->patient = $this->patientModel->findByUserId(Auth::id());
    }

    public function dashboard()
    {
        $appointmentModel = new Appointment();
        $billModel = new Bill();
        $labModel = new LabReport();

        $appointments = $appointmentModel->forPatient($this->patient['id']);
        $bills = $billModel->forPatient($this->patient['id']);
        $labReports = $labModel->forPatient($this->patient['id']);

        $stats = [
            'upcoming' => count(array_filter($appointments, fn($a) => in_array($a['status'], ['pending', 'confirmed'], true))),
            'completed' => count(array_filter($appointments, fn($a) => $a['status'] === 'completed')),
            'unpaid_bills' => count(array_filter($bills, fn($b) => $b['status'] !== 'paid')),
            'lab_reports' => count($labReports),
        ];

        $this->view('patient.dashboard', [
            'patient' => $this->patient, 'stats' => $stats,
            'recentAppointments' => array_slice($appointments, 0, 5),
        ]);
    }

    public function book()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $appointmentModel = new Appointment();
            $doctorId = (int) $this->input('doctor_id');
            $date = $this->input('appointment_date');
            $time = $this->input('appointment_time');

            if ($appointmentModel->isSlotTaken($doctorId, $date, $time)) {
                $this->flash('error', 'This time slot is already booked. Please choose another.');
                $this->back();
            }

            $token = (new DoctorQueue())->nextBookingToken($doctorId, $date);

            $appointmentModel->create([
                'patient_id' => $this->patient['id'], 'doctor_id' => $doctorId,
                'appointment_date' => $date, 'appointment_time' => $time,
                'token_number' => $token,
                'reason' => trim($this->input('reason')),
                'status' => 'pending', 'created_by' => Auth::id(),
            ]);

            ActivityLog::record('Patient booked a new appointment');
            $this->flash('success', "Appointment request sent! Your token number is #{$token}.");
            $this->redirect('patientPortal/appointments');
        }

        $doctors = (new Doctor())->allWithUser();
        $this->view('patient.book', compact('doctors'));
    }

    public function appointments()
    {
        $appointments = (new Appointment())->forPatient($this->patient['id']);
        $this->view('patient.appointments', compact('appointments'));
    }

    public function queueStatus()
    {
        $appointmentModel = new Appointment();
        $queueModel = new DoctorQueue();
        $today = date('Y-m-d');

        $todaysAppointments = array_filter(
            $appointmentModel->forPatient($this->patient['id']),
            fn($a) => $a['appointment_date'] === $today && $a['status'] !== 'cancelled'
        );

        foreach ($todaysAppointments as &$a) {
            $a['current_token'] = $queueModel->currentToken($a['doctor_id'], $today);
            $a['people_ahead'] = max(0, ($a['token_number'] ?? 0) - $a['current_token'] - 1);
        }
        unset($a);

        $this->view('patient.queue_status', ['todaysAppointments' => $todaysAppointments]);
    }

    public function bills()
    {
        $bills = (new Bill())->forPatient($this->patient['id']);
        $this->view('patient.bills', compact('bills'));
    }

    public function prescriptions()
    {
        $prescriptions = (new Prescription())->forPatient($this->patient['id']);
        $this->view('patient.prescriptions', compact('prescriptions'));
    }

    public function labReports()
    {
        $labReports = (new LabReport())->forPatient($this->patient['id']);
        $this->view('patient.lab_reports', compact('labReports'));
    }

    public function profile()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $data = [
                'name' => trim($this->input('name')),
                'phone' => trim($this->input('phone')),
                'address' => trim($this->input('address')),
                'blood_group' => trim($this->input('blood_group')),
                'allergies' => trim($this->input('allergies')),
            ];
            $this->patientModel->update($this->patient['id'], $data);
            (new User())->update(Auth::id(), ['name' => $data['name'], 'phone' => $data['phone']]);
            $_SESSION['user']['name'] = $data['name'];
            $this->flash('success', 'Profile updated successfully.');
            $this->redirect('patientPortal/profile');
        }

        $this->view('patient.profile', ['patient' => $this->patientModel->find($this->patient['id'])]);
    }
}
