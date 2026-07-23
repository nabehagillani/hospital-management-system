<?php $pageTitle = 'Dashboard'; $active = 'receptionist.dashboard'; $pageSub = 'Front desk overview'; ?>

<div class="row g-3 mb-3">
  <?php
  $cards = [
    ['label' => "Today's Appointments", 'value' => $stats['today_appointments'], 'icon' => 'fa-calendar-day', 'bar' => 'var(--teal-600)'],
    ['label' => 'Total Patients', 'value' => $stats['total_patients'], 'icon' => 'fa-hospital-user', 'bar' => 'var(--info)'],
    ['label' => 'Unpaid Bills', 'value' => $stats['unpaid_bills'], 'icon' => 'fa-file-invoice-dollar', 'bar' => 'var(--rose)'],
    ['label' => 'Wards Available', 'value' => $stats['wards'], 'icon' => 'fa-bed-pulse', 'bar' => 'var(--gold)'],
  ];
  ?>
  <?php foreach ($cards as $c): ?>
  <div class="col-6 col-xl-3">
    <div class="vital-card" style="--bar: <?= $c['bar'] ?>;">
      <div class="card-top">
        <div class="icon-tile"><i class="fa-solid <?= $c['icon'] ?>"></i></div>
      </div>
      <div class="value"><?= $c['value'] ?></div>
      <div class="label"><?= e($c['label']) ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="panel">
      <div class="panel-head"><h6>Today's appointments</h6><a href="<?= url('appointment') ?>" class="small" style="color:var(--teal-700);">View all →</a></div>
      <div class="table-responsive">
        <table class="table table-clean mb-0">
          <thead><tr><th>Time</th><th>Patient</th><th>Doctor</th><th>Status</th></tr></thead>
          <tbody>
          <?php if (empty($todayList)): ?><tr><td colspan="4" class="empty-state">No appointments today</td></tr><?php endif; ?>
          <?php foreach ($todayList as $a): ?>
            <tr>
              <td class="text-mono"><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
              <td><?= e($a['patient_name']) ?></td>
              <td>Dr. <?= e($a['doctor_name']) ?></td>
              <td><?= statusBadge($a['status']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="panel p-3">
      <h6 class="mb-3">Quick actions</h6>
      <a href="<?= url('patient/create') ?>" class="btn btn-outline-teal w-100 mb-2 text-start"><i class="fa-solid fa-user-plus me-2"></i> Register new patient</a>
      <a href="<?= url('appointment/create') ?>" class="btn btn-outline-teal w-100 mb-2 text-start"><i class="fa-solid fa-calendar-plus me-2"></i> Book appointment</a>
      <a href="<?= url('billing/create') ?>" class="btn btn-outline-teal w-100 mb-2 text-start"><i class="fa-solid fa-file-invoice-dollar me-2"></i> Generate bill</a>
      <a href="<?= url('ward') ?>" class="btn btn-outline-teal w-100 text-start"><i class="fa-solid fa-bed-pulse me-2"></i> Manage admissions</a>
    </div>
  </div>
</div>
