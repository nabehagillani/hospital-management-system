<?php $pageTitle = 'Prescription #' . $prescription['id']; $active = 'patient.prescriptions'; $pageSub = 'Issued by Dr. ' . $prescription['doctor_name']; ?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="panel">
      <div class="panel-head">
        <h6>Prescription</h6>
        <button onclick="window.print()" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-print me-1"></i> Print</button>
      </div>
      <div class="panel-body">
        <div class="d-flex justify-content-between mb-4">
          <div>
            <div class="eyebrow">Patient</div>
            <div class="fw-semibold"><?= e($prescription['patient_name']) ?></div>
          </div>
          <div class="text-end">
            <div class="eyebrow">Doctor</div>
            <div class="fw-semibold">Dr. <?= e($prescription['doctor_name']) ?></div>
          </div>
          <div class="text-end">
            <div class="eyebrow">Date</div>
            <div class="text-mono"><?= fdate($prescription['created_at']) ?></div>
          </div>
        </div>

        <?php if ($prescription['diagnosis']): ?>
        <div class="mb-3">
          <div class="eyebrow">Diagnosis</div>
          <div><?= e($prescription['diagnosis']) ?></div>
        </div>
        <?php endif; ?>

        <table class="table table-clean">
          <thead><tr><th>Medicine</th><th>Dosage</th><th>Duration</th></tr></thead>
          <tbody>
          <?php if (empty($items)): ?><tr><td colspan="3" class="empty-state">No medicines listed</td></tr><?php endif; ?>
          <?php foreach ($items as $it): ?>
            <tr><td><?= e($it['medicine_name']) ?></td><td><?= e($it['dosage'] ?: '-') ?></td><td><?= e($it['duration'] ?: '-') ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>

        <?php if ($prescription['notes']): ?>
        <div class="mt-3">
          <div class="eyebrow">Notes</div>
          <p style="white-space:pre-wrap;"><?= e($prescription['notes']) ?></p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
