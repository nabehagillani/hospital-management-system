<?php $pageTitle = 'Staff'; $active = 'admin.staff'; $pageSub = 'Nurses & support workers'; ?>

<div class="d-flex gap-2 mb-3">
  <a href="<?= url('admin/staffAttendance') ?>" class="btn btn-outline-teal btn-sm"><i class="fa-solid fa-clock me-1"></i> Attendance</a>
  <a href="<?= url('admin/staffSalary') ?>" class="btn btn-outline-teal btn-sm"><i class="fa-solid fa-money-check-dollar me-1"></i> Salary / Payroll</a>
</div>

<div class="panel">
  <div class="panel-head">
    <h6>All staff <span class="text-secondary fw-normal">(<?= count($staffMembers) ?>)</span></h6>
    <a href="<?= url('admin/staffCreate') ?>" class="btn btn-teal btn-sm"><i class="fa-solid fa-plus me-1"></i> Add Staff Member</a>
  </div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Name</th><th>Role</th><th>Designation</th><th>Department</th><th>Shift</th><th>Salary</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($staffMembers)): ?>
        <tr><td colspan="8" class="empty-state"><i class="fa-solid fa-user-nurse d-block"></i>No nurses or support staff added yet</td></tr>
      <?php endif; ?>
      <?php foreach ($staffMembers as $s): ?>
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="avatar" style="width:32px;height:32px;font-size:.75rem;"><?= strtoupper(substr($s['name'],0,1)) ?></div>
              <div class="fw-semibold" style="font-size:.86rem;"><?= e($s['name']) ?></div>
            </div>
          </td>
          <td class="text-capitalize">
            <span class="badge bg-<?= $s['role'] === 'nurse' ? 'info-subtle text-info' : 'secondary-subtle text-secondary' ?> border">
              <i class="fa-solid <?= $s['role'] === 'nurse' ? 'fa-user-nurse' : 'fa-user-gear' ?> me-1"></i><?= e($s['role']) ?>
            </span>
          </td>
          <td><?= e($s['designation'] ?: '-') ?></td>
          <td><?= e($s['department'] ?: '-') ?></td>
          <td class="text-capitalize"><?= $s['shift'] ? '<span class="badge bg-teal-100 text-teal-700 border" style="background:var(--teal-100);color:var(--teal-700);">' . e($s['shift']) . '</span>' : '-' ?></td>
          <td class="text-mono"><?= $s['salary'] !== null ? money($s['salary']) : '-' ?></td>
          <td><?= statusBadge($s['status']) ?></td>
          <td class="text-end">
            <a href="<?= url('admin/staffEdit/' . $s['id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-pen"></i></a>
            <form method="POST" action="<?= url('admin/staffDelete/' . $s['id']) ?>" class="d-inline" onsubmit="return confirm('Remove this staff member?');">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-rose"><i class="fa-solid fa-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
