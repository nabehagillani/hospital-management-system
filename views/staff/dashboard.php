<?php $pageTitle = 'Dashboard'; $active = 'staff.dashboard'; $pageSub = 'Welcome back, ' . e($user['name']); $roleLabel = $user['role'] === 'nurse' ? 'Nurse' : 'Staff'; ?>

<div class="row g-3 mb-3">
  <?php
  $cards = [
    ['label' => 'Admitted Patients', 'value' => $stats['admitted_patients'], 'icon' => 'fa-bed-pulse', 'bar' => 'var(--teal-600)'],
    ['label' => "Today's Appointments", 'value' => $stats['today_appointments'], 'icon' => 'fa-calendar-day', 'bar' => 'var(--info)'],
    ['label' => 'Present Days This Month', 'value' => $presentDays, 'icon' => 'fa-calendar-check', 'bar' => 'var(--gold)'],
    ['label' => 'Pending Lab Reports', 'value' => $stats['pending_labs'], 'icon' => 'fa-vial', 'bar' => 'var(--rose)'],
  ];
  ?>
  <?php foreach ($cards as $c): ?>
  <div class="col-6 col-xl-3">
    <div class="vital-card" style="--bar: <?= $c['bar'] ?>;">
      <div class="card-top"><div class="icon-tile"><i class="fa-solid <?= $c['icon'] ?>"></i></div></div>
      <div class="value"><?= $c['value'] ?></div>
      <div class="label"><?= e($c['label']) ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="panel p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="mb-0"><i class="fa-solid fa-clock me-1" style="color:var(--teal-600);"></i> Today's attendance</h6>
        <span class="text-capitalize badge bg-teal-100" style="background:var(--teal-100);color:var(--teal-700);"><?= e($member['shift'] ?: 'Shift not set') ?> shift</span>
      </div>

      <?php if (!$todayAttendance): ?>
        <p class="text-secondary small mb-3">You haven't checked in yet today.</p>
        <form method="POST" action="<?= url('staffPortal/attendance') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="check_in">
          <button class="btn btn-teal w-100"><i class="fa-solid fa-right-to-bracket me-1"></i> Check In</button>
        </form>
      <?php elseif (!$todayAttendance['check_out']): ?>
        <p class="text-secondary small mb-1">Checked in at <strong class="text-mono"><?= date('h:i A', strtotime($todayAttendance['check_in'])) ?></strong></p>
        <form method="POST" action="<?= url('staffPortal/attendance') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="check_out">
          <button class="btn btn-gold w-100 mt-2"><i class="fa-solid fa-right-from-bracket me-1"></i> Check Out</button>
        </form>
      <?php else: ?>
        <p class="text-secondary small mb-0">
          Checked in <strong class="text-mono"><?= date('h:i A', strtotime($todayAttendance['check_in'])) ?></strong> ·
          Checked out <strong class="text-mono"><?= date('h:i A', strtotime($todayAttendance['check_out'])) ?></strong>
        </p>
        <div class="text-success small mt-2"><i class="fa-solid fa-circle-check me-1"></i> Shift complete for today.</div>
      <?php endif; ?>

      <a href="<?= url('staffPortal/attendance') ?>" class="d-block text-center mt-3 small" style="color:var(--teal-700);">View attendance history →</a>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="panel p-3">
      <h6 class="mb-2"><i class="fa-solid fa-list-check me-1" style="color:var(--gold);"></i> Your duties</h6>
      <?php if (!empty($member['duties'])): ?>
        <p class="small text-secondary mb-0" style="white-space:pre-wrap;"><?= e($member['duties']) ?></p>
      <?php else: ?>
        <p class="small text-secondary mb-0">No duties have been listed for your role yet — check with admin.</p>
      <?php endif; ?>
      <hr>
      <div class="row g-2">
        <div class="col-6"><div class="eyebrow">Designation</div><div class="small fw-semibold"><?= e($member['designation'] ?: '-') ?></div></div>
        <div class="col-6"><div class="eyebrow">Department</div><div class="small fw-semibold"><?= e($member['department'] ?: '-') ?></div></div>
      </div>
    </div>

    <div class="panel p-3 mt-3">
      <h6 class="mb-3"><i class="fa-solid fa-bolt me-1" style="color:var(--gold);"></i> Quick actions</h6>
      <div class="row g-2">
        <div class="col-md-4"><a href="<?= url('ward') ?>" class="btn btn-outline-teal w-100 text-start"><i class="fa-solid fa-bed-pulse me-2"></i> Wards</a></div>
        <div class="col-md-4"><a href="<?= url('patient') ?>" class="btn btn-outline-teal w-100 text-start"><i class="fa-solid fa-hospital-user me-2"></i> Patients</a></div>
        <div class="col-md-4"><a href="<?= url('lab') ?>" class="btn btn-outline-teal w-100 text-start"><i class="fa-solid fa-vial me-2"></i> Lab Reports</a></div>
      </div>
    </div>
  </div>
</div>
