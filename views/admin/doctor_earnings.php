<?php $pageTitle = 'Doctor Earnings'; $active = 'admin.doctorEarnings'; $pageSub = 'Fee-split breakdown & payout tracking'; ?>

<?php
  $grandDoctor = array_sum(array_column($earnings, 'total_doctor_share'));
  $grandHospital = array_sum(array_column($earnings, 'total_hospital_share'));
  $grandPending = array_sum(array_column($earnings, 'pending_balance'));
?>

<div class="row g-3 mb-3">
  <div class="col-md-4">
    <div class="vital-card" style="--bar: var(--teal-600);">
      <div class="card-top"><div class="icon-tile"><i class="fa-solid fa-user-doctor"></i></div></div>
      <div class="value"><?= money($grandDoctor) ?></div>
      <div class="label">Total earned by doctors (lifetime)</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="vital-card" style="--bar: var(--gold);">
      <div class="card-top"><div class="icon-tile"><i class="fa-solid fa-hospital"></i></div></div>
      <div class="value"><?= money($grandHospital) ?></div>
      <div class="label">Total retained by hospital</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="vital-card" style="--bar: var(--rose);">
      <div class="card-top"><div class="icon-tile"><i class="fa-solid fa-hourglass-half"></i></div></div>
      <div class="value"><?= money($grandPending) ?></div>
      <div class="label">Still owed to doctors (unpaid)</div>
    </div>
  </div>
</div>

<div class="panel mb-3">
  <div class="panel-head"><h6>Per-doctor breakdown</h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Doctor</th><th>Share %</th><th>Consultations</th><th>Total Earned</th><th>Paid Out</th><th>Pending</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($earnings)): ?>
        <tr><td colspan="7" class="empty-state"><i class="fa-solid fa-sack-dollar d-block"></i>No consultation billing recorded yet</td></tr>
      <?php endif; ?>
      <?php foreach ($earnings as $e): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;">Dr. <?= e($e['name']) ?><div class="text-secondary" style="font-size:.72rem;"><?= e($e['specialization']) ?></div></td>
          <td class="text-mono"><?= e($e['doctor_share_percent']) ?>%</td>
          <td class="text-mono"><?= (int) $e['consultation_count'] ?></td>
          <td class="text-mono" style="color:var(--teal-700);font-weight:600;"><?= money($e['total_doctor_share']) ?></td>
          <td class="text-mono"><?= money($e['total_paid_out']) ?></td>
          <td class="text-mono <?= $e['pending_balance'] > 0 ? 'text-danger fw-semibold' : '' ?>"><?= money($e['pending_balance']) ?></td>
          <td class="text-end">
            <?php if ($e['pending_balance'] > 0): ?>
            <button class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#payoutModal<?= $e['id'] ?>">Record Payout</button>
            <?php endif; ?>
          </td>
        </tr>

        <div class="modal fade" id="payoutModal<?= $e['id'] ?>" tabindex="-1">
          <div class="modal-dialog"><div class="modal-content">
            <form method="POST" action="<?= url('admin/doctorPayoutStore') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="doctor_id" value="<?= $e['id'] ?>">
              <div class="modal-header">
                <h5 class="modal-title">Pay Dr. <?= e($e['name']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <p class="text-secondary small">Pending balance: <strong><?= money($e['pending_balance']) ?></strong></p>
                <div class="mb-3">
                  <label class="form-label">Amount</label>
                  <input type="number" step="0.01" min="0.01" max="<?= $e['pending_balance'] ?>" name="amount" class="form-control" value="<?= $e['pending_balance'] ?>" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Payout method</label>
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
                  <input type="text" name="note" class="form-control" placeholder="e.g. July settlement">
                </div>
              </div>
              <div class="modal-footer"><button class="btn btn-teal">Record payout</button></div>
            </form>
          </div></div>
        </div>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><h6>Recent payouts</h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Doctor</th><th>Amount</th><th>Method</th><th>Note</th><th>Recorded by</th><th>Date</th></tr></thead>
      <tbody>
      <?php if (empty($recentPayouts)): ?>
        <tr><td colspan="6" class="empty-state">No payouts recorded yet</td></tr>
      <?php endif; ?>
      <?php foreach ($recentPayouts as $p): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;">Dr. <?= e($p['doctor_name']) ?></td>
          <td class="text-mono"><?= money($p['amount']) ?></td>
          <td class="text-capitalize"><?= e(str_replace('_', ' ', $p['payout_method'])) ?></td>
          <td style="font-size:.82rem;"><?= e($p['note'] ?: '-') ?></td>
          <td><?= e($p['recorded_by_name'] ?: '-') ?></td>
          <td class="text-mono"><?= fdate($p['paid_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<p class="text-secondary small mt-3"><i class="fa-solid fa-circle-info me-1"></i> Only <strong>consultation</strong> bill items linked to a doctor count toward this split. Medicine, lab, and room-charge line items are counted entirely as hospital revenue. Adjust a doctor's share percentage from their profile in <a href="<?= url('admin/doctors') ?>" style="color:var(--teal-700);">Doctors</a>.</p>
