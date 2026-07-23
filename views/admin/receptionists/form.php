<?php $pageTitle = $staff ? 'Edit Receptionist' : 'Add Receptionist'; $active = 'admin.receptionists'; $pageSub = 'Front-desk staff account'; ?>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="panel">
      <div class="panel-head"><h6><?= $staff ? 'Edit receptionist' : 'Add a new receptionist' ?></h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= $staff ? url('admin/receptionistsUpdate/' . $staff['id']) : url('admin/receptionistsStore') ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Full name</label>
            <input type="text" name="name" class="form-control" value="<?= e($staff['name'] ?? '') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= e($staff['email'] ?? '') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= e($staff['phone'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Login password <?= $staff ? '<span class="text-secondary fw-normal">(leave blank to keep unchanged)</span>' : '' ?></label>
            <input type="password" name="password" class="form-control" placeholder="<?= $staff ? '••••••••' : 'Default: Reception@123' ?>">
          </div>
          <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-teal px-4"><?= $staff ? 'Save changes' : 'Add receptionist' ?></button>
            <a href="<?= url('admin/receptionists') ?>" class="btn btn-outline-teal px-4">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
