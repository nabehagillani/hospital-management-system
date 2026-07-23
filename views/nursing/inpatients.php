<?php $pageTitle = 'In-Patients'; $active = 'nursing.inpatients'; $pageSub = 'Ward-wise list of admitted patients'; ?>

<?php if (empty($byWard)): ?>
  <div class="panel"><div class="empty-state"><i class="fa-solid fa-bed-pulse d-block"></i>No patients currently admitted.</div></div>
<?php endif; ?>

<?php foreach ($byWard as $wardName => $patientsInWard): ?>
<div class="panel mb-3">
  <div class="panel-head"><h6><i class="fa-solid fa-hospital me-1" style="color:var(--teal-600);"></i> <?= e($wardName) ?> <span class="text-secondary fw-normal">(<?= count($patientsInWard) ?>)</span></h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Patient</th><th>Bed</th><th>Attending Doctor</th><th>Admitted Since</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($patientsInWard as $p): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($p['patient_name']) ?></td>
          <td><?= e($p['bed_number']) ?></td>
          <td><?= $p['doctor_name'] ? 'Dr. ' . e($p['doctor_name']) : '-' ?></td>
          <td class="text-mono"><?= fdatetime($p['admit_date']) ?></td>
          <td class="text-end">
            <a href="<?= url('nursing/vitals/' . $p['patient_id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-heart-pulse me-1"></i> Vitals</a>
            <a href="<?= url('patient/show/' . $p['patient_id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-eye"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endforeach; ?>
