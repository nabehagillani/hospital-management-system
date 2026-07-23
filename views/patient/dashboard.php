<?php $pageTitle = 'My Dashboard'; $active = 'patient.dashboard'; $pageSub = 'Welcome back, ' . e(Auth::user()['name']); ?>

<div class="row g-3 mb-3">
  <?php
  $cards = [
    ['label' => 'Upcoming Visits', 'value' => $stats['upcoming'], 'icon' => 'fa-calendar-check', 'bar' => 'var(--teal-600)'],
    ['label' => 'Completed Visits', 'value' => $stats['completed'], 'icon' => 'fa-circle-check', 'bar' => 'var(--info)'],
    ['label' => 'Unpaid Bills', 'value' => $stats['unpaid_bills'], 'icon' => 'fa-file-invoice-dollar', 'bar' => 'var(--rose)'],
    ['label' => 'Lab Reports', 'value' => $stats['lab_reports'], 'icon' => 'fa-vial', 'bar' => 'var(--gold)'],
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
      <div class="panel-head"><h6>Recent appointments</h6><a href="<?= url('patientPortal/appointments') ?>" class="small" style="color:var(--teal-700);">View all →</a></div>
      <div class="table-responsive">
        <table class="table table-clean mb-0">
          <thead><tr><th>Doctor</th><th>Date</th><th>Status</th></tr></thead>
          <tbody>
          <?php if (empty($recentAppointments)): ?><tr><td colspan="3" class="empty-state">No appointments yet — book your first one!</td></tr><?php endif; ?>
          <?php foreach ($recentAppointments as $a): ?>
            <tr><td>Dr. <?= e($a['doctor_name']) ?></td><td class="text-mono"><?= fdate($a['appointment_date']) ?></td><td><?= statusBadge($a['status']) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="panel p-3 text-center">
      <i class="fa-solid fa-calendar-plus mb-2" style="font-size:2rem;color:var(--teal-600);"></i>
      <h6>Need to see a doctor?</h6>
      <p class="small text-secondary">Book an appointment with any of our specialists in just a few clicks.</p>
      <a href="<?= url('patientPortal/book') ?>" class="btn btn-teal w-100">Book appointment</a>
    </div>
  </div>
</div>
