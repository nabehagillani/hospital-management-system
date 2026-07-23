<?php $pageTitle = 'Billing'; $active = 'billing'; $pageSub = 'Invoices & payment tracking'; ?>

<div class="panel">
  <div class="panel-head">
    <h6>All bills <span class="text-secondary fw-normal">(<?= count($bills) ?>)</span></h6>
    <a href="<?= url('billing/create') ?>" class="btn btn-teal btn-sm"><i class="fa-solid fa-plus me-1"></i> Generate Bill</a>
  </div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>#</th><th>Patient</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th>Date</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($bills)): ?>
        <tr><td colspan="8" class="empty-state"><i class="fa-solid fa-file-invoice-dollar d-block"></i>No bills generated yet</td></tr>
      <?php endif; ?>
      <?php foreach ($bills as $b): ?>
        <tr>
          <td class="text-mono">#<?= $b['id'] ?></td>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($b['patient_name']) ?></td>
          <td class="text-mono"><?= money($b['total_amount']) ?></td>
          <td class="text-mono"><?= money($b['paid_amount']) ?></td>
          <td class="text-mono"><?= money($b['total_amount'] - $b['paid_amount']) ?></td>
          <td><?= statusBadge($b['status']) ?></td>
          <td class="text-mono"><?= fdate($b['created_at']) ?></td>
          <td class="text-end"><a href="<?= url('billing/show/' . $b['id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-eye"></i></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
