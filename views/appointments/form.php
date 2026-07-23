<?php $pageTitle = 'New Appointment'; $active = 'appointments'; $pageSub = 'Book a patient with a doctor'; ?>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="panel">
      <div class="panel-head"><h6>Book new appointment</h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= url('appointment/store') ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-select" required>
              <option value="">Select patient…</option>
              <?php foreach ($patients as $p): ?>
                <option value="<?= $p['id'] ?>"><?= e($p['name']) ?> <?= $p['phone'] ? '· ' . e($p['phone']) : '' ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-select" required>
              <option value="">Select doctor…</option>
              <?php foreach ($doctors as $d): ?>
                <option value="<?= $d['id'] ?>">Dr. <?= e($d['name']) ?> — <?= e($d['specialization']) ?> (<?= money($d['consultation_fee']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Date</label>
              <input type="date" name="appointment_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Time</label>
              <input type="time" name="appointment_time" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Reason for visit</label>
            <textarea name="reason" class="form-control" rows="3" placeholder="e.g. Follow-up checkup, chest pain, routine visit…"></textarea>
          </div>
          <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-teal px-4">Book appointment</button>
            <a href="<?= url('appointment') ?>" class="btn btn-outline-teal px-4">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
