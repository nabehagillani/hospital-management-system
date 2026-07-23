<?php $pageTitle = 'Dashboard'; $active = 'doctor.dashboard'; $pageSub = 'Welcome back, Dr. ' . e(Auth::user()['name']); ?>

<div class="row g-3 mb-3">
  <?php
  $cards = [
    ['label' => "Today's Appointments", 'value' => $stats['today'], 'icon' => 'fa-calendar-day', 'bar' => 'var(--teal-600)'],
    ['label' => 'Total Appointments', 'value' => $stats['total'], 'icon' => 'fa-calendar-check', 'bar' => 'var(--info)'],
    ['label' => 'Completed Visits', 'value' => $stats['completed'], 'icon' => 'fa-circle-check', 'bar' => 'var(--gold)'],
    ['label' => 'Pending / Upcoming', 'value' => $stats['pending'], 'icon' => 'fa-hourglass-half', 'bar' => 'var(--rose)'],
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

<div class="panel">
  <div class="panel-head">
    <h6>Today's schedule</h6>
    <a href="<?= url('appointment') ?>" class="small text-decoration-none" style="color:var(--teal-700);">View full list →</a>
  </div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Time</th><th>Patient</th><th>Reason</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($todayAppointments)): ?>
        <tr><td colspan="5" class="empty-state"><i class="fa-solid fa-mug-hot d-block"></i>No appointments scheduled for today. Enjoy the calm!</td></tr>
      <?php endif; ?>
      <?php foreach ($todayAppointments as $a): ?>
        <tr>
          <td class="text-mono"><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($a['patient_name']) ?></td>
          <td style="font-size:.82rem;"><?= e($a['reason'] ?: '-') ?></td>
          <td><?= statusBadge($a['status']) ?></td>
          <td class="text-end">
            <?php if ($a['status'] !== 'completed'): ?>
            <a href="<?= url('prescription/create/' . $a['id']) ?>" class="btn btn-sm btn-teal">Write Rx</a>
            <?php else: ?>
            <span class="text-secondary small">Completed</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
