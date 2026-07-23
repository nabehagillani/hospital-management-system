<?php $pageTitle = 'Invoice #' . $bill['id']; $active = 'billing'; $pageSub = 'Invoice details & payments'; $balance = $bill['total_amount'] - $bill['paid_amount']; ?>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="panel">
      <div class="panel-head">
        <h6>Invoice #<?= $bill['id'] ?></h6>
        <?= statusBadge($bill['status']) ?>
      </div>
      <div class="panel-body">
        <div class="d-flex justify-content-between mb-4">
          <div>
            <div class="eyebrow">Billed to</div>
            <div class="fw-semibold"><?= e($bill['patient_name']) ?></div>
            <div class="text-secondary small"><?= e($bill['patient_phone'] ?: '') ?></div>
          </div>
          <div class="text-end">
            <div class="eyebrow">Invoice date</div>
            <div class="text-mono"><?= fdate($bill['created_at']) ?></div>
          </div>
        </div>
        <table class="table table-clean">
          <thead><tr><th>Description</th><th>Type</th><th class="text-end">Qty</th><th class="text-end">Unit</th><th class="text-end">Amount</th></tr></thead>
          <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><?= e($it['description']) ?></td>
              <td><span class="badge bg-secondary-subtle text-secondary border text-capitalize"><?= e(str_replace('_', ' ', $it['item_type'])) ?></span></td>
              <td class="text-end text-mono"><?= (int) $it['quantity'] ?></td>
              <td class="text-end text-mono"><?= money($it['unit_price']) ?></td>
              <td class="text-end text-mono"><?= money($it['amount']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
          <tfoot>
            <?php if (isset($bill['subtotal']) && (float) $bill['discount'] > 0): ?>
            <tr><th colspan="4">Subtotal</th><th class="text-end text-mono"><?= money($bill['subtotal']) ?></th></tr>
            <tr><th colspan="4">Discount</th><th class="text-end text-mono text-danger">- <?= money($bill['discount']) ?></th></tr>
            <?php endif; ?>
            <tr><th colspan="4">Total</th><th class="text-end text-mono"><?= money($bill['total_amount']) ?></th></tr>
            <tr><th colspan="4">Paid</th><th class="text-end text-mono text-success"><?= money($bill['paid_amount']) ?></th></tr>
            <tr><th colspan="4">Balance due</th><th class="text-end text-mono <?= $balance > 0 ? 'text-danger' : '' ?>"><?= money($balance) ?></th></tr>
          </tfoot>
        </table>

        <?php if (Auth::role() !== 'patient' && ((float) ($bill['doctor_share'] ?? 0) > 0 || (float) ($bill['hospital_share'] ?? 0) > 0)): ?>
        <div class="row g-2 mt-2">
          <div class="col-6">
            <div class="p-2 rounded-3" style="background:var(--teal-100);">
              <div class="eyebrow">Doctor's share</div>
              <div class="text-mono fw-semibold" style="color:var(--teal-700);"><?= money($bill['doctor_share']) ?></div>
            </div>
          </div>
          <div class="col-6">
            <div class="p-2 rounded-3" style="background:var(--gold-soft);">
              <div class="eyebrow">Hospital's share</div>
              <div class="text-mono fw-semibold" style="color:var(--gold);"><?= money($bill['hospital_share']) ?></div>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <?php if ($balance > 0 && Auth::role() !== 'patient'): ?>
    <div class="panel mb-3">
      <div class="panel-head"><h6>Record a payment</h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= url('billing/addPayment/' . $bill['id']) ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Amount received</label>
            <input type="number" step="0.01" min="0.01" max="<?= $balance ?>" name="amount" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-teal w-100">Record payment</button>
        </form>
      </div>
    </div>
    <?php endif; ?>

    <?php if ($balance > 0 && Auth::role() === 'patient'): ?>
    <div class="panel mb-3">
      <div class="panel-head"><h6><i class="fa-solid fa-credit-card me-1" style="color:var(--teal-600);"></i> Pay this bill</h6></div>
      <div class="panel-body">
        <p class="text-secondary small mb-3">Amount due: <strong class="text-mono"><?= money($balance) ?></strong></p>
        <form method="POST" action="<?= url('billing/addPayment/' . $bill['id']) ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="amount" value="<?= $balance ?>">
          <button type="submit" class="btn btn-teal w-100 py-2"><i class="fa-solid fa-lock me-1"></i> Pay <?= money($balance) ?> now</button>
        </form>
        <p class="text-secondary mt-2 mb-0" style="font-size:.72rem;">Simulated online payment — for a live deployment, wire this button to a real payment gateway (Stripe, JazzCash, Easypaisa, etc.).</p>
      </div>
    </div>
    <?php endif; ?>

    <?php if ($balance <= 0): ?>
    <div class="panel mb-3 p-3 text-center">
      <i class="fa-solid fa-circle-check mb-2" style="font-size:1.8rem;color:var(--teal-600);"></i>
      <div class="fw-semibold">This bill is fully paid</div>
      <div class="text-secondary small">Thank you!</div>
    </div>
    <?php endif; ?>

    <div class="panel">
      <div class="panel-body">
        <button onclick="window.print()" class="btn btn-outline-teal w-100"><i class="fa-solid fa-print me-1"></i> Print invoice</button>
        <a href="<?= url('billing') ?>" class="btn btn-outline-teal w-100 mt-2">Back to billing</a>
      </div>
    </div>
  </div>
</div>
