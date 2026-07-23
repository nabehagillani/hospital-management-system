<?php $pageTitle = 'Patient Profile'; $active = 'patients'; $pageSub = e($patient['name']); ?>

<div class="row g-3 mb-3">
  <div class="col-lg-4">
    <div class="panel p-3 text-center">
      <div class="avatar mx-auto mb-2" style="width:64px;height:64px;font-size:1.4rem;"><?= strtoupper(substr($patient['name'],0,1)) ?></div>
      <h5 class="mb-0"><?= e($patient['name']) ?></h5>
      <div class="text-secondary small text-capitalize mb-3"><?= e($patient['gender']) ?> · <?= $patient['dob'] ? fdate($patient['dob']) : 'DOB N/A' ?></div>
      <div class="text-start" style="font-size:.85rem;">
        <div class="d-flex justify-content-between border-bottom py-2"><span class="text-secondary">Phone</span><span><?= e($patient['phone'] ?: '-') ?></span></div>
        <div class="d-flex justify-content-between border-bottom py-2"><span class="text-secondary">Email</span><span><?= e($patient['email'] ?: '-') ?></span></div>
        <div class="d-flex justify-content-between border-bottom py-2"><span class="text-secondary">Blood group</span><span><?= e($patient['blood_group'] ?: '-') ?></span></div>
        <div class="d-flex justify-content-between border-bottom py-2"><span class="text-secondary">Blood pressure</span><span><?= e($patient['blood_pressure'] ?: '-') ?></span></div>
        <div class="d-flex justify-content-between border-bottom py-2"><span class="text-secondary">Allergies</span><span><?= e($patient['allergies'] ?: 'None reported') ?></span></div>
        <div class="d-flex justify-content-between py-2"><span class="text-secondary">Guardian</span><span><?= e($patient['guardian_name'] ?: '-') ?></span></div>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="panel mb-3">
      <div class="panel-head"><h6>Appointment history</h6></div>
      <div class="table-responsive">
        <table class="table table-clean mb-0">
          <thead><tr><th>Doctor</th><th>Date</th><th>Status</th></tr></thead>
          <tbody>
          <?php if (empty($appointments)): ?><tr><td colspan="3" class="empty-state">No appointments yet</td></tr><?php endif; ?>
          <?php foreach ($appointments as $a): ?>
            <tr><td>Dr. <?= e($a['doctor_name']) ?></td><td class="text-mono"><?= fdate($a['appointment_date']) ?></td><td><?= statusBadge($a['status']) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="panel mb-3">
      <div class="panel-head"><h6>Prescriptions</h6></div>
      <div class="panel-body pt-2">
        <?php if (empty($prescriptions)): ?><div class="empty-state">No prescriptions on file</div><?php endif; ?>
        <?php foreach ($prescriptions as $pr): ?>
          <a href="<?= url('prescription/show/' . $pr['id']) ?>" class="d-block text-decoration-none border rounded-3 p-2 mb-2" style="border-color:var(--border) !important;">
            <div class="d-flex justify-content-between">
              <span class="fw-semibold" style="font-size:.85rem;color:var(--ink);">Dr. <?= e($pr['doctor_name']) ?> — <?= e($pr['diagnosis'] ?: 'General') ?></span>
              <span class="text-mono text-secondary" style="font-size:.75rem;"><?= fdate($pr['created_at']) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-head"><h6>Lab reports</h6></div>
      <div class="table-responsive">
        <table class="table table-clean mb-0">
          <thead><tr><th>Test</th><th>Status</th><th>Date</th></tr></thead>
          <tbody>
          <?php if (empty($labReports)): ?><tr><td colspan="3" class="empty-state">No lab reports yet</td></tr><?php endif; ?>
          <?php foreach ($labReports as $lr): ?>
            <tr><td><?= e($lr['test_name']) ?></td><td><?= statusBadge($lr['status']) ?></td><td class="text-mono"><?= fdate($lr['report_date']) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
