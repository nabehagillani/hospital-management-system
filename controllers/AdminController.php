<?php
class AdminController extends Controller
{
    private User $userModel;
    private Doctor $doctorModel;
    private Patient $patientModel;
    private Appointment $appointmentModel;
    private Bill $billModel;

    public function __construct()
    {
        $this->requireRole(['admin']);
        $this->userModel = new User();
        $this->doctorModel = new Doctor();
        $this->patientModel = new Patient();
        $this->appointmentModel = new Appointment();
        $this->billModel = new Bill();
    }

    public function dashboard()
    {
        $medicineModel = new Medicine();
        $wardModel = new Ward();
        $bedModel = new Bed();

        $stats = [
            'patients'    => $this->patientModel->count(),
            'doctors'     => $this->doctorModel->count(),
            'receptionists' => $this->userModel->count(['role' => 'receptionist']),
            'appointments_today' => $this->appointmentModel->todayCount(),
            'revenue'     => $this->billModel->totalRevenue(),
            'low_stock'   => count($medicineModel->lowStock()),
        ];

        $beds = $bedModel->allWithWard();
        $stats['beds_total'] = count($beds);
        $stats['beds_occupied'] = count(array_filter($beds, fn($b) => $b['status'] === 'occupied'));

        $appointmentTrend = $this->appointmentModel->last7DaysStats();
        $revenueTrend = $this->billModel->revenueLast7Days();
        $recentAppointments = array_slice($this->appointmentModel->allDetailed(), 0, 6);
        $recentActivity = (new ActivityLog())->recent(8);

        $this->view('admin.dashboard', compact(
            'stats', 'appointmentTrend', 'revenueTrend', 'recentAppointments', 'recentActivity'
        ));
    }

    // ---------------------------------------------------------
    // DOCTORS
    // ---------------------------------------------------------
    public function doctors()
    {
        $doctors = $this->doctorModel->allWithUser();
        $this->view('admin.doctors.index', compact('doctors'));
    }

    public function doctorsCreate()
    {
        $this->view('admin.doctors.form', ['doctor' => null]);
    }

    public function doctorsStore()
    {
        verify_csrf();
        $this->saveDoctor(null);
    }

    public function doctorsEdit($id)
    {
        $doctor = $this->doctorModel->findWithUser((int) $id);
        if (!$doctor) { $this->flash('error', 'Doctor not found.'); $this->redirect('admin/doctors'); }
        $this->view('admin.doctors.form', compact('doctor'));
    }

    public function doctorsUpdate($id)
    {
        verify_csrf();
        $this->saveDoctor((int) $id);
    }

    private function saveDoctor(?int $doctorId): void
    {
        $name = trim($this->input('name'));
        $email = trim($this->input('email'));
        $phone = trim($this->input('phone'));
        $specialization = trim($this->input('specialization'));
        $qualification = trim($this->input('qualification'));
        $experience = (int) $this->input('experience_years', 0);
        $fee = (float) $this->input('consultation_fee', 0);
        $doctorShare = (float) $this->input('doctor_share_percent', 70);
        $doctorShare = max(0, min(100, $doctorShare)); // clamp 0–100
        $days = trim($this->input('available_days'));
        $time = trim($this->input('available_time'));
        $room = trim($this->input('room_no'));
        $password = $this->input('password');

        if (!$name || !$email || !$specialization) {
            $this->flash('error', 'Name, email and specialization are required.');
            $this->back();
        }

        if ($doctorId === null) {
            if ($this->userModel->emailExists($email)) {
                $this->flash('error', 'This email is already registered.');
                $this->back();
            }
            $userId = $this->userModel->createWithHashedPassword([
                'name' => $name, 'email' => $email,
                'password' => $password ?: 'Doctor@123',
                'role' => 'doctor', 'phone' => $phone,
            ]);
            $this->doctorModel->create([
                'user_id' => $userId, 'specialization' => $specialization,
                'qualification' => $qualification, 'experience_years' => $experience,
                'consultation_fee' => $fee, 'doctor_share_percent' => $doctorShare,
                'available_days' => $days,
                'available_time' => $time, 'room_no' => $room,
            ]);
            ActivityLog::record("Added new doctor: {$name}");
            $this->flash('success', 'Doctor added successfully.');
        } else {
            $doctor = $this->doctorModel->find($doctorId);
            if (!$doctor) { $this->flash('error', 'Doctor not found.'); $this->redirect('admin/doctors'); }

            $this->userModel->update($doctor['user_id'], [
                'name' => $name, 'email' => $email, 'phone' => $phone,
            ]);
            if ($password) {
                $this->userModel->updatePassword($doctor['user_id'], $password);
            }
            $this->doctorModel->update($doctorId, [
                'specialization' => $specialization, 'qualification' => $qualification,
                'experience_years' => $experience, 'consultation_fee' => $fee,
                'doctor_share_percent' => $doctorShare,
                'available_days' => $days, 'available_time' => $time, 'room_no' => $room,
            ]);
            ActivityLog::record("Updated doctor: {$name}");
            $this->flash('success', 'Doctor updated successfully.');
        }

        $this->redirect('admin/doctors');
    }

