<?php $pageTitle = 'My Prescriptions'; $active = 'patient.prescriptions'; $pageSub = 'Prescriptions issued by your doctors'; ?>

<div class="panel">
  <div class="panel-head"><h6>All prescriptions <span class="text-secondary fw-normal">(<?= count($prescriptions) ?>)</span></h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Doctor</th><th>Diagnosis</th><th>Date</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($prescriptions)): ?>
        <tr><td colspan="4" class="empty-state"><i class="fa-solid fa-file-prescription d-block"></i>No prescriptions on file yet</td></tr>
      <?php endif; ?>
      <?php foreach ($prescriptions as $p): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;">Dr. <?= e($p['doctor_name']) ?></td>
          <td><?= e($p['diagnosis'] ?: '-') ?></td>
          <td class="text-mono"><?= fdate($p['created_at']) ?></td>
          <td class="text-end"><a href="<?= url('prescription/show/' . $p['id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-eye"></i></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
