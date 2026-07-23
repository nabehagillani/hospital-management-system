<?php $pageTitle = 'My Profile'; $active = 'patient.profile'; $pageSub = 'Manage your personal information'; ?>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="panel">
      <div class="panel-head"><h6>Profile settings</h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= url('patientPortal/profile') ?>">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Full name</label>
              <input type="text" name="name" class="form-control" value="<?= e($patient['name']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= e($patient['phone']) ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="<?= e($patient['address']) ?>">
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Blood group</label>
              <input type="text" name="blood_group" class="form-control" value="<?= e($patient['blood_group']) ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Known allergies</label>
              <input type="text" name="allergies" class="form-control" value="<?= e($patient['allergies']) ?>">
            </div>
          </div>
          <button type="submit" class="btn btn-teal px-4">Save changes</button>
        </form>
      </div>
    </div>
  </div>
</div>
