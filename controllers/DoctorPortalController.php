<?php
class DoctorPortalController extends Controller
{
    private Doctor $doctorModel;
    private Appointment $appointmentModel;
    private array $doctor;

    public function __construct()
    {
        $this->requireRole(['doctor']);
        $this->doctorModel = new Doctor();
        $this->appointmentModel = new Appointment();
        $this->doctor = $this->doctorModel->findByUserId(Auth::id());
    }

    public function dashboard()
    {
        $todayAppointments = $this->appointmentModel->todayForDoctor($this->doctor['id']);
        $allAppointments = $this->appointmentModel->forDoctor($this->doctor['id']);

        $stats = [
            'today'     => count($todayAppointments),
            'total'     => count($allAppointments),
            'completed' => count(array_filter($allAppointments, fn($a) => $a['status'] === 'completed')),
            'pending'   => count(array_filter($allAppointments, fn($a) => in_array($a['status'], ['pending', 'confirmed'], true))),
        ];

        $this->view('doctor.dashboard', [
            'doctor' => $this->doctor,
            'todayAppointments' => $todayAppointments,
            'stats' => $stats,
        ]);
    }

    public function patients()
    {
        // Distinct patients this doctor has ever seen.
        $appointments = $this->appointmentModel->forDoctor($this->doctor['id']);
        $seen = [];
        foreach ($appointments as $a) {
            $seen[$a['patient_id']] = $a;
        }
        $this->view('doctor.patients', ['patients' => array_values($seen)]);
    }

    public function profile()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $userModel = new User();
            $userModel->update(Auth::id(), [
                'name' => trim($this->input('name')),
                'phone' => trim($this->input('phone')),
            ]);
            $this->doctorModel->update($this->doctor['id'], [
                'qualification' => trim($this->input('qualification')),
                'available_days' => trim($this->input('available_days')),
                'available_time' => trim($this->input('available_time')),
                'consultation_fee' => (float) $this->input('consultation_fee', 0),
            ]);
            $_SESSION['user']['name'] = trim($this->input('name'));
            $this->flash('success', 'Profile updated successfully.');
            $this->redirect('doctorPortal/profile');
        }

        $doctor = $this->doctorModel->findWithUser($this->doctor['id']);
        $this->view('doctor.profile', compact('doctor'));
    }
}