    public function doctorsDelete($id)
    {
        $doctor = $this->doctorModel->find((int) $id);
        if ($doctor) {
            $this->userModel->delete($doctor['user_id']); // cascades to doctors row
            ActivityLog::record('Removed a doctor record');
            $this->flash('success', 'Doctor removed.');
        }
        $this->redirect('admin/doctors');
    }

    // ---------------------------------------------------------
    // RECEPTIONISTS
    // ---------------------------------------------------------
    public function receptionists()
    {
        $receptionists = $this->userModel->byRole('receptionist');
        $this->view('admin.receptionists.index', compact('receptionists'));
    }

    public function receptionistsCreate()
    {
        $this->view('admin.receptionists.form', ['staff' => null]);
    }

    public function receptionistsStore()
    {
        verify_csrf();
        $this->saveReceptionist(null);
    }

    public function receptionistsEdit($id)
    {
        $staff = $this->userModel->find((int) $id);
        if (!$staff) { $this->flash('error', 'Staff member not found.'); $this->redirect('admin/receptionists'); }
        $this->view('admin.receptionists.form', compact('staff'));
    }

    public function receptionistsUpdate($id)
    {
        verify_csrf();
        $this->saveReceptionist((int) $id);
    }

    private function saveReceptionist(?int $userId): void
    {
        $name = trim($this->input('name'));
        $email = trim($this->input('email'));
        $phone = trim($this->input('phone'));
        $password = $this->input('password');

        if (!$name || !$email) {
            $this->flash('error', 'Name and email are required.');
            $this->back();
        }

        if ($userId === null) {
            if ($this->userModel->emailExists($email)) {
                $this->flash('error', 'This email is already registered.');
                $this->back();
            }
            $this->userModel->createWithHashedPassword([
                'name' => $name, 'email' => $email,
                'password' => $password ?: 'Reception@123',
                'role' => 'receptionist', 'phone' => $phone,
            ]);
            ActivityLog::record("Added receptionist: {$name}");
            $this->flash('success', 'Receptionist added successfully.');
        } else {
            $this->userModel->update($userId, ['name' => $name, 'email' => $email, 'phone' => $phone]);
            if ($password) $this->userModel->updatePassword($userId, $password);
            ActivityLog::record("Updated receptionist: {$name}");
            $this->flash('success', 'Receptionist updated successfully.');
        }

        $this->redirect('admin/receptionists');
    }

    public function receptionistsDelete($id)
    {
        $this->userModel->delete((int) $id);
        ActivityLog::record('Removed a receptionist');
        $this->flash('success', 'Receptionist removed.');
        $this->redirect('admin/receptionists');
    }

