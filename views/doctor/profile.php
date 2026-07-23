<?php $pageTitle = 'My Profile'; $active = 'doctor.profile'; $pageSub = 'Manage your professional details'; ?>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="panel">
      <div class="panel-head"><h6>Profile settings</h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= url('doctorPortal/profile') ?>">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Full name</label>
              <input type="text" name="name" class="form-control" value="<?= e($doctor['name']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= e($doctor['phone']) ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Email <span class="text-secondary fw-normal">(read-only)</span></label>
            <input type="email" class="form-control" value="<?= e($doctor['email']) ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label">Qualification</label>
            <input type="text" name="qualification" class="form-control" value="<?= e($doctor['qualification']) ?>">
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Available days</label>
              <input type="text" name="available_days" class="form-control" value="<?= e($doctor['available_days']) ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Available time</label>
              <input type="text" name="available_time" class="form-control" value="<?= e($doctor['available_time']) ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Consultation fee</label>
            <input type="number" step="0.01" name="consultation_fee" class="form-control" value="<?= e($doctor['consultation_fee']) ?>">
          </div>
          <button type="submit" class="btn btn-teal px-4">Save changes</button>
        </form>
      </div>
    </div>
  </div>
</div>
