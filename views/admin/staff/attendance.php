<?php $pageTitle = 'Staff Attendance'; $active = 'admin.staff'; $pageSub = 'Daily check-in / check-out log'; ?>

<div class="panel mb-3">
  <div class="panel-body">
    <form method="GET" action="<?= url('admin/staffAttendance') ?>" class="d-flex gap-2 align-items-end">
      <div>
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" value="<?= e($date) ?>" onchange="this.form.submit()">
      </div>
      <a href="<?= url('admin/staff') ?>" class="btn btn-outline-teal ms-auto">Back to Staff</a>
    </form>
  </div>
</div>

<div class="panel mb-3">
  <div class="panel-head"><h6>Checked in on <?= fdate($date) ?> <span class="text-secondary fw-normal">(<?= count($records) ?>)</span></h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Name</th><th>Role</th><th>Check-in</th><th>Check-out</th><th>Status</th></tr></thead>
      <tbody>
      <?php if (empty($records)): ?>
        <tr><td colspan="5" class="empty-state"><i class="fa-solid fa-clock d-block"></i>No attendance recorded for this date</td></tr>
      <?php endif; ?>
      <?php foreach ($records as $r): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($r['user_name']) ?></td>
          <td class="text-capitalize"><?= e($r['role']) ?> <span class="text-secondary">— <?= e($r['designation'] ?: '') ?></span></td>
          <td class="text-mono"><?= $r['check_in'] ? date('h:i A', strtotime($r['check_in'])) : '-' ?></td>
          <td class="text-mono"><?= $r['check_out'] ? date('h:i A', strtotime($r['check_out'])) : '-' ?></td>
          <td><?= statusBadge($r['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if (!empty($missing)): ?>
<div class="panel">
  <div class="panel-head"><h6>Not checked in yet <span class="text-secondary fw-normal">(<?= count($missing) ?>)</span></h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Name</th><th>Role</th><th>Shift</th></tr></thead>
      <tbody>
      <?php foreach ($missing as $m): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($m['name']) ?></td>
          <td class="text-capitalize"><?= e($m['role']) ?></td>
          <td class="text-capitalize"><?= e($m['shift'] ?: '-') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
