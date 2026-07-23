<?php $pageTitle = 'Write Prescription'; $active = 'appointments'; $pageSub = $appointment ? 'For ' . $appointment['patient_name'] : 'New prescription'; ?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="panel">
      <div class="panel-head"><h6>Prescription details</h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= url('prescription/store') ?>">
          <?= csrf_field() ?>
          <?php if ($appointment): ?>
            <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?>">
            <div class="alert" style="background:var(--surface-soft);border:1px solid var(--border);">
              Writing for <strong><?= e($appointment['patient_name']) ?></strong> — appointment on <?= fdate($appointment['appointment_date']) ?>
            </div>
            <input type="hidden" name="patient_id" value="<?= $appointment['patient_id'] ?>">
          <?php else: ?>
            <div class="mb-3">
              <label class="form-label">Patient</label>
              <select name="patient_id" class="form-select" required>
                <option value="">Select patient…</option>
                <?php foreach ((new Patient())->all('name ASC') as $p): ?>
                  <option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>

          <div class="mb-3">
            <label class="form-label">Diagnosis</label>
            <input type="text" name="diagnosis" class="form-control" placeholder="e.g. Acute bronchitis">
          </div>

          <label class="form-label">Medicines</label>
          <div id="medRows">
            <div class="row-item row g-2 mb-2">
              <div class="col-5"><input type="text" name="medicine_name[]" class="form-control" placeholder="Medicine name" list="medList"></div>
              <div class="col-3"><input type="text" name="dosage[]" class="form-control" placeholder="Dosage e.g. 1-0-1"></div>
              <div class="col-3"><input type="text" name="duration[]" class="form-control" placeholder="Duration e.g. 5 days"></div>
              <div class="col-1"><button type="button" class="btn btn-outline-teal w-100" data-repeat-remove><i class="fa-solid fa-xmark"></i></button></div>
            </div>
          </div>
          <datalist id="medList">
            <?php foreach ($medicines as $m): ?><option value="<?= e($m['name']) ?>"><?php endforeach; ?>
          </datalist>
          <button type="button" class="btn btn-sm btn-outline-teal mb-3" data-repeat-add="medRows"><i class="fa-solid fa-plus me-1"></i> Add medicine</button>

          <div class="mb-3">
            <label class="form-label">Additional notes</label>
            <textarea name="notes" class="form-control" rows="3" placeholder="Advice, follow-up instructions, etc."></textarea>
          </div>

          <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-teal px-4">Save prescription</button>
            <a href="<?= url('appointment') ?>" class="btn btn-outline-teal px-4">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
