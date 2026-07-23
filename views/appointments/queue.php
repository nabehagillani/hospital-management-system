<?php $pageTitle = 'Live Queue'; $active = 'appointments.queue'; $pageSub = "Today's token status per doctor"; $role = Auth::role(); ?>

<div class="row g-3">
  <?php if (empty($queues)): ?>
    <div class="col-12"><div class="panel"><div class="empty-state"><i class="fa-solid fa-people-line d-block"></i>No queue data available.</div></div></div>
  <?php endif; ?>

  <?php foreach ($queues as $q): ?>
  <div class="col-lg-6">
    <div class="panel p-3">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
          <h6 class="mb-0">Dr. <?= e($q['doctor']['name']) ?></h6>
          <div class="small text-secondary"><?= e($q['doctor']['specialization']) ?></div>
        </div>
        <span class="badge bg-info-subtle text-info border"><?= count($q['appointments']) ?> today</span>
      </div>

      <div class="d-flex align-items-center justify-content-around my-3">
        <div class="text-center">
          <div class="eyebrow">Now Serving</div>
          <div class="text-mono fw-semibold" style="font-size:2.2rem;color:var(--teal-700);"><?= $q['current_token'] ?: '-' ?></div>
        </div>
        <div class="text-center">
          <div class="eyebrow">Total Tokens</div>
          <div class="text-mono fw-semibold" style="font-size:2.2rem;color:var(--gold);"><?= $q['total_tokens'] ?></div>
        </div>
      </div>

      <?php if (in_array($role, ['admin','receptionist','nurse'], true)): ?>
      <form method="POST" action="<?= url('appointment/callNext/' . $q['doctor']['id']) ?>">
        <?= csrf_field() ?>
        <button class="btn btn-teal w-100"><i class="fa-solid fa-forward me-1"></i> Call Next Token</button>
      </form>
      <?php endif; ?>

      <div class="table-responsive mt-3">
        <table class="table table-clean mb-0">
          <thead><tr><th>Token</th><th>Patient</th><th>Time</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach ($q['appointments'] as $a): ?>
            <tr class="<?= ($a['token_number'] ?? 0) == $q['current_token'] ? 'table-active' : '' ?>">
              <td class="text-mono fw-semibold">#<?= $a['token_number'] ?? '-' ?></td>
              <td style="font-size:.85rem;"><?= e($a['patient_name']) ?></td>
              <td class="text-mono"><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
              <td><?= statusBadge($a['status']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
