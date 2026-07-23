<?php $pageTitle = 'Dashboard'; $active = 'admin.dashboard'; $pageSub = 'Live overview of hospital operations'; ?>

<div class="row g-3 mb-2">
  <?php
    $cards = [
      ['label' => 'Total Patients', 'value' => $stats['patients'], 'icon' => 'fa-hospital-user', 'bar' => 'var(--teal-600)'],
      ['label' => 'Active Doctors', 'value' => $stats['doctors'], 'icon' => 'fa-user-doctor', 'bar' => 'var(--info)'],
      ['label' => "Today's Appointments", 'value' => $stats['appointments_today'], 'icon' => 'fa-calendar-check', 'bar' => 'var(--gold)'],
      ['label' => 'Total Revenue', 'value' => money($stats['revenue']), 'icon' => 'fa-sack-dollar', 'bar' => 'var(--rose)'],
    ];
  ?>
  <?php foreach ($cards as $c): ?>
  <div class="col-6 col-xl-3">
    <div class="vital-card" style="--bar: <?= $c['bar'] ?>;">
      <div class="card-top">
        <div class="icon-tile"><i class="fa-solid <?= $c['icon'] ?>"></i></div>
        <span class="trend-chip flat"><i class="fa-solid fa-minus" style="font-size:9px;"></i> live</span>
      </div>
      <div class="value"><?= is_numeric($c['value']) ? $c['value'] : $c['value'] ?></div>
      <div class="label"><?= e($c['label']) ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row g-3 mb-3">
  <div class="col-6 col-xl-3">
    <div class="panel h-100 p-3 d-flex align-items-center stat-mini">
      <div class="icon-box"><i class="fa-solid fa-user-tie"></i></div>
      <div><div class="fw-semibold text-mono"><?= $stats['receptionists'] ?></div><div class="small text-secondary">Receptionists</div></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="panel h-100 p-3 d-flex align-items-center stat-mini">
      <div class="icon-box" style="background:var(--gold-soft);color:var(--gold);"><i class="fa-solid fa-prescription-bottle-medical"></i></div>
      <div><div class="fw-semibold text-mono"><?= $stats['low_stock'] ?></div><div class="small text-secondary">Low stock medicines</div></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="panel h-100 p-3 d-flex align-items-center stat-mini">
      <div class="icon-box" style="background:var(--info-soft);color:var(--info);"><i class="fa-solid fa-bed-pulse"></i></div>
      <div><div class="fw-semibold text-mono"><?= $stats['beds_occupied'] ?>/<?= $stats['beds_total'] ?></div><div class="small text-secondary">Beds occupied</div></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="panel h-100 p-3 d-flex align-items-center stat-mini">
      <div class="icon-box" style="background:var(--rose-soft);color:var(--rose);"><i class="fa-solid fa-clock-rotate-left"></i></div>
      <div><div class="fw-semibold text-mono"><?= count($recentActivity) ?></div><div class="small text-secondary">Recent activities</div></div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-7">
    <div class="panel h-100">
      <div class="panel-head"><h6>Appointments — last 7 days</h6><span class="eyebrow">TREND</span></div>
      <div class="panel-body"><canvas id="apptChart" height="110"></canvas></div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="panel h-100">
      <div class="panel-head"><h6>Revenue collected</h6><span class="eyebrow">7 DAYS</span></div>
      <div class="panel-body"><canvas id="revChart" height="110"></canvas></div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="panel">
      <div class="panel-head">
        <h6>Recent appointments</h6>
        <a href="<?= url('appointment') ?>" class="small text-decoration-none" style="color:var(--teal-700);">View all →</a>
      </div>
      <div class="table-responsive">
        <table class="table table-clean mb-0">
          <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th></tr></thead>
          <tbody>
          <?php if (empty($recentAppointments)): ?>
            <tr><td colspan="4" class="empty-state"><i class="fa-solid fa-calendar-xmark d-block"></i>No appointments yet</td></tr>
          <?php endif; ?>
          <?php foreach ($recentAppointments as $a): ?>
            <tr>
              <td><?= e($a['patient_name']) ?></td>
              <td>Dr. <?= e($a['doctor_name']) ?></td>
              <td class="text-mono"><?= fdate($a['appointment_date']) ?></td>
              <td><?= statusBadge($a['status']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="panel">
      <div class="panel-head"><h6>Recent activity</h6></div>
      <div class="panel-body pt-2">
        <?php if (empty($recentActivity)): ?>
          <div class="empty-state"><i class="fa-solid fa-inbox d-block"></i>Nothing logged yet</div>
        <?php endif; ?>
        <?php foreach ($recentActivity as $log): ?>
          <div class="d-flex gap-2 mb-3">
            <div class="icon-box" style="width:32px;height:32px;font-size:.8rem;flex-shrink:0;"><i class="fa-solid fa-bolt"></i></div>
            <div>
              <div style="font-size:.85rem;"><?= e($log['action']) ?></div>
              <div class="text-mono" style="font-size:.72rem;color:var(--ink-soft);"><?= e($log['user_name'] ?? 'System') ?> · <?= fdatetime($log['created_at']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<script>
const apptLabels = <?= json_encode(array_column($appointmentTrend, 'd')) ?>;
const apptData = <?= json_encode(array_map('intval', array_column($appointmentTrend, 'total'))) ?>;
new Chart(document.getElementById('apptChart'), {
  type: 'line',
  data: { labels: apptLabels, datasets: [{ label: 'Appointments', data: apptData, borderColor: '#0F6E62', backgroundColor: 'rgba(15,110,98,.12)', fill: true, tension: .35, pointRadius: 3 }] },
  options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

const revLabels = <?= json_encode(array_column($revenueTrend, 'd')) ?>;
const revData = <?= json_encode(array_map('floatval', array_column($revenueTrend, 'total'))) ?>;
new Chart(document.getElementById('revChart'), {
  type: 'bar',
  data: { labels: revLabels, datasets: [{ label: 'Revenue', data: revData, backgroundColor: '#C98A2E', borderRadius: 6 }] },
  options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
