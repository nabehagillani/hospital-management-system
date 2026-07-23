<?php $pageTitle = 'My Attendance'; $active = 'staff.attendance'; $pageSub = 'Check in / check out & view your history'; ?>

<div class="row g-3 mb-3">
  <div class="col-lg-4">
    <div class="panel p-3 text-center">
      <div class="eyebrow mb-2">Today — <?= fdate(date('Y-m-d')) ?></div>
      <?php if (!$today): ?>
        <p class="text-secondary small mb-3">Not checked in yet.</p>
        <form method="POST" action="<?= url('staffPortal/attendance') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="check_in">
          <button class="btn btn-teal w-100 py-2"><i class="fa-solid fa-right-to-bracket me-1"></i> Check In</button>
        </form>
      <?php elseif (!$today['check_out']): ?>
        <div class="text-mono fw-semibold mb-1" style="font-size:1.3rem;color:var(--teal-700);"><?= date('h:i A', strtotime($today['check_in'])) ?></div>
        <div class="small text-secondary mb-3">Checked in</div>
        <form method="POST" action="<?= url('staffPortal/attendance') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="check_out">
          <button class="btn btn-gold w-100 py-2"><i class="fa-solid fa-right-from-bracket me-1"></i> Check Out</button>
        </form>
      <?php else: ?>
        <div class="d-flex justify-content-around">
          <div><div class="text-mono fw-semibold" style="color:var(--teal-700);"><?= date('h:i A', strtotime($today['check_in'])) ?></div><div class="small text-secondary">In</div></div>
          <div><div class="text-mono fw-semibold" style="color:var(--gold);"><?= date('h:i A', strtotime($today['check_out'])) ?></div><div class="small text-secondary">Out</div></div>
        </div>
        <div class="text-success small mt-3"><i class="fa-solid fa-circle-check me-1"></i> Shift complete</div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="vital-card h-100" style="--bar: var(--gold);">
      <div class="card-top"><div class="icon-tile"><i class="fa-solid fa-calendar-check"></i></div></div>
      <div class="value"><?= $presentDays ?></div>
      <div class="label">Days present this month</div>
    </div>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><h6>Attendance history (last 30 days)</h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Date</th><th>Check-in</th><th>Check-out</th><th>Status</th></tr></thead>
      <tbody>
      <?php if (empty($history)): ?>
        <tr><td colspan="4" class="empty-state"><i class="fa-solid fa-clock d-block"></i>No attendance history yet</td></tr>
      <?php endif; ?>
      <?php foreach ($history as $h): ?>
        <tr>
          <td class="text-mono"><?= fdate($h['attendance_date']) ?></td>
          <td class="text-mono"><?= $h['check_in'] ? date('h:i A', strtotime($h['check_in'])) : '-' ?></td>
          <td class="text-mono"><?= $h['check_out'] ? date('h:i A', strtotime($h['check_out'])) : '-' ?></td>
          <td><?= statusBadge($h['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
