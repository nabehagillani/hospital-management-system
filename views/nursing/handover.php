<?php $pageTitle = 'Shift Handover'; $active = 'nursing.handover'; $pageSub = 'Notes passed between shifts'; $role = Auth::role(); ?>

<?php if (in_array($role, ['admin', 'nurse', 'staff'], true)): ?>
<div class="panel mb-3">
  <div class="panel-head"><h6>Leave a handover note</h6></div>
  <div class="panel-body">
    <form method="POST" action="<?= url('nursing/handoverStore') ?>">
      <?= csrf_field() ?>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Ward (optional)</label>
          <select name="ward_id" class="form-select">
            <option value="">General / not ward-specific</option>
            <?php foreach ($wards as $w): ?><option value="<?= $w['id'] ?>"><?= e($w['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Shift</label>
          <select name="shift" class="form-select">
            <option value="">Not specified</option>
            <option value="day">Day</option>
            <option value="night">Night</option>
            <option value="morning">Morning</option>
            <option value="evening">Evening</option>
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Note for the next shift</label>
        <textarea name="note" class="form-control" rows="3" placeholder="e.g. Bed 4 patient had a fever spike at 2am, keep an eye on vitals…" required></textarea>
      </div>
      <button type="submit" class="btn btn-teal px-4">Save handover note</button>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="panel">
  <div class="panel-head"><h6>Recent handover notes</h6></div>
  <div class="panel-body pt-2">
    <?php if (empty($notes)): ?>
      <div class="empty-state"><i class="fa-solid fa-clipboard-list d-block"></i>No handover notes yet</div>
    <?php endif; ?>
    <?php foreach ($notes as $n): ?>
      <div class="border rounded-3 p-3 mb-2" style="border-color:var(--border) !important;">
        <div class="d-flex justify-content-between mb-1">
          <span class="fw-semibold" style="font-size:.85rem;"><?= e($n['user_name']) ?> <span class="text-secondary text-capitalize">(<?= e($n['role']) ?>)</span></span>
          <span class="text-mono text-secondary" style="font-size:.72rem;"><?= fdatetime($n['created_at']) ?></span>
        </div>
        <?php if ($n['ward_name'] || $n['shift']): ?>
          <div class="small text-secondary mb-1">
            <?= $n['ward_name'] ? e($n['ward_name']) . ' · ' : '' ?><?= $n['shift'] ? ucfirst($n['shift']) . ' shift' : '' ?>
          </div>
        <?php endif; ?>
        <p class="mb-0" style="font-size:.85rem;white-space:pre-wrap;"><?= e($n['note']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</div>
