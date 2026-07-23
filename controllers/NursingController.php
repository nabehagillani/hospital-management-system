<?php
class NursingController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin', 'receptionist', 'doctor', 'nurse', 'staff']);
    }

    // ---------------------------------------------------------
    // WARD-WISE IN-PATIENT LIST
    // ---------------------------------------------------------
    public function inpatients()
    {
        $admissions = (new Admission())->activeDetailed();

        // Group by ward for a ward-wise view.
        $byWard = [];
        foreach ($admissions as $a) {
            $byWard[$a['ward_name']][] = $a;
        }

        $this->view('nursing.inpatients', compact('byWard', 'admissions'));
    }

    // ---------------------------------------------------------
    // PATIENT VITALS
    // ---------------------------------------------------------
    public function vitals($patientId)
    {
        $patient = (new Patient())->find((int) $patientId);
        if (!$patient) { $this->flash('error', 'Patient not found.'); $this->redirect('nursing/inpatients'); }

        $vitalModel = new PatientVital();
        $history = $vitalModel->forPatient((int) $patientId);

        $this->view('nursing.vitals', compact('patient', 'history'));
    }

    public function vitalsStore($patientId)
    {
        $this->requireRole(['admin', 'nurse', 'staff']);
        verify_csrf();

        $vitalModel = new PatientVital();
        $vitalModel->create([
            'patient_id' => (int) $patientId,
            'recorded_by' => Auth::id(),
            'blood_pressure' => trim($this->input('blood_pressure')),
            'temperature' => $this->input('temperature') !== '' ? (float) $this->input('temperature') : null,
            'pulse_rate' => $this->input('pulse_rate') !== '' ? (int) $this->input('pulse_rate') : null,
            'oxygen_level' => $this->input('oxygen_level') !== '' ? (int) $this->input('oxygen_level') : null,
            'notes' => trim($this->input('notes')) ?: null,
        ]);

        ActivityLog::record("Recorded vitals for patient #{$patientId}");
        $this->flash('success', 'Vitals recorded successfully.');
        $this->redirect('nursing/vitals/' . $patientId);
    }

    // ---------------------------------------------------------
    // MEDICATION ADMINISTRATION RECORD (MAR)
    // ---------------------------------------------------------
    public function medication()
    {
        $date = $this->input('date') ?: date('Y-m-d');
        $scheduleModel = new MedicationSchedule();
        $schedule = $scheduleModel->forDate($date);
        $patients = (new Patient())->all('name ASC');

        $this->view('nursing.medication', compact('schedule', 'date', 'patients'));
    }

    public function medicationAdd()
    {
        verify_csrf();
        $patientId = (int) $this->input('patient_id');
        $medicineName = trim($this->input('medicine_name'));
        $dosage = trim($this->input('dosage'));
        $date = $this->input('scheduled_date') ?: date('Y-m-d');
        $time = $this->input('scheduled_time');

        if (!$patientId || !$medicineName || !$time) {
            $this->flash('error', 'Patient, medicine name, and time are required.');
            $this->back();
        }

        (new MedicationSchedule())->create([
            'patient_id' => $patientId, 'medicine_name' => $medicineName, 'dosage' => $dosage ?: null,
            'scheduled_date' => $date, 'scheduled_time' => $time,
        ]);

        ActivityLog::record("Scheduled medication '{$medicineName}' for patient #{$patientId}");
        $this->flash('success', 'Medication scheduled successfully.');
        $this->redirect('nursing/medication');
    }

    public function medicationGiven($id)
    {
        $this->requireRole(['admin', 'nurse', 'staff']);
        verify_csrf();
        (new MedicationSchedule())->markGiven((int) $id, Auth::id());
        ActivityLog::record("Marked medication #{$id} as given");
        $this->flash('success', 'Marked as given.');
        $this->back();
    }

    public function medicationMissed($id)
    {
        $this->requireRole(['admin', 'nurse', 'staff']);
        verify_csrf();
        (new MedicationSchedule())->markMissed((int) $id);
        $this->flash('success', 'Marked as missed.');
        $this->back();
    }

    // ---------------------------------------------------------
    // DOCTOR NOTES & ORDERS
    // ---------------------------------------------------------
    public function notes()
    {
        $notes = (new DoctorNote())->recentAll(30);
        $patients = (new Patient())->all('name ASC');
        $this->view('nursing.notes', compact('notes', 'patients'));
    }

    public function notesStore()
    {
        $this->requireRole(['admin', 'doctor']);
        verify_csrf();

        $doctor = Auth::role() === 'doctor' ? (new Doctor())->findByUserId(Auth::id()) : null;
        $doctorId = $doctor['id'] ?? (int) $this->input('doctor_id');
        $patientId = (int) $this->input('patient_id');
        $note = trim($this->input('note'));
        $type = $this->input('order_type', 'general');

        if (!$patientId || !$note || !$doctorId) {
            $this->flash('error', 'Please select a patient and write a note.');
            $this->back();
        }

        (new DoctorNote())->create([
            'patient_id' => $patientId, 'doctor_id' => $doctorId,
            'order_type' => in_array($type, ['general','test','procedure','medication','diet'], true) ? $type : 'general',
            'note' => $note,
        ]);

        ActivityLog::record("Doctor note added for patient #{$patientId}");
        $this->flash('success', 'Note/order added successfully.');
        $this->redirect('nursing/notes');
    }

    // ---------------------------------------------------------
    // SHIFT HANDOVER
    // ---------------------------------------------------------
    public function handover()
    {
        $notes = (new ShiftHandover())->recent(30);
        $wards = (new Ward())->all('name ASC');
        $this->view('nursing.handover', compact('notes', 'wards'));
    }

    public function handoverStore()
    {
        $this->requireRole(['admin', 'nurse', 'staff']);
        verify_csrf();

        $note = trim($this->input('note'));
        if (!$note) {
            $this->flash('error', 'Please write a handover note.');
            $this->back();
        }

        (new ShiftHandover())->create([
            'user_id' => Auth::id(),
            'ward_id' => $this->input('ward_id') ?: null,
            'shift' => $this->input('shift') ?: null,
            'note' => $note,
        ]);

        ActivityLog::record('Left a shift handover note');
        $this->flash('success', 'Handover note saved.');
        $this->redirect('nursing/handover');
    }
}
