<?php $pageTitle = 'Appointments'; $active = 'appointments'; $pageSub = 'Schedule & track patient visits'; $role = Auth::role(); ?>

<div class="panel">
  <div class="panel-head">
    <h6>All appointments <span class="text-secondary fw-normal">(<?= count($appointments) ?>)</span></h6>
    <?php if (in_array($role, ['admin','receptionist'])): ?>
    <a href="<?= url('appointment/create') ?>" class="btn btn-teal btn-sm"><i class="fa-solid fa-calendar-plus me-1"></i> New Appointment</a>
    <?php endif; ?>
  </div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($appointments)): ?>
        <tr><td colspan="7" class="empty-state"><i class="fa-solid fa-calendar-xmark d-block"></i>No appointments found</td></tr>
      <?php endif; ?>
      <?php foreach ($appointments as $a): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($a['patient_name']) ?></td>
          <td>Dr. <?= e($a['doctor_name']) ?><div class="text-secondary" style="font-size:.72rem;"><?= e($a['specialization']) ?></div></td>
          <td class="text-mono"><?= fdate($a['appointment_date']) ?></td>
          <td class="text-mono"><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
          <td style="font-size:.82rem;max-width:160px;" class="text-truncate"><?= e($a['reason'] ?: '-') ?></td>
          <td><?= statusBadge($a['status']) ?></td>
          <td class="text-end">
            <div class="dropdown">
              <button class="btn btn-sm btn-outline-teal dropdown-toggle" data-bs-toggle="dropdown">Update</button>
              <ul class="dropdown-menu dropdown-menu-end">
                <?php foreach (['pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'] as $val => $label): ?>
                <li>
                  <form method="POST" action="<?= url('appointment/updateStatus/' . $a['id']) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="<?= $val ?>">
                    <button class="dropdown-item <?= $a['status'] === $val ? 'active' : '' ?>"><?= $label ?></button>
                  </form>
                </li>
                <?php endforeach; ?>
                <?php if ($role === 'doctor' && $a['status'] !== 'completed'): ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= url('prescription/create/' . $a['id']) ?>"><i class="fa-solid fa-file-prescription me-1"></i> Write prescription</a></li>
                <?php endif; ?>
              </ul>
            </div>
            <?php if (in_array($role, ['admin','receptionist'])): ?>
            <form method="POST" action="<?= url('appointment/delete/' . $a['id']) ?>" class="d-inline" onsubmit="return confirm('Delete this appointment?');">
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
