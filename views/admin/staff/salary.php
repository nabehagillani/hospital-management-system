<?php $pageTitle = 'Staff Salary'; $active = 'admin.staff'; $pageSub = 'Payroll for nurses & support staff'; ?>

<?php $totalMonthlyPayroll = array_sum(array_column($staffMembers, 'salary')); ?>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <div class="vital-card" style="--bar: var(--teal-600);">
      <div class="card-top"><div class="icon-tile"><i class="fa-solid fa-money-check-dollar"></i></div></div>
      <div class="value"><?= money($totalMonthlyPayroll) ?></div>
      <div class="label">Total monthly payroll (all staff)</div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="vital-card" style="--bar: var(--gold);">
      <div class="card-top"><div class="icon-tile"><i class="fa-solid fa-calendar-check"></i></div></div>
      <div class="value"><?= e($currentMonth) ?></div>
      <div class="label">Current payroll month</div>
    </div>
  </div>
</div>

<div class="panel mb-3">
  <div class="panel-head"><h6>Staff salary status — <?= e($currentMonth) ?></h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Name</th><th>Role</th><th>Monthly Salary</th><th>This Month</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($staffMembers)): ?>
        <tr><td colspan="5" class="empty-state">No nurses or support staff added yet</td></tr>
      <?php endif; ?>
      <?php foreach ($staffMembers as $s): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($s['name']) ?><div class="text-secondary" style="font-size:.72rem;"><?= e($s['designation'] ?: '') ?></div></td>
          <td class="text-capitalize"><?= e($s['role']) ?></td>
          <td class="text-mono"><?= $s['salary'] !== null ? money($s['salary']) : '<span class="text-secondary">Not set</span>' ?></td>
          <td>
            <?php if ($s['paid_this_month']): ?>
              <span class="badge bg-success-subtle text-success border"><i class="fa-solid fa-check me-1"></i>Paid</span>
            <?php else: ?>
              <span class="badge bg-warning-subtle text-warning border">Pending</span>
            <?php endif; ?>
          </td>
          <td class="text-end">
            <?php if (!$s['paid_this_month'] && $s['salary'] !== null): ?>
            <button class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#salModal<?= $s['id'] ?>">Pay Salary</button>
            <?php endif; ?>
          </td>
        </tr>

        <div class="modal fade" id="salModal<?= $s['id'] ?>" tabindex="-1">
          <div class="modal-dialog"><div class="modal-content">
            <form method="POST" action="<?= url('admin/salaryPayoutStore') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="user_id" value="<?= $s['id'] ?>">
              <input type="hidden" name="salary_month" value="<?= e($currentMonth) ?>">
              <div class="modal-header"><h5 class="modal-title">Pay <?= e($s['name']) ?> — <?= e($currentMonth) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Amount</label>
                  <input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="<?= $s['salary'] ?>" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Payment method</label>
                  <select name="payout_method" class="form-select">
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="cheque">Cheque</option>
                    <option value="online">Online</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Date</label>
                  <input type="date" name="paid_at" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="mb-1">
                  <label class="form-label">Note (optional)</label>
                  <input type="text" name="note" class="form-control">
                </div>
              </div>
              <div class="modal-footer"><button class="btn btn-teal">Record payment</button></div>
            </form>
          </div></div>
        </div>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><h6>Recent salary payments</h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Name</th><th>Month</th><th>Amount</th><th>Method</th><th>Recorded by</th><th>Date</th></tr></thead>
      <tbody>
      <?php if (empty($recentPayments)): ?>
        <tr><td colspan="6" class="empty-state">No salary payments recorded yet</td></tr>
      <?php endif; ?>
      <?php foreach ($recentPayments as $p): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($p['user_name']) ?></td>
          <td class="text-mono"><?= e($p['salary_month']) ?></td>
          <td class="text-mono"><?= money($p['amount']) ?></td>
          <td class="text-capitalize"><?= e(str_replace('_', ' ', $p['payout_method'])) ?></td>
          <td><?= e($p['recorded_by_name'] ?: '-') ?></td>
          <td class="text-mono"><?= fdate($p['paid_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
