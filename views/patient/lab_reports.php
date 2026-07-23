<?php $pageTitle = 'My Lab Reports'; $active = 'patient.labReports'; $pageSub = 'Diagnostic test results'; ?>

<div class="panel">
  <div class="panel-head"><h6>All lab reports <span class="text-secondary fw-normal">(<?= count($labReports) ?>)</span></h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Test</th><th>Ordered by</th><th>Status</th><th>Date</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($labReports)): ?>
        <tr><td colspan="5" class="empty-state"><i class="fa-solid fa-vial d-block"></i>No lab reports yet</td></tr>
      <?php endif; ?>
      <?php foreach ($labReports as $lr): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($lr['test_name']) ?></td>
          <td><?= $lr['doctor_name'] ? 'Dr. ' . e($lr['doctor_name']) : '-' ?></td>
          <td><?= statusBadge($lr['status']) ?></td>
          <td class="text-mono"><?= fdate($lr['report_date']) ?></td>
          <td class="text-end">
            <?php if ($lr['result']): ?>
            <button class="btn btn-sm btn-outline-teal" data-bs-toggle="modal" data-bs-target="#lr<?= $lr['id'] ?>"><i class="fa-solid fa-eye"></i></button>
            <div class="modal fade" id="lr<?= $lr['id'] ?>" tabindex="-1">
              <div class="modal-dialog"><div class="modal-content">
                <div class="modal-header"><h5 class="modal-title"><?= e($lr['test_name']) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body"><p style="white-space:pre-wrap;"><?= e($lr['result']) ?></p></div>
              </div></div>
            </div>
            <?php else: ?>
            <span class="text-secondary small">Awaiting result</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