    // ---------------------------------------------------------
    // STAFF (nurses & support workers — ward boys, lab techs, etc.)
    // ---------------------------------------------------------
    public function staff()
    {
        $staffMembers = $this->userModel->byRoles(['nurse', 'staff']);
        $this->view('admin.staff.index', compact('staffMembers'));
    }

    public function staffCreate()
    {
        $this->view('admin.staff.form', ['member' => null]);
    }

    public function staffStore()
    {
        verify_csrf();
        $this->saveStaff(null);
    }

    public function staffEdit($id)
    {
        $member = $this->userModel->find((int) $id);
        if (!$member) { $this->flash('error', 'Staff member not found.'); $this->redirect('admin/staff'); }
        $this->view('admin.staff.form', ['member' => $member]);
    }

    public function staffUpdate($id)
    {
        verify_csrf();
        $this->saveStaff((int) $id);
    }

    private function saveStaff(?int $userId): void
    {
        $name = trim($this->input('name'));
        $email = trim($this->input('email'));
        $phone = trim($this->input('phone'));
        $role = $this->input('role', 'staff');
        $designation = trim($this->input('designation'));
        $department = trim($this->input('department'));
        $shift = $this->input('shift') ?: null;
        $salary = $this->input('salary') !== '' ? (float) $this->input('salary', 0) : null;
        $duties = trim($this->input('duties'));
        $joiningDate = $this->input('joining_date') ?: null;
        $password = $this->input('password');

        if (!in_array($role, ['nurse', 'staff'], true)) {
            $role = 'staff';
        }
        if (!in_array($shift, ['day', 'night', 'morning', 'evening'], true)) {
            $shift = null;
        }

        if (!$name || !$email) {
            $this->flash('error', 'Name and email are required.');
            $this->back();
        }

        $fields = [
            'name' => $name, 'email' => $email, 'phone' => $phone,
            'role' => $role, 'designation' => $designation, 'department' => $department,
            'shift' => $shift, 'salary' => $salary, 'duties' => $duties ?: null, 'joining_date' => $joiningDate,
        ];

        if ($userId === null) {
            if ($this->userModel->emailExists($email)) {
                $this->flash('error', 'This email is already registered.');
                $this->back();
            }
            $fields['password'] = $password ?: 'Staff@123';
            $this->userModel->createWithHashedPassword($fields);
            ActivityLog::record("Added {$role}: {$name}");
            $this->flash('success', 'Staff member added successfully.');
        } else {
            $this->userModel->update($userId, $fields);
            if ($password) $this->userModel->updatePassword($userId, $password);
            ActivityLog::record("Updated staff member: {$name}");
            $this->flash('success', 'Staff member updated successfully.');
        }

        $this->redirect('admin/staff');
    }

    public function staffDelete($id)
    {
        $this->userModel->delete((int) $id);
        ActivityLog::record('Removed a staff member');
        $this->flash('success', 'Staff member removed.');
        $this->redirect('admin/staff');
    }

    // ---------------------------------------------------------
    // ATTENDANCE (nurse & support staff)
    // ---------------------------------------------------------
    public function staffAttendance()
    {
        $date = $this->input('date') ?: date('Y-m-d');
        $attendanceModel = new Attendance();
        $records = $attendanceModel->forDate($date);
        $staffMembers = $this->userModel->byRoles(['nurse', 'staff']);

        // Fold in anyone with no record for the day, marked as "not checked in yet".
        $recordedIds = array_column($records, 'user_id');
        $missing = array_filter($staffMembers, fn($s) => !in_array($s['id'], $recordedIds));

        $this->view('admin.staff.attendance', compact('records', 'missing', 'date'));
    }

