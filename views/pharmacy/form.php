<?php $pageTitle = $medicine ? 'Edit Medicine' : 'Add Medicine'; $active = 'pharmacy'; $pageSub = 'Inventory item details'; ?>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="panel">
      <div class="panel-head"><h6><?= $medicine ? 'Edit medicine' : 'Add new medicine' ?></h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= $medicine ? url('pharmacy/update/' . $medicine['id']) : url('pharmacy/store') ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Medicine name</label>
            <input type="text" name="name" class="form-control" value="<?= e($medicine['name'] ?? '') ?>" required>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Category</label>
              <input type="text" name="category" class="form-control" value="<?= e($medicine['category'] ?? '') ?>" placeholder="Antibiotic, Analgesic…">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Manufacturer</label>
              <input type="text" name="manufacturer" class="form-control" value="<?= e($medicine['manufacturer'] ?? '') ?>">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Unit price</label>
              <input type="number" step="0.01" min="0" name="unit_price" class="form-control" value="<?= e($medicine['unit_price'] ?? 0) ?>">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Quantity</label>
              <input type="number" min="0" name="quantity" class="form-control" value="<?= e($medicine['quantity'] ?? 0) ?>">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Reorder level</label>
              <input type="number" min="0" name="reorder_level" class="form-control" value="<?= e($medicine['reorder_level'] ?? 10) ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Expiry date</label>
            <input type="date" name="expiry_date" class="form-control" value="<?= e($medicine['expiry_date'] ?? '') ?>">
          </div>
          <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-teal px-4"><?= $medicine ? 'Save changes' : 'Add medicine' ?></button>
            <a href="<?= url('pharmacy') ?>" class="btn btn-outline-teal px-4">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
