<?php $pageTitle = 'Order Lab Test'; $active = 'lab'; $pageSub = 'Request a diagnostic test for a patient'; ?>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="panel">
      <div class="panel-head"><h6>Order a new lab test</h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= url('lab/storeReport') ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-select" required>
              <option value="">Select patient…</option>
              <?php foreach ($patients as $p): ?>
                <option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Test</label>
            <select name="test_id" class="form-select" required>
              <option value="">Select test…</option>
              <?php foreach ($tests as $t): ?>
                <option value="<?= $t['id'] ?>"><?= e($t['name']) ?> — <?= money($t['price']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php if (Auth::role() !== 'doctor'): ?>
          <div class="mb-3">
            <label class="form-label">Referring doctor (optional)</label>
            <select name="doctor_id" class="form-select">
              <option value="">None</option>
              <?php foreach ((new Doctor())->allWithUser() as $d): ?>
                <option value="<?= $d['id'] ?>">Dr. <?= e($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php endif; ?>
          <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-teal px-4">Order test</button>
            <a href="<?= url('lab') ?>" class="btn btn-outline-teal px-4">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