    // ---------------------------------------------------------
    // SALARY (nurse & support staff payroll)
    // ---------------------------------------------------------
    public function staffSalary()
    {
        $staffMembers = $this->userModel->byRoles(['nurse', 'staff']);
        $salaryModel = new SalaryPayment();
        $currentMonth = date('Y-m');

        foreach ($staffMembers as &$s) {
            $s['paid_this_month'] = $salaryModel->isPaidForMonth($s['id'], $currentMonth);
        }
        unset($s);

        $recentPayments = array_slice($salaryModel->allDetailed(), 0, 15);
        $this->view('admin.staff.salary', compact('staffMembers', 'currentMonth', 'recentPayments'));
    }

    public function salaryPayoutStore()
    {
        verify_csrf();
        $userId = (int) $this->input('user_id');
        $amount = (float) $this->input('amount', 0);
        $month = $this->input('salary_month') ?: date('Y-m');
        $method = $this->input('payout_method', 'cash');
        $note = trim($this->input('note'));
        $paidAt = $this->input('paid_at') ?: date('Y-m-d');

        if (!$userId || $amount <= 0) {
            $this->flash('error', 'Please select a staff member and enter a valid amount.');
            $this->redirect('admin/staffSalary');
        }

        $salaryModel = new SalaryPayment();
        if ($salaryModel->isPaidForMonth($userId, $month)) {
            $this->flash('error', 'Salary for this month has already been recorded for this staff member.');
            $this->redirect('admin/staffSalary');
        }

        $salaryModel->create([
            'user_id' => $userId, 'amount' => $amount, 'salary_month' => $month,
            'payout_method' => $method, 'note' => $note ?: null,
            'recorded_by' => Auth::id(), 'paid_at' => $paidAt,
        ]);

        $staffMember = $this->userModel->find($userId);
        ActivityLog::record("Recorded salary payment of " . money($amount) . " to " . ($staffMember['name'] ?? '#' . $userId) . " for {$month}");
        $this->flash('success', 'Salary payment recorded successfully.');
        $this->redirect('admin/staffSalary');
    }

    // ---------------------------------------------------------
    // DOCTOR EARNINGS (fee-split report)
    // ---------------------------------------------------------
    public function doctorEarnings()
    {
        $earnings = $this->doctorModel->earningsReport();
        $payoutModel = new DoctorPayout();
        $recentPayouts = array_slice($payoutModel->allDetailed(), 0, 15);
        $this->view('admin.doctor_earnings', compact('earnings', 'recentPayouts'));
    }

    public function doctorPayoutStore()
    {
        verify_csrf();
        $doctorId = (int) $this->input('doctor_id');
        $amount = (float) $this->input('amount', 0);
        $method = $this->input('payout_method', 'cash');
        $note = trim($this->input('note'));
        $paidAt = $this->input('paid_at') ?: date('Y-m-d');

        if (!$doctorId || $amount <= 0) {
            $this->flash('error', 'Please select a doctor and enter a valid amount.');
            $this->redirect('admin/doctorEarnings');
        }

        $payoutModel = new DoctorPayout();
        $payoutModel->create([
            'doctor_id' => $doctorId,
            'amount' => $amount,
            'payout_method' => $method,
            'note' => $note ?: null,
            'recorded_by' => Auth::id(),
            'paid_at' => $paidAt,
        ]);

        $doctor = $this->doctorModel->findWithUser($doctorId);
        ActivityLog::record("Recorded payout of " . money($amount) . " to Dr. " . ($doctor['name'] ?? '#' . $doctorId));
        $this->flash('success', 'Payout recorded successfully.');
        $this->redirect('admin/doctorEarnings');
    }

    // ---------------------------------------------------------
    // REPORTS
    // ---------------------------------------------------------
    public function reports()
    {
        $appointmentTrend = $this->appointmentModel->last7DaysStats();
        $revenueTrend = $this->billModel->revenueLast7Days();
        $bills = $this->billModel->allDetailed();
        $totalRevenue = $this->billModel->totalRevenue();
        $doctors = $this->doctorModel->allWithUser();

        $this->view('admin.reports', compact('appointmentTrend', 'revenueTrend', 'bills', 'totalRevenue', 'doctors'));
    }
}
