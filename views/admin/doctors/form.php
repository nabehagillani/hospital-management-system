<?php $pageTitle = $doctor ? 'Edit Doctor' : 'Add Doctor'; $active = 'admin.doctors'; $pageSub = 'Doctor profile details'; ?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="panel">
      <div class="panel-head"><h6><?= $doctor ? 'Edit doctor profile' : 'Add a new doctor' ?></h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= $doctor ? url('admin/doctorsUpdate/' . $doctor['id']) : url('admin/doctorsStore') ?>">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Full name</label>
              <input type="text" name="name" class="form-control" value="<?= e($doctor['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= e($doctor['email'] ?? '') ?>" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= e($doctor['phone'] ?? '') ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Specialization</label>
              <input type="text" name="specialization" class="form-control" value="<?= e($doctor['specialization'] ?? '') ?>" required placeholder="e.g. Cardiologist">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Qualification</label>
              <input type="text" name="qualification" class="form-control" value="<?= e($doctor['qualification'] ?? '') ?>" placeholder="MBBS, FCPS">
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label">Experience (years)</label>
              <input type="number" min="0" name="experience_years" class="form-control" value="<?= e($doctor['experience_years'] ?? 0) ?>">
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label">Consultation fee</label>
              <input type="number" min="0" step="0.01" name="consultation_fee" class="form-control" value="<?= e($doctor['consultation_fee'] ?? 0) ?>">
            </div>
            <div class="col-md-2 mb-3">
              <label class="form-label">Doctor's share %</label>
              <input type="number" min="0" max="100" step="1" name="doctor_share_percent" class="form-control" value="<?= e($doctor['doctor_share_percent'] ?? 70) ?>">
            </div>
          </div>
          <div class="alert py-2 mb-3" style="background:var(--surface-soft);border:1px solid var(--border);font-size:.8rem;">
            <i class="fa-solid fa-circle-info me-1" style="color:var(--teal-600);"></i>
            On a <?= money($doctor['consultation_fee'] ?? 0) ?> consultation fee at <strong><?= e($doctor['doctor_share_percent'] ?? 70) ?>%</strong>, the doctor receives the share and the hospital keeps the rest — this is calculated automatically on every consultation bill item. Adjust anytime; it only affects future bills.
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Available days</label>
              <input type="text" name="available_days" class="form-control" value="<?= e($doctor['available_days'] ?? '') ?>" placeholder="Mon,Tue,Wed">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Available time</label>
              <input type="text" name="available_time" class="form-control" value="<?= e($doctor['available_time'] ?? '') ?>" placeholder="09:00-14:00">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Room no.</label>
              <input type="text" name="room_no" class="form-control" value="<?= e($doctor['room_no'] ?? '') ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Login password <?= $doctor ? '<span class="text-secondary fw-normal">(leave blank to keep unchanged)</span>' : '' ?></label>
            <input type="password" name="password" class="form-control" placeholder="<?= $doctor ? '••••••••' : 'Default: Doctor@123' ?>">
          </div>
          <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-teal px-4"><?= $doctor ? 'Save changes' : 'Add doctor' ?></button>
            <a href="<?= url('admin/doctors') ?>" class="btn btn-outline-teal px-4">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
