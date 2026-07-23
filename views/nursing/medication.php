<?php $pageTitle = 'Medication Schedule (MAR)'; $active = 'nursing.medication'; $pageSub = 'Time-based medication administration checklist'; $role = Auth::role(); ?>

<div class="panel mb-3">
  <div class="panel-body">
    <form method="GET" action="<?= url('nursing/medication') ?>" class="d-flex gap-2 align-items-end">
      <div>
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" value="<?= e($date) ?>" onchange="this.form.submit()">
      </div>
      <button type="button" class="btn btn-teal ms-auto" data-bs-toggle="modal" data-bs-target="#addMedModal"><i class="fa-solid fa-plus me-1"></i> Schedule Medicine</button>
    </form>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><h6>Schedule for <?= fdate($date) ?> <span class="text-secondary fw-normal">(<?= count($schedule) ?>)</span></h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Time</th><th>Patient</th><th>Medicine</th><th>Dosage</th><th>Status</th><th>Given By</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($schedule)): ?>
        <tr><td colspan="7" class="empty-state"><i class="fa-solid fa-pills d-block"></i>No medication scheduled for this date</td></tr>
      <?php endif; ?>
      <?php foreach ($schedule as $m): ?>
        <tr>
          <td class="text-mono"><?= date('h:i A', strtotime($m['scheduled_time'])) ?></td>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($m['patient_name']) ?></td>
          <td><?= e($m['medicine_name']) ?></td>
          <td><?= e($m['dosage'] ?: '-') ?></td>
          <td><?= statusBadge($m['status']) ?></td>
          <td><?= e($m['given_by_name'] ?: '-') ?></td>
          <td class="text-end">
            <?php if ($m['status'] === 'pending' && in_array($role, ['admin','nurse','staff'], true)): ?>
            <form method="POST" action="<?= url('nursing/medicationGiven/' . $m['id']) ?>" class="d-inline">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-teal">Mark Given</button>
            </form>
            <form method="POST" action="<?= url('nursing/medicationMissed/' . $m['id']) ?>" class="d-inline">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-rose">Missed</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="addMedModal" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <form method="POST" action="<?= url('nursing/medicationAdd') ?>">
      <?= csrf_field() ?>
      <div class="modal-header"><h5 class="modal-title">Schedule medication</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Patient</label>
          <select name="patient_id" class="form-select" required>
            <option value="">Select patient…</option>
            <?php foreach ($patients as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Medicine name</label>
          <input type="text" name="medicine_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Dosage</label>
          <input type="text" name="dosage" class="form-control" placeholder="e.g. 1 tablet">
        </div>
        <div class="row">
          <div class="col-6 mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="scheduled_date" class="form-control" value="<?= e($date) ?>">
          </div>
          <div class="col-6 mb-3">
            <label class="form-label">Time</label>
            <input type="time" name="scheduled_time" class="form-control" required>
          </div>
        </div>
      </div>
      <div class="modal-footer"><button class="btn btn-teal">Schedule</button></div>
    </form>
  </div></div>
</div>
