<?php $pageTitle = 'My Profile'; $active = 'staff.profile'; $pageSub = 'Manage your account details'; ?>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="panel">
      <div class="panel-head"><h6>Profile settings</h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= url('staffPortal/profile') ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Full name</label>
            <input type="text" name="name" class="form-control" value="<?= e($member['name']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email <span class="text-secondary fw-normal">(read-only)</span></label>
            <input type="email" class="form-control" value="<?= e($member['email']) ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= e($member['phone']) ?>">
          </div>
          <button type="submit" class="btn btn-teal px-4">Save changes</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="panel mb-3">
      <div class="panel-head"><h6>Employment details <span class="text-secondary fw-normal">(set by admin)</span></h6></div>
      <div class="panel-body">
        <div class="d-flex justify-content-between border-bottom py-2"><span class="text-secondary">Designation</span><span class="fw-semibold"><?= e($member['designation'] ?: '-') ?></span></div>
        <div class="d-flex justify-content-between border-bottom py-2"><span class="text-secondary">Department</span><span class="fw-semibold"><?= e($member['department'] ?: '-') ?></span></div>
        <div class="d-flex justify-content-between border-bottom py-2"><span class="text-secondary">Shift</span><span class="fw-semibold text-capitalize"><?= e($member['shift'] ?: '-') ?></span></div>
        <div class="d-flex justify-content-between border-bottom py-2"><span class="text-secondary">Monthly salary</span><span class="fw-semibold text-mono"><?= $member['salary'] !== null ? money($member['salary']) : '-' ?></span></div>
        <div class="d-flex justify-content-between py-2"><span class="text-secondary">Joining date</span><span class="fw-semibold text-mono"><?= fdate($member['joining_date']) ?></span></div>
        <?php if (!empty($member['duties'])): ?>
        <hr>
        <div class="eyebrow mb-1">Duties</div>
        <p class="small text-secondary mb-0" style="white-space:pre-wrap;"><?= e($member['duties']) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-head"><h6>Salary payment history</h6></div>
      <div class="table-responsive">
        <table class="table table-clean mb-0">
          <thead><tr><th>Month</th><th>Amount</th><th>Method</th><th>Date</th></tr></thead>
          <tbody>
          <?php if (empty($salaryHistory)): ?>
            <tr><td colspan="4" class="empty-state">No salary payments recorded yet</td></tr>
          <?php endif; ?>
          <?php foreach ($salaryHistory as $sp): ?>
            <tr>
              <td class="text-mono"><?= e($sp['salary_month']) ?></td>
              <td class="text-mono"><?= money($sp['amount']) ?></td>
              <td class="text-capitalize"><?= e(str_replace('_', ' ', $sp['payout_method'])) ?></td>
              <td class="text-mono"><?= fdate($sp['paid_at']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
