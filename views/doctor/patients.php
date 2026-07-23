<?php $pageTitle = 'My Patients'; $active = 'doctor.patients'; $pageSub = 'Patients you have treated'; ?>

<div class="panel">
  <div class="panel-head"><h6>Patients seen <span class="text-secondary fw-normal">(<?= count($patients) ?>)</span></h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Patient</th><th>Phone</th><th>Last visit</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($patients)): ?>
        <tr><td colspan="5" class="empty-state"><i class="fa-solid fa-hospital-user d-block"></i>No patients yet</td></tr>
      <?php endif; ?>
      <?php foreach ($patients as $p): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($p['patient_name']) ?></td>
          <td><?= e($p['patient_phone'] ?: '-') ?></td>
          <td class="text-mono"><?= fdate($p['appointment_date']) ?></td>
          <td><?= statusBadge($p['status']) ?></td>
          <td class="text-end"><a href="<?= url('patient/show/' . $p['patient_id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-eye"></i></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
