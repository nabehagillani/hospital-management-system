<?php
class StaffPortalController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['nurse', 'staff']);
    }

    public function dashboard()
    {
        $user = Auth::user();
        $member = (new User())->find(Auth::id());
        $wardModel = new Ward();
        $admissionModel = new Admission();
        $labModel = new LabReport();
        $appointmentModel = new Appointment();
        $attendanceModel = new Attendance();

        $stats = [
            'admitted_patients' => count($admissionModel->activeDetailed()),
            'wards'             => $wardModel->count(),
            'pending_labs'      => (new LabTest())->count() ? count(array_filter($labModel->allDetailed(), fn($r) => $r['status'] === 'pending')) : 0,
            'today_appointments'=> $appointmentModel->todayCount(),
        ];

        $todayAttendance = $attendanceModel->todayFor(Auth::id());
        $presentDays = $attendanceModel->presentDaysThisMonth(Auth::id());

        $this->view('staff.dashboard', [
            'stats' => $stats, 'user' => $user, 'member' => $member,
            'todayAttendance' => $todayAttendance, 'presentDays' => $presentDays,
        ]);
    }

    public function attendance()
    {
        $attendanceModel = new Attendance();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $action = $this->input('action');
            if ($action === 'check_in') {
                $attendanceModel->checkIn(Auth::id());
                $this->flash('success', 'Checked in successfully. Have a great shift!');
            } elseif ($action === 'check_out') {
                if ($attendanceModel->checkOut(Auth::id())) {
                    $this->flash('success', 'Checked out successfully. See you next shift!');
                } else {
                    $this->flash('error', "You haven't checked in yet today.");
                }
            }
            $this->redirect('staffPortal/attendance');
        }

        $today = $attendanceModel->todayFor(Auth::id());
        $history = $attendanceModel->historyFor(Auth::id(), 30);
        $presentDays = $attendanceModel->presentDaysThisMonth(Auth::id());

        $this->view('staff.attendance', compact('today', 'history', 'presentDays'));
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
            $_SESSION['user']['name'] = trim($this->input('name'));
            $this->flash('success', 'Profile updated successfully.');
            $this->redirect('staffPortal/profile');
        }

        $member = (new User())->find(Auth::id());
        $salaryHistory = (new SalaryPayment())->forUser(Auth::id());
        $this->view('staff.profile', compact('member', 'salaryHistory'));
    }
}
