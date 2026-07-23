<?php $pageTitle = $member ? 'Edit Staff Member' : 'Add Staff Member'; $active = 'admin.staff'; $pageSub = 'Nurse or support worker account'; ?>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="panel">
      <div class="panel-head"><h6><?= $member ? 'Edit staff member' : 'Add a new nurse or support worker' ?></h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= $member ? url('admin/staffUpdate/' . $member['id']) : url('admin/staffStore') ?>">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-8 mb-3">
              <label class="form-label">Full name</label>
              <input type="text" name="name" class="form-control" value="<?= e($member['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Role</label>
              <select name="role" class="form-select">
                <option value="nurse" <?= ($member['role'] ?? '') === 'nurse' ? 'selected' : '' ?>>Nurse</option>
                <option value="staff" <?= ($member['role'] ?? 'staff') === 'staff' ? 'selected' : '' ?>>Support Staff</option>
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= e($member['email'] ?? '') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= e($member['phone'] ?? '') ?>">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Designation</label>
              <input type="text" name="designation" class="form-control" value="<?= e($member['designation'] ?? '') ?>" placeholder="e.g. Staff Nurse, Lab Technician, Ward Boy">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Department</label>
              <input type="text" name="department" class="form-control" value="<?= e($member['department'] ?? '') ?>" placeholder="e.g. ICU, OPD, Laboratory">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Shift</label>
              <select name="shift" class="form-select">
                <option value="">Not set</option>
                <option value="day" <?= ($member['shift'] ?? '') === 'day' ? 'selected' : '' ?>>Day</option>
                <option value="night" <?= ($member['shift'] ?? '') === 'night' ? 'selected' : '' ?>>Night</option>
                <option value="morning" <?= ($member['shift'] ?? '') === 'morning' ? 'selected' : '' ?>>Morning</option>
                <option value="evening" <?= ($member['shift'] ?? '') === 'evening' ? 'selected' : '' ?>>Evening</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Monthly salary</label>
              <input type="number" step="0.01" min="0" name="salary" class="form-control" value="<?= e($member['salary'] ?? '') ?>" placeholder="e.g. 40000">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Joining date</label>
              <input type="date" name="joining_date" class="form-control" value="<?= e($member['joining_date'] ?? '') ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Duties / responsibilities</label>
            <textarea name="duties" class="form-control" rows="3" placeholder="e.g. Monitor patient vitals, administer medication, assist doctors during rounds…"><?= e($member['duties'] ?? '') ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Login password <?= $member ? '<span class="text-secondary fw-normal">(leave blank to keep unchanged)</span>' : '' ?></label>
            <input type="password" name="password" class="form-control" placeholder="<?= $member ? '••••••••' : 'Default: Staff@123' ?>">
          </div>
          <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-teal px-4"><?= $member ? 'Save changes' : 'Add staff member' ?></button>
            <a href="<?= url('admin/staff') ?>" class="btn btn-outline-teal px-4">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
