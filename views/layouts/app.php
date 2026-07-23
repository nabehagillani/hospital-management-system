<?php $user = Auth::user(); $role = Auth::role(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? e($pageTitle) . ' · ' : '' ?><?= APP_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<div class="app-shell">

  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="mark"><i class="fa-solid fa-heart-pulse text-white"></i></div>
      <div>
        <div class="name"><?= APP_NAME ?></div>
        <div class="tag">Hospital System</div>
      </div>
    </div>

    <div class="sidebar-role">
      <span class="dot"></span> Signed in as <strong class="text-uppercase"><?= e($role) ?></strong>
    </div>

    <nav class="sidebar-nav">
      <?php if ($role === 'admin'): ?>
        <div class="nav-section">Overview</div>
        <a href="<?= url('admin/dashboard') ?>" class="<?= ($active ?? '') === 'admin.dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
        <a href="<?= url('admin/reports') ?>" class="<?= ($active ?? '') === 'admin.reports' ? 'active' : '' ?>"><i class="fa-solid fa-chart-line"></i> Reports</a>

        <div class="nav-section">Staff</div>
        <a href="<?= url('admin/doctors') ?>" class="<?= ($active ?? '') === 'admin.doctors' ? 'active' : '' ?>"><i class="fa-solid fa-user-doctor"></i> Doctors</a>
        <a href="<?= url('admin/receptionists') ?>" class="<?= ($active ?? '') === 'admin.receptionists' ? 'active' : '' ?>"><i class="fa-solid fa-user-tie"></i> Receptionists</a>
        <a href="<?= url('admin/staff') ?>" class="<?= ($active ?? '') === 'admin.staff' ? 'active' : '' ?>"><i class="fa-solid fa-user-nurse"></i> Nurses &amp; Staff</a>
        <a href="<?= url('admin/doctorEarnings') ?>" class="<?= ($active ?? '') === 'admin.doctorEarnings' ? 'active' : '' ?>"><i class="fa-solid fa-hand-holding-dollar"></i> Doctor Earnings</a>

        <div class="nav-section">Clinical</div>
        <a href="<?= url('patient') ?>" class="<?= ($active ?? '') === 'patients' ? 'active' : '' ?>"><i class="fa-solid fa-hospital-user"></i> Patients</a>
        <a href="<?= url('appointment') ?>" class="<?= ($active ?? '') === 'appointments' ? 'active' : '' ?>"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
        <a href="<?= url('lab') ?>" class="<?= ($active ?? '') === 'lab' ? 'active' : '' ?>"><i class="fa-solid fa-vial"></i> Lab Reports</a>
        <a href="<?= url('ward') ?>" class="<?= ($active ?? '') === 'ward' ? 'active' : '' ?>"><i class="fa-solid fa-bed-pulse"></i> Wards &amp; Beds</a>

        <div class="nav-section">Finance</div>
        <a href="<?= url('billing') ?>" class="<?= ($active ?? '') === 'billing' ? 'active' : '' ?>"><i class="fa-solid fa-file-invoice-dollar"></i> Billing</a>
        <a href="<?= url('pharmacy') ?>" class="<?= ($active ?? '') === 'pharmacy' ? 'active' : '' ?>"><i class="fa-solid fa-prescription-bottle-medical"></i> Pharmacy</a>

      <?php elseif ($role === 'doctor'): ?>
        <div class="nav-section">My Practice</div>
        <a href="<?= url('doctorPortal/dashboard') ?>" class="<?= ($active ?? '') === 'doctor.dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
        <a href="<?= url('appointment') ?>" class="<?= ($active ?? '') === 'appointments' ? 'active' : '' ?>"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
        <a href="<?= url('doctorPortal/patients') ?>" class="<?= ($active ?? '') === 'doctor.patients' ? 'active' : '' ?>"><i class="fa-solid fa-hospital-user"></i> My Patients</a>
        <a href="<?= url('lab') ?>" class="<?= ($active ?? '') === 'lab' ? 'active' : '' ?>"><i class="fa-solid fa-vial"></i> Lab Reports</a>
        <div class="nav-section">Account</div>
        <a href="<?= url('doctorPortal/profile') ?>" class="<?= ($active ?? '') === 'doctor.profile' ? 'active' : '' ?>"><i class="fa-solid fa-id-card"></i> Profile</a>

      <?php elseif ($role === 'receptionist'): ?>
        <div class="nav-section">Front Desk</div>
        <a href="<?= url('receptionistPortal/dashboard') ?>" class="<?= ($active ?? '') === 'receptionist.dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
        <a href="<?= url('patient') ?>" class="<?= ($active ?? '') === 'patients' ? 'active' : '' ?>"><i class="fa-solid fa-hospital-user"></i> Patients</a>
        <a href="<?= url('appointment') ?>" class="<?= ($active ?? '') === 'appointments' ? 'active' : '' ?>"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
        <a href="<?= url('lab') ?>" class="<?= ($active ?? '') === 'lab' ? 'active' : '' ?>"><i class="fa-solid fa-vial"></i> Lab Reports</a>
        <a href="<?= url('ward') ?>" class="<?= ($active ?? '') === 'ward' ? 'active' : '' ?>"><i class="fa-solid fa-bed-pulse"></i> Wards &amp; Beds</a>
        <div class="nav-section">Finance</div>
        <a href="<?= url('billing') ?>" class="<?= ($active ?? '') === 'billing' ? 'active' : '' ?>"><i class="fa-solid fa-file-invoice-dollar"></i> Billing</a>
        <a href="<?= url('pharmacy') ?>" class="<?= ($active ?? '') === 'pharmacy' ? 'active' : '' ?>"><i class="fa-solid fa-prescription-bottle-medical"></i> Pharmacy</a>

      <?php elseif (in_array($role, ['nurse', 'staff'], true)): ?>
        <div class="nav-section"><?= $role === 'nurse' ? 'Nursing' : 'Support Staff' ?></div>
        <a href="<?= url('staffPortal/dashboard') ?>" class="<?= ($active ?? '') === 'staff.dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
        <a href="<?= url('staffPortal/attendance') ?>" class="<?= ($active ?? '') === 'staff.attendance' ? 'active' : '' ?>"><i class="fa-solid fa-clock"></i> My Attendance</a>
        <a href="<?= url('patient') ?>" class="<?= ($active ?? '') === 'patients' ? 'active' : '' ?>"><i class="fa-solid fa-hospital-user"></i> Patients</a>
        <a href="<?= url('appointment') ?>" class="<?= ($active ?? '') === 'appointments' ? 'active' : '' ?>"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
        <a href="<?= url('ward') ?>" class="<?= ($active ?? '') === 'ward' ? 'active' : '' ?>"><i class="fa-solid fa-bed-pulse"></i> Wards &amp; Beds</a>
        <a href="<?= url('lab') ?>" class="<?= ($active ?? '') === 'lab' ? 'active' : '' ?>"><i class="fa-solid fa-vial"></i> Lab Reports</a>
        <div class="nav-section">Account</div>
        <a href="<?= url('staffPortal/profile') ?>" class="<?= ($active ?? '') === 'staff.profile' ? 'active' : '' ?>"><i class="fa-solid fa-id-card"></i> Profile &amp; Salary</a>

      <?php elseif ($role === 'patient'): ?>
        <div class="nav-section">My Health</div>
        <a href="<?= url('patientPortal/dashboard') ?>" class="<?= ($active ?? '') === 'patient.dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
        <a href="<?= url('patientPortal/book') ?>" class="<?= ($active ?? '') === 'patient.book' ? 'active' : '' ?>"><i class="fa-solid fa-calendar-plus"></i> Book Appointment</a>
        <a href="<?= url('patientPortal/appointments') ?>" class="<?= ($active ?? '') === 'patient.appointments' ? 'active' : '' ?>"><i class="fa-solid fa-calendar-check"></i> My Appointments</a>
        <a href="<?= url('patientPortal/prescriptions') ?>" class="<?= ($active ?? '') === 'patient.prescriptions' ? 'active' : '' ?>"><i class="fa-solid fa-file-prescription"></i> Prescriptions</a>
        <a href="<?= url('patientPortal/labReports') ?>" class="<?= ($active ?? '') === 'patient.labReports' ? 'active' : '' ?>"><i class="fa-solid fa-vial"></i> Lab Reports</a>
        <a href="<?= url('patientPortal/bills') ?>" class="<?= ($active ?? '') === 'patient.bills' ? 'active' : '' ?>"><i class="fa-solid fa-file-invoice-dollar"></i> Bills</a>
        <div class="nav-section">Account</div>
        <a href="<?= url('patientPortal/profile') ?>" class="<?= ($active ?? '') === 'patient.profile' ? 'active' : '' ?>"><i class="fa-solid fa-id-card"></i> Profile</a>
      <?php endif; ?>
    </nav>

    <div class="sidebar-foot">
      <a href="<?= url('logout') ?>"><i class="fa-solid fa-arrow-right-from-bracket"></i> Sign out</a>
    </div>
  </aside>

  <div class="main">
    <div class="topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-teal offcanvas-sidebar-toggle"><i class="fa-solid fa-bars"></i></button>
        <div>
          <div class="page-title"><?= e($pageTitle ?? 'Dashboard') ?></div>
          <?php if (!empty($pageSub)): ?><div class="page-sub"><?= e($pageSub) ?></div><?php endif; ?>
        </div>
      </div>
      <div class="user-chip">
        <div class="avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
        <div>
          <div style="font-size:.82rem;font-weight:600;line-height:1.1;"><?= e($user['name']) ?></div>
          <div style="font-size:.7rem;color:var(--ink-soft);text-transform:capitalize;"><?= e($role) ?></div>
        </div>
      </div>
    </div>

    <div class="content">
      <?php $success = $_SESSION['flash']['success'] ?? null; unset($_SESSION['flash']['success']); ?>
      <?php $error = $_SESSION['flash']['error'] ?? null; unset($_SESSION['flash']['error']); ?>
      <?php if ($success): ?>
        <div class="alert alert-success d-flex align-items-center gap-2" data-autohide>
          <i class="fa-solid fa-circle-check"></i> <?= e($success) ?>
        </div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2" data-autohide>
          <i class="fa-solid fa-triangle-exclamation"></i> <?= e($error) ?>
        </div>
      <?php endif; ?>

      <?= $content ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
