<?php $pageTitle = 'Generate Bill'; $active = 'billing'; $pageSub = 'Create a new invoice'; ?>

<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="panel">
      <div class="panel-head"><h6>New invoice</h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= url('billing/store') ?>">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-8 mb-3">
              <label class="form-label">Patient</label>
              <select name="patient_id" class="form-select" required>
                <option value="">Select patient…</option>
                <?php foreach ($patients as $p): ?>
                  <option value="<?= $p['id'] ?>"><?= e($p['name']) ?> <?= $p['phone'] ? '· ' . e($p['phone']) : '' ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Payment method</label>
              <select name="payment_method" class="form-select">
                <option value="cash">Cash</option>
                <option value="card">Card</option>
                <option value="online">Online</option>
              </select>
            </div>
          </div>

          <label class="form-label">Bill items</label>
          <div id="billRows">
            <div class="row-item row g-2 mb-2 align-items-center">
              <div class="col-md-2">
                <select name="item_type[]" class="form-select item-type-select">
                  <option value="consultation">Consultation</option>
                  <option value="medicine">Medicine</option>
                  <option value="lab_test">Lab test</option>
                  <option value="room_charge">Room charge</option>
                  <option value="other" selected>Other</option>
                </select>
              </div>
              <div class="col-md-3 item-doctor-wrap" style="display:none;">
                <select name="doctor_id[]" class="form-select item-doctor">
                  <option value="">Doctor…</option>
                  <?php foreach ($doctors as $d): ?>
                    <option value="<?= $d['id'] ?>" data-fee="<?= $d['consultation_fee'] ?>">Dr. <?= e($d['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-3 item-medicine-wrap" style="display:none;">
                <select name="medicine_id[]" class="form-select item-medicine">
                  <option value="">Medicine…</option>
                  <?php foreach ($medicines as $m): ?>
                    <option value="<?= $m['id'] ?>" data-price="<?= $m['unit_price'] ?>" data-stock="<?= $m['quantity'] ?>"><?= e($m['name']) ?> (stock: <?= $m['quantity'] ?>)</option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col item-desc-wrap">
                <input type="text" name="description[]" class="form-control item-desc" placeholder="Description">
              </div>
              <div class="col-md-1">
                <input type="number" min="1" name="quantity[]" class="form-control item-qty" value="1" title="Quantity">
              </div>
              <div class="col-md-2">
                <input type="number" step="0.01" min="0" name="unit_price[]" class="form-control item-price" placeholder="Unit price">
              </div>
              <div class="col-md-1"><button type="button" class="btn btn-outline-teal w-100" data-repeat-remove><i class="fa-solid fa-xmark"></i></button></div>
            </div>
          </div>
          <button type="button" class="btn btn-sm btn-outline-teal mb-3" data-repeat-add="billRows"><i class="fa-solid fa-plus me-1"></i> Add item</button>

          <div class="row justify-content-end">
            <div class="col-md-4 mb-3">
              <label class="form-label">Discount</label>
              <input type="number" step="0.01" min="0" name="discount" class="form-control" value="0">
            </div>
          </div>

          <div class="d-flex gap-2 mt-2">
            <button type="submit" class="btn btn-teal px-4">Generate bill</button>
            <a href="<?= url('billing') ?>" class="btn btn-outline-teal px-4">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function wireBillRow(row) {
  const typeSelect = row.querySelector('.item-type-select');
  const doctorWrap = row.querySelector('.item-doctor-wrap');
  const medicineWrap = row.querySelector('.item-medicine-wrap');
  const descInput = row.querySelector('.item-desc');
  const priceInput = row.querySelector('.item-price');
  const doctorSelect = row.querySelector('.item-doctor');
  const medicineSelect = row.querySelector('.item-medicine');

  function refresh() {
    const type = typeSelect.value;
    doctorWrap.style.display = type === 'consultation' ? '' : 'none';
    medicineWrap.style.display = type === 'medicine' ? '' : 'none';
  }
  typeSelect.addEventListener('change', refresh);
  refresh();

  doctorSelect.addEventListener('change', function () {
    const opt = doctorSelect.selectedOptions[0];
    if (opt && opt.dataset.fee) {
      priceInput.value = opt.dataset.fee;
      descInput.value = 'Consultation Fee — ' + opt.textContent.trim();
    }
  });

  medicineSelect.addEventListener('change', function () {
    const opt = medicineSelect.selectedOptions[0];
    if (opt && opt.dataset.price) {
      priceInput.value = opt.dataset.price;
      descInput.value = opt.textContent.replace(/\s*\(stock:.*\)/, '').trim();
    }
  });
}

document.querySelectorAll('#billRows .row-item').forEach(wireBillRow);

const billRowsContainer = document.getElementById('billRows');
const observer = new MutationObserver((mutations) => {
  mutations.forEach((m) => {
    m.addedNodes.forEach((node) => {
      if (node.nodeType === 1 && node.classList.contains('row-item')) {
        wireBillRow(node);
      }
    });
  });
});
observer.observe(billRowsContainer, { childList: true });
</script>
