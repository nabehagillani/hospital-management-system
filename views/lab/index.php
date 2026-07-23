<?php $pageTitle = 'Lab Reports'; $active = 'lab'; $pageSub = 'Diagnostic tests & results'; $role = Auth::role(); ?>

<div class="panel mb-3">
  <div class="panel-head">
    <h6>Lab reports <span class="text-secondary fw-normal">(<?= count($reports) ?>)</span></h6>
    <div class="d-flex gap-2">
      <a href="<?= url('lab/order') ?>" class="btn btn-teal btn-sm"><i class="fa-solid fa-vial-circle-check me-1"></i> Order Test</a>
      <?php if ($role === 'admin'): ?>
      <button class="btn btn-outline-teal btn-sm" data-bs-toggle="modal" data-bs-target="#addTestModal"><i class="fa-solid fa-plus me-1"></i> New Test Type</button>
      <?php endif; ?>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Patient</th><th>Test</th><th>Doctor</th><th>Status</th><th>Date</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($reports)): ?>
        <tr><td colspan="6" class="empty-state"><i class="fa-solid fa-vial d-block"></i>No lab reports yet</td></tr>
      <?php endif; ?>
      <?php foreach ($reports as $r): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($r['patient_name']) ?></td>
          <td><?= e($r['test_name']) ?></td>
          <td><?= $r['doctor_name'] ? 'Dr. ' . e($r['doctor_name']) : '-' ?></td>
          <td><?= statusBadge($r['status']) ?></td>
          <td class="text-mono"><?= fdate($r['report_date']) ?></td>
          <td class="text-end">
            <?php if ($r['status'] === 'pending' && in_array($role, ['admin','receptionist'])): ?>
            <button class="btn btn-sm btn-outline-teal" data-bs-toggle="modal" data-bs-target="#resultModal<?= $r['id'] ?>">Add Result</button>
            <?php elseif ($r['result']): ?>
            <button class="btn btn-sm btn-outline-teal" data-bs-toggle="modal" data-bs-target="#viewModal<?= $r['id'] ?>"><i class="fa-solid fa-eye"></i></button>
            <?php endif; ?>
          </td>
        </tr>

        <?php if ($r['status'] === 'pending'): ?>
        <div class="modal fade" id="resultModal<?= $r['id'] ?>" tabindex="-1">
          <div class="modal-dialog"><div class="modal-content">
            <form method="POST" action="<?= url('lab/updateResult/' . $r['id']) ?>">
              <?= csrf_field() ?>
              <div class="modal-header"><h5 class="modal-title">Result — <?= e($r['test_name']) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
              <div class="modal-body"><textarea name="result" class="form-control" rows="5" placeholder="Enter test findings / values…" required></textarea></div>
              <div class="modal-footer"><button class="btn btn-teal">Save result</button></div>
            </form>
          </div></div>
        </div>
        <?php elseif ($r['result']): ?>
        <div class="modal fade" id="viewModal<?= $r['id'] ?>" tabindex="-1">
          <div class="modal-dialog"><div class="modal-content">
            <div class="modal-header"><h5 class="modal-title"><?= e($r['test_name']) ?> — <?= e($r['patient_name']) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><p style="white-space:pre-wrap;"><?= e($r['result']) ?></p></div>
          </div></div>
        </div>
        <?php endif; ?>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($role === 'admin'): ?>
<div class="modal fade" id="addTestModal" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <form method="POST" action="<?= url('lab/storeTest') ?>">
      <?= csrf_field() ?>
      <div class="modal-header"><h5 class="modal-title">Add lab test type</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Test name</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Price</label><input type="number" step="0.01" name="price" class="form-control"></div>
      </div>
      <div class="modal-footer"><button class="btn btn-teal">Add test</button></div>
    </form>
  </div></div>
</div>
<?php endif; ?>

<div class="panel">
  <div class="panel-head"><h6>Available test types</h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Test name</th><th>Price</th></tr></thead>
      <tbody>
      <?php foreach ($tests as $t): ?>
        <tr><td><?= e($t['name']) ?></td><td class="text-mono"><?= money($t['price']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
