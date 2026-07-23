<?php $pageTitle = 'Doctors'; $active = 'admin.doctors'; $pageSub = 'Manage doctor profiles & schedules'; ?>

<div class="panel">
  <div class="panel-head">
    <h6>All doctors <span class="text-secondary fw-normal">(<?= count($doctors) ?>)</span></h6>
    <a href="<?= url('admin/doctorsCreate') ?>" class="btn btn-teal btn-sm"><i class="fa-solid fa-plus me-1"></i> Add Doctor</a>
  </div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Doctor</th><th>Specialization</th><th>Experience</th><th>Fee</th><th>Split</th><th>Availability</th><th>Room</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($doctors)): ?>
        <tr><td colspan="7" class="empty-state"><i class="fa-solid fa-user-doctor d-block"></i>No doctors added yet</td></tr>
      <?php endif; ?>
      <?php foreach ($doctors as $d): ?>
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="avatar" style="width:32px;height:32px;font-size:.75rem;"><?= strtoupper(substr($d['name'],0,1)) ?></div>
              <div>
                <div class="fw-semibold" style="font-size:.86rem;">Dr. <?= e($d['name']) ?></div>
                <div class="text-secondary" style="font-size:.75rem;"><?= e($d['email']) ?></div>
              </div>
            </div>
          </td>
          <td><?= e($d['specialization']) ?></td>
          <td class="text-mono"><?= (int)$d['experience_years'] ?> yrs</td>
          <td class="text-mono"><?= money($d['consultation_fee']) ?></td>
          <td style="font-size:.8rem;"><?= e($d['available_days'] ?: '-') ?><br><span class="text-secondary"><?= e($d['available_time'] ?: '') ?></span></td>
          <td><?= e($d['room_no'] ?: '-') ?></td>
          <td class="text-end">
            <a href="<?= url('admin/doctorsEdit/' . $d['id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-pen"></i></a>
            <form method="POST" action="<?= url('admin/doctorsDelete/' . $d['id']) ?>" class="d-inline" onsubmit="return confirm('Remove this doctor?');">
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
