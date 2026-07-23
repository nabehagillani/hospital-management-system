<?php
class WardController extends Controller
{
    private Ward $wardModel;
    private Bed $bedModel;
    private Admission $admissionModel;

    public function __construct()
    {
        $this->requireRole(['admin', 'receptionist', 'nurse', 'doctor']);
        $this->wardModel = new Ward();
        $this->bedModel = new Bed();
        $this->admissionModel = new Admission();
    }

    public function index()
    {
        $wards = $this->wardModel->withBedCounts();
        $beds = $this->bedModel->allWithWard();
        $admissions = $this->admissionModel->activeDetailed();
        $pendingRequests = (new AdmissionRequest())->pending();
        $this->view('ward.index', compact('wards', 'beds', 'admissions', 'pendingRequests'));
    }

    public function storeWard()
    {
        $this->requireRole(['admin']);
        verify_csrf();
        $name = trim($this->input('name'));
        $type = $this->input('type', 'general');
        $charge = (float) $this->input('charge_per_day', 0);
        $bedCount = (int) $this->input('bed_count', 0);

        if (!$name || $bedCount < 1) {
            $this->flash('error', 'Ward name and at least 1 bed are required.');
            $this->back();
        }

        $wardId = $this->wardModel->create([
            'name' => $name, 'type' => $type, 'charge_per_day' => $charge, 'total_beds' => $bedCount,
        ]);

        for ($i = 1; $i <= $bedCount; $i++) {
            $this->bedModel->create([
                'ward_id' => $wardId,
                'bed_number' => strtoupper(substr($type, 0, 1)) . '-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'status' => 'available',
            ]);
        }

        ActivityLog::record("Created ward: {$name} with {$bedCount} beds");
        $this->flash('success', 'Ward and beds created successfully.');
        $this->redirect('ward');
    }

    public function admit()
    {
        $this->requireRole(['admin', 'receptionist', 'nurse']);
        verify_csrf();
        $patientId = (int) $this->input('patient_id');
        $bedId = (int) $this->input('bed_id');
        $doctorId = $this->input('doctor_id') ?: null;

        $bed = $this->bedModel->find($bedId);
        if (!$bed || $bed['status'] !== 'available') {
            $this->flash('error', 'Selected bed is not available.');
            $this->back();
        }

        $this->admissionModel->create([
            'patient_id' => $patientId, 'bed_id' => $bedId, 'doctor_id' => $doctorId,
            'admit_date' => date('Y-m-d H:i:s'), 'status' => 'admitted',
        ]);
        $this->bedModel->update($bedId, ['status' => 'occupied']);

        ActivityLog::record("Admitted patient #{$patientId} to bed #{$bedId}");
        $this->flash('success', 'Patient admitted successfully.');
        $this->redirect('ward');
    }

    public function discharge($admissionId)
    {
        $this->requireRole(['admin', 'receptionist', 'nurse']);
        verify_csrf();
        $admission = $this->admissionModel->find((int) $admissionId);
        if (!$admission) { $this->back(); }

        $this->admissionModel->update((int) $admissionId, [
            'discharge_date' => date('Y-m-d H:i:s'), 'status' => 'discharged',
        ]);
        $this->bedModel->update($admission['bed_id'], ['status' => 'available']);

        ActivityLog::record("Discharged admission #{$admissionId}");
        $this->flash('success', 'Patient discharged successfully.');
        $this->redirect('ward');
    }

    public function availableBeds()
    {
        $wardId = (int) $this->input('ward_id');
        $beds = $this->bedModel->availableForWard($wardId);
        $this->json(['beds' => $beds]);
    }

    // ---------------------------------------------------------
    // ADMISSION / DISCHARGE REQUESTS  (doctor requests, staff approves)
    // ---------------------------------------------------------
    public function requestAdmission()
    {
        $this->requireRole(['doctor']);
        verify_csrf();

        $doctor = (new Doctor())->findByUserId(Auth::id());
        $patientId = (int) $this->input('patient_id');
        $type = $this->input('request_type', 'admit');
        $reason = trim($this->input('reason'));

        if (!$patientId || !$doctor) {
            $this->flash('error', 'Please select a patient.');
            $this->back();
        }

        (new AdmissionRequest())->create([
            'patient_id' => $patientId, 'doctor_id' => $doctor['id'],
            'request_type' => in_array($type, ['admit', 'discharge'], true) ? $type : 'admit',
            'reason' => $reason ?: null,
        ]);

        ActivityLog::record("Requested {$type} for patient #{$patientId}");
        $this->flash('success', 'Request submitted — ward staff will process it shortly.');
        $this->back();
    }

    public function requestResolve($id)
    {
        $this->requireRole(['admin', 'receptionist', 'nurse']);
        verify_csrf();

        $requestModel = new AdmissionRequest();
        $request = $requestModel->find((int) $id);
        if (!$request) { $this->redirect('ward'); }

        $decision = $this->input('decision', 'approved');
        $requestModel->resolve((int) $id, $decision, Auth::id());

        if ($decision === 'approved' && $request['request_type'] === 'discharge') {
            $activeAdmission = null;
            foreach ($this->admissionModel->activeDetailed() as $a) {
                if ($a['patient_id'] == $request['patient_id']) { $activeAdmission = $a; break; }
            }
            if ($activeAdmission) {
                $this->admissionModel->update($activeAdmission['id'], ['discharge_date' => date('Y-m-d H:i:s'), 'status' => 'discharged']);
                $this->bedModel->update($activeAdmission['bed_id'], ['status' => 'available']);
            }
        }
        // Approved admit-requests still need a specific bed choice, so staff completes
        // that via the normal "Admit Patient" modal — this just clears the request queue.

        ActivityLog::record("Resolved admission request #{$id} as {$decision}");
        $this->flash('success', 'Request ' . $decision . '.');
        $this->redirect('ward');
    }
}
