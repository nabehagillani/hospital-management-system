<?php $pageTitle = 'Queue Status'; $active = 'patient.queueStatus'; $pageSub = "Today's token & waiting status"; ?>

<?php if (empty($todaysAppointments)): ?>
  <div class="panel"><div class="empty-state"><i class="fa-solid fa-hourglass d-block"></i>You have no appointments scheduled for today.</div></div>
<?php endif; ?>

<div class="row g-3">
  <?php foreach ($todaysAppointments as $a): ?>
  <div class="col-md-6">
    <div class="panel p-3">
      <div class="d-flex justify-content-between mb-2">
        <div>
          <h6 class="mb-0">Dr. <?= e($a['doctor_name']) ?></h6>
          <div class="small text-secondary"><?= e($a['specialization']) ?> · <?= date('h:i A', strtotime($a['appointment_time'])) ?></div>
        </div>
        <?= statusBadge($a['status']) ?>
      </div>

      <div class="d-flex align-items-center justify-content-around my-3">
        <div class="text-center">
          <div class="eyebrow">Your Token</div>
          <div class="text-mono fw-semibold" style="font-size:2rem;color:var(--teal-700);">#<?= $a['token_number'] ?? '-' ?></div>
        </div>
        <div class="text-center">
          <div class="eyebrow">Now Serving</div>
          <div class="text-mono fw-semibold" style="font-size:2rem;color:var(--gold);"><?= $a['current_token'] ?: '-' ?></div>
        </div>
      </div>

      <?php if ($a['people_ahead'] > 0): ?>
        <div class="text-center small text-secondary"><i class="fa-solid fa-people-line me-1"></i> <?= $a['people_ahead'] ?> people ahead of you</div>
      <?php elseif ($a['status'] !== 'completed'): ?>
        <div class="text-center small text-success"><i class="fa-solid fa-circle-check me-1"></i> You're up next!</div>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
