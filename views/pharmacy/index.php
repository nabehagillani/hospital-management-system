<?php $pageTitle = 'Pharmacy'; $active = 'pharmacy'; $pageSub = 'Medicine inventory management'; ?>

<?php if (!empty($lowStock)): ?>
<div class="alert d-flex align-items-center gap-2 mb-3" style="background:var(--gold-soft); color:#7A5314; border:1px solid #EAD3A0;">
  <i class="fa-solid fa-triangle-exclamation"></i>
  <div><strong><?= count($lowStock) ?> medicine(s)</strong> are at or below their reorder level. Restock soon.</div>
</div>
<?php endif; ?>

<div class="panel">
  <div class="panel-head">
    <h6>Inventory <span class="text-secondary fw-normal">(<?= count($medicines) ?>)</span></h6>
    <div class="d-flex gap-2">
      <form method="GET" action="<?= url('pharmacy') ?>">
        <input type="text" name="q" value="<?= e($term ?? '') ?>" class="form-control form-control-sm" placeholder="Search medicine…" style="width:200px;">
      </form>
      <a href="<?= url('pharmacy/create') ?>" class="btn btn-teal btn-sm text-nowrap"><i class="fa-solid fa-plus me-1"></i> Add Medicine</a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Medicine</th><th>Category</th><th>Manufacturer</th><th>Price</th><th>Stock</th><th>Expiry</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($medicines)): ?>
        <tr><td colspan="7" class="empty-state"><i class="fa-solid fa-prescription-bottle-medical d-block"></i>No medicines in inventory</td></tr>
      <?php endif; ?>
      <?php foreach ($medicines as $m): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($m['name']) ?></td>
          <td><?= e($m['category'] ?: '-') ?></td>
          <td><?= e($m['manufacturer'] ?: '-') ?></td>
          <td class="text-mono"><?= money($m['unit_price']) ?></td>
          <td class="text-mono <?= $m['quantity'] <= $m['reorder_level'] ? 'text-danger fw-semibold' : '' ?>"><?= $m['quantity'] ?></td>
          <td class="text-mono"><?= fdate($m['expiry_date']) ?></td>
          <td class="text-end">
            <div class="dropdown d-inline">
              <button class="btn btn-sm btn-outline-teal dropdown-toggle" data-bs-toggle="dropdown"><i class="fa-solid fa-boxes-stacked"></i></button>
              <div class="dropdown-menu dropdown-menu-end p-3" style="width:220px;">
                <form method="POST" action="<?= url('pharmacy/stockIn/' . $m['id']) ?>">
                  <?= csrf_field() ?>
                  <label class="form-label small">Add stock (units)</label>
                  <div class="input-group input-group-sm">
                    <input type="number" min="1" name="quantity" class="form-control" required>
                    <button class="btn btn-teal">Add</button>
                  </div>
                </form>
              </div>
            </div>
            <a href="<?= url('pharmacy/edit/' . $m['id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-pen"></i></a>
            <form method="POST" action="<?= url('pharmacy/delete/' . $m['id']) ?>" class="d-inline" onsubmit="return confirm('Remove this medicine?');">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-rose"><i class="fa-solid fa-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
