<?php $pageTitle = 'Reports & Analytics'; $active = 'admin.reports'; $pageSub = 'Financial and operational insights'; ?>

<div class="row g-3 mb-3">
  <div class="col-md-4">
    <div class="vital-card" style="--bar: var(--teal-600);">
      <div class="card-top"><div class="icon-tile"><i class="fa-solid fa-sack-dollar"></i></div></div>
      <div class="value"><?= money($totalRevenue) ?></div>
      <div class="label">Total Revenue Collected</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="vital-card" style="--bar: var(--gold);">
      <div class="card-top"><div class="icon-tile"><i class="fa-solid fa-file-invoice"></i></div></div>
      <div class="value"><?= count($bills) ?></div>
      <div class="label">Total Bills Issued</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="vital-card" style="--bar: var(--info);">
      <div class="card-top"><div class="icon-tile"><i class="fa-solid fa-user-doctor"></i></div></div>
      <div class="value"><?= count($doctors) ?></div>
      <div class="label">Doctors on Staff</div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-6">
    <div class="panel">
      <div class="panel-head"><h6>Appointment volume — 7 days</h6></div>
      <div class="panel-body"><canvas id="apptChart" height="130"></canvas></div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="panel">
      <div class="panel-head"><h6>Revenue collected — 7 days</h6></div>
      <div class="panel-body"><canvas id="revChart" height="130"></canvas></div>
    </div>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><h6>All bills</h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>#</th><th>Patient</th><th>Total</th><th>Paid</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach (array_slice($bills, 0, 25) as $b): ?>
        <tr>
          <td class="text-mono">#<?= $b['id'] ?></td>
          <td><?= e($b['patient_name']) ?></td>
          <td class="text-mono"><?= money($b['total_amount']) ?></td>
          <td class="text-mono"><?= money($b['paid_amount']) ?></td>
          <td><?= statusBadge($b['status']) ?></td>
          <td class="text-mono"><?= fdate($b['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
new Chart(document.getElementById('apptChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode(array_column($appointmentTrend, 'd')) ?>,
    datasets: [{ label: 'Appointments', data: <?= json_encode(array_map('intval', array_column($appointmentTrend, 'total'))) ?>, borderColor:'#0F6E62', backgroundColor:'rgba(15,110,98,.12)', fill:true, tension:.35 }]
  },
  options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{precision:0}}} }
});
new Chart(document.getElementById('revChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($revenueTrend, 'd')) ?>,
    datasets: [{ label:'Revenue', data: <?= json_encode(array_map('floatval', array_column($revenueTrend, 'total'))) ?>, backgroundColor:'#C98A2E', borderRadius:6 }]
  },
  options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
});
</script>
