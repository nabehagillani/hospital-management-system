<?php $pageTitle = 'My Appointments'; $active = 'patient.appointments'; $pageSub = 'Your visit history & upcoming schedule'; ?>

<div class="panel">
  <div class="panel-head">
    <h6>All appointments <span class="text-secondary fw-normal">(<?= count($appointments) ?>)</span></h6>
    <a href="<?= url('patientPortal/book') ?>" class="btn btn-teal btn-sm"><i class="fa-solid fa-calendar-plus me-1"></i> Book New</a>
  </div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
      <tbody>
      <?php if (empty($appointments)): ?>
        <tr><td colspan="5" class="empty-state"><i class="fa-solid fa-calendar-xmark d-block"></i>No appointments yet</td></tr>
      <?php endif; ?>
      <?php foreach ($appointments as $a): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;">Dr. <?= e($a['doctor_name']) ?></td>
          <td><?= e($a['specialization']) ?></td>
          <td class="text-mono"><?= fdate($a['appointment_date']) ?></td>
          <td class="text-mono"><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
          <td><?= statusBadge($a['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
