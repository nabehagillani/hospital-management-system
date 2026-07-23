<?php $pageTitle = 'Patients'; $active = 'patients'; $pageSub = 'Patient records & medical history'; $role = Auth::role(); ?>

<div class="panel">
  <div class="panel-head">
    <h6>All patients <span class="text-secondary fw-normal">(<?= count($patients) ?>)</span></h6>
    <div class="d-flex gap-2">
      <form method="GET" action="<?= url('patient') ?>" class="d-flex">
        <input type="text" name="q" value="<?= e($term ?? '') ?>" class="form-control form-control-sm" placeholder="Search name / phone / email" style="width:230px;">
      </form>
      <?php if (in_array($role, ['admin','receptionist'])): ?>
      <a href="<?= url('patient/create') ?>" class="btn btn-teal btn-sm text-nowrap"><i class="fa-solid fa-plus me-1"></i> Register Patient</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Patient</th><th>Gender</th><th>Blood Group</th><th>Phone</th><th>Registered</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($patients)): ?>
        <tr><td colspan="6" class="empty-state"><i class="fa-solid fa-hospital-user d-block"></i>No patients found</td></tr>
      <?php endif; ?>
      <?php foreach ($patients as $p): ?>
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="avatar" style="width:32px;height:32px;font-size:.75rem;"><?= strtoupper(substr($p['name'],0,1)) ?></div>
              <div class="fw-semibold" style="font-size:.86rem;"><?= e($p['name']) ?></div>
            </div>
          </td>
          <td class="text-capitalize"><?= e($p['gender']) ?></td>
          <td><?= e($p['blood_group'] ?: '-') ?></td>
          <td><?= e($p['phone'] ?: '-') ?></td>
          <td class="text-mono"><?= fdate($p['created_at']) ?></td>
          <td class="text-end">
            <a href="<?= url('patient/show/' . $p['id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-eye"></i></a>
            <?php if (in_array($role, ['admin','receptionist'])): ?>
            <a href="<?= url('patient/edit/' . $p['id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-pen"></i></a>
            <?php endif; ?>
            <?php if ($role === 'admin'): ?>
            <form method="POST" action="<?= url('patient/delete/' . $p['id']) ?>" class="d-inline" onsubmit="return confirm('Delete this patient record?');">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-rose"><i class="fa-solid fa-trash"></i></button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
