<?php
class AppointmentController extends Controller
{
    private Appointment $appointmentModel;

    public function __construct()
    {
        $this->requireRole(['admin', 'receptionist', 'doctor', 'nurse']);
        $this->appointmentModel = new Appointment();
    }

    public function index()
    {
        $appointments = Auth::role() === 'doctor'
            ? $this->appointmentModel->forDoctor((new Doctor())->findByUserId(Auth::id())['id'])
            : $this->appointmentModel->allDetailed();

        $this->view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $this->requireRole(['admin', 'receptionist']);
        $patients = (new Patient())->all('name ASC');
        $doctors = (new Doctor())->allWithUser();
        $this->view('appointments.form', ['appointment' => null, 'patients' => $patients, 'doctors' => $doctors]);
    }

    public function store()
    {
        $this->requireRole(['admin', 'receptionist']);
        verify_csrf();

        $doctorId = (int) $this->input('doctor_id');
        $patientId = (int) $this->input('patient_id');
        $date = $this->input('appointment_date');
        $time = $this->input('appointment_time');

        if (!$doctorId || !$patientId || !$date || !$time) {
            $this->flash('error', 'All fields are required.');
            $this->back();
        }

        if ($this->appointmentModel->isSlotTaken($doctorId, $date, $time)) {
            $this->flash('error', 'This time slot is already booked for the selected doctor.');
            $this->back();
        }

        $token = (new DoctorQueue())->nextBookingToken($doctorId, $date);

        $this->appointmentModel->create([
            'patient_id' => $patientId, 'doctor_id' => $doctorId,
            'appointment_date' => $date, 'appointment_time' => $time,
            'token_number' => $token,
            'reason' => trim($this->input('reason')),
            'status' => 'confirmed', 'created_by' => Auth::id(),
        ]);

        ActivityLog::record('Booked a new appointment');
        $this->flash('success', "Appointment booked successfully — token #{$token}.");
        $this->redirect('appointment');
    }

    public function updateStatus($id)
    {
        verify_csrf();
        $appointment = $this->appointmentModel->find((int) $id);
        if (!$appointment) { $this->flash('error', 'Appointment not found.'); $this->back(); }

        if (Auth::role() === 'doctor') {
            $doctor = (new Doctor())->findByUserId(Auth::id());
            if (!$doctor || $doctor['id'] != $appointment['doctor_id']) {
                $this->flash('error', 'You can only update your own appointments.');
                $this->back();
            }
        }

        $status = $this->input('status');
        if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            $this->back();
        }

        $this->appointmentModel->update((int) $id, ['status' => $status]);
        ActivityLog::record("Marked appointment #{$id} as {$status}");
        $this->flash('success', 'Appointment status updated.');
        $this->back();
    }

    public function delete($id)
    {
        $this->requireRole(['admin', 'receptionist']);
        $this->appointmentModel->delete((int) $id);
        ActivityLog::record("Deleted appointment #{$id}");
        $this->flash('success', 'Appointment deleted.');
        $this->redirect('appointment');
    }

    /** AJAX helper: returns booked time slots for a doctor on a given date. */
    public function bookedSlots()
    {
        $doctorId = (int) $this->input('doctor_id');
        $date = $this->input('date');
        $rows = (new Appointment())->where(['doctor_id' => $doctorId, 'appointment_date' => $date]);
        $times = array_column(array_filter($rows, fn($r) => $r['status'] !== 'cancelled'), 'appointment_time');
        $this->json(['booked' => $times]);
    }

    // ---------------------------------------------------------
    // LIVE QUEUE (today's token / "now serving" per doctor)
    // ---------------------------------------------------------
    public function queue()
    {
        $doctorModel = new Doctor();
        $queueModel = new DoctorQueue();
        $today = date('Y-m-d');

        $doctors = Auth::role() === 'doctor'
            ? [$doctorModel->findWithUser($doctorModel->findByUserId(Auth::id())['id'])]
            : $doctorModel->allWithUser();

        $queues = [];
        foreach ($doctors as $d) {
            if (!$d) continue;
            $todayAppointments = array_filter(
                $this->appointmentModel->forDoctor($d['id']),
                fn($a) => $a['appointment_date'] === $today && $a['status'] !== 'cancelled'
            );
            $queues[] = [
                'doctor' => $d,
                'current_token' => $queueModel->currentToken($d['id'], $today),
                'total_tokens' => count($todayAppointments),
                'appointments' => $todayAppointments,
            ];
        }

        $this->view('appointments.queue', compact('queues', 'today'));
    }

    public function callNext($doctorId)
    {
        $this->requireRole(['admin', 'receptionist', 'nurse']);
        verify_csrf();
        $next = (new DoctorQueue())->callNext((int) $doctorId);
        ActivityLog::record("Called next token (#{$next}) for doctor #{$doctorId}");
        $this->flash('success', "Now serving token #{$next}.");
        $this->redirect('appointment/queue');
    }
}
