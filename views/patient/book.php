<?php $pageTitle = 'Book Appointment'; $active = 'patient.book'; $pageSub = 'Choose a doctor and a convenient time'; ?>

<div class="row g-3 mb-3">
  <?php foreach ($doctors as $d): ?>
  <div class="col-md-4">
    <label class="d-block panel p-3 h-100" style="cursor:pointer;">
      <input type="radio" name="doctor_pick" class="d-none doctor-pick-radio" value="<?= $d['id'] ?>">
      <div class="d-flex align-items-center gap-2 mb-2">
        <div class="avatar" style="width:38px;height:38px;font-size:.85rem;"><?= strtoupper(substr($d['name'],0,1)) ?></div>
        <div>
          <div class="fw-semibold" style="font-size:.9rem;">Dr. <?= e($d['name']) ?></div>
          <div class="small text-secondary"><?= e($d['specialization']) ?></div>
        </div>
      </div>
      <div class="small text-secondary mb-1"><i class="fa-regular fa-clock me-1"></i> <?= e($d['available_days'] ?: 'Flexible') ?> · <?= e($d['available_time'] ?: '') ?></div>
      <div class="text-mono fw-semibold" style="color:var(--teal-700);"><?= money($d['consultation_fee']) ?></div>
    </label>
  </div>
  <?php endforeach; ?>
</div>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="panel">
      <div class="panel-head"><h6>Appointment details</h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= url('patientPortal/book') ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" id="doctorSelect" class="form-select" required>
              <option value="">Select doctor…</option>
              <?php foreach ($doctors as $d): ?>
                <option value="<?= $d['id'] ?>">Dr. <?= e($d['name']) ?> — <?= e($d['specialization']) ?></option>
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
            <textarea name="reason" class="form-control" rows="3" placeholder="Briefly describe your symptoms or reason for the visit…"></textarea>
          </div>
          <button type="submit" class="btn btn-teal w-100">Request appointment</button>
          <p class="text-secondary small text-center mt-2 mb-0">Your appointment will be marked pending until confirmed by our staff.</p>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.doctor-pick-radio').forEach(function(r){});
document.querySelectorAll('label.panel').forEach(function(label){
  label.addEventListener('click', function(){
    const val = this.querySelector('.doctor-pick-radio').value;
    document.getElementById('doctorSelect').value = val;
    document.querySelectorAll('label.panel').forEach(l => l.style.boxShadow = '');
    this.style.boxShadow = '0 0 0 2px var(--teal-600)';
  });
});
</script>
