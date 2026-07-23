<?php $pageTitle = $patient ? 'Edit Patient' : 'Register Patient'; $active = 'patients'; $pageSub = 'Patient information'; ?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="panel">
      <div class="panel-head"><h6><?= $patient ? 'Edit patient record' : 'Register a new patient' ?></h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= $patient ? url('patient/update/' . $patient['id']) : url('patient/store') ?>">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Full name</label>
              <input type="text" name="name" class="form-control" value="<?= e($patient['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-select">
                <option value="male" <?= ($patient['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                <option value="female" <?= ($patient['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
                <option value="other" <?= ($patient['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label">Date of birth</label>
              <input type="date" name="dob" class="form-control" value="<?= e($patient['dob'] ?? '') ?>">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= e($patient['phone'] ?? '') ?>">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= e($patient['email'] ?? '') ?>">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Blood group</label>
              <input type="text" name="blood_group" class="form-control" value="<?= e($patient['blood_group'] ?? '') ?>" placeholder="O+">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="<?= e($patient['address'] ?? '') ?>">
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Guardian name</label>
              <input type="text" name="guardian_name" class="form-control" value="<?= e($patient['guardian_name'] ?? '') ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Blood pressure</label>
              <input type="text" name="blood_pressure" class="form-control" value="<?= e($patient['blood_pressure'] ?? '') ?>" placeholder="120/80">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Known allergies</label>
            <input type="text" name="allergies" class="form-control" value="<?= e($patient['allergies'] ?? '') ?>">
          </div>
          <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-teal px-4"><?= $patient ? 'Save changes' : 'Register patient' ?></button>
            <a href="<?= url('patient') ?>" class="btn btn-outline-teal px-4">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
