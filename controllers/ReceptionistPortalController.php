<?php
class ReceptionistPortalController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['receptionist']);
    }

    public function dashboard()
    {
        $appointmentModel = new Appointment();
        $patientModel = new Patient();
        $billModel = new Bill();
        $wardModel = new Ward();

        $stats = [
            'today_appointments' => $appointmentModel->todayCount(),
            'total_patients'     => $patientModel->count(),
            'unpaid_bills'       => $billModel->count(['status' => 'unpaid']),
            'wards'              => $wardModel->count(),
        ];

        $todayList = array_filter($appointmentModel->allDetailed(), fn($a) => $a['appointment_date'] === date('Y-m-d'));

        $this->view('receptionist.dashboard', ['stats' => $stats, 'todayList' => array_slice($todayList, 0, 8)]);
    }
}
