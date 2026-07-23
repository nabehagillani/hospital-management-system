<?php $pageTitle = 'Vitals — ' . $patient['name']; $active = 'nursing.inpatients'; $pageSub = 'Blood pressure, temperature, pulse, oxygen level'; $role = Auth::role(); ?>

<div class="row g-3">
  <?php if (in_array($role, ['admin', 'nurse', 'staff'], true)): ?>
  <div class="col-lg-4">
    <div class="panel">
      <div class="panel-head"><h6>Log new vitals</h6></div>
      <div class="panel-body">
        <form method="POST" action="<?= url('nursing/vitalsStore/' . $patient['id']) ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Blood pressure</label>
            <input type="text" name="blood_pressure" class="form-control" placeholder="120/80">
          </div>
          <div class="mb-3">
            <label class="form-label">Temperature (°F)</label>
            <input type="number" step="0.1" name="temperature" class="form-control" placeholder="98.6">
          </div>
          <div class="mb-3">
            <label class="form-label">Pulse rate (bpm)</label>
            <input type="number" name="pulse_rate" class="form-control" placeholder="72">
          </div>
          <div class="mb-3">
            <label class="form-label">Oxygen level (SpO2 %)</label>
            <input type="number" name="oxygen_level" class="form-control" placeholder="98">
          </div>
          <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="Any observations…"></textarea>
          </div>
          <button type="submit" class="btn btn-teal w-100">Save vitals</button>
        </form>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <div class="col-lg-<?= in_array($role, ['admin', 'nurse', 'staff'], true) ? 8 : 12 ?>">
    <div class="panel">
      <div class="panel-head"><h6>Vitals history — <?= e($patient['name']) ?></h6></div>
      <div class="table-responsive">
        <table class="table table-clean mb-0">
          <thead><tr><th>Date/Time</th><th>BP</th><th>Temp</th><th>Pulse</th><th>SpO2</th><th>Recorded By</th><th>Notes</th></tr></thead>
          <tbody>
          <?php if (empty($history)): ?>
            <tr><td colspan="7" class="empty-state"><i class="fa-solid fa-heart-pulse d-block"></i>No vitals recorded yet</td></tr>
          <?php endif; ?>
          <?php foreach ($history as $v): ?>
            <tr>
              <td class="text-mono"><?= fdatetime($v['recorded_at']) ?></td>
              <td class="text-mono"><?= e($v['blood_pressure'] ?: '-') ?></td>
              <td class="text-mono"><?= $v['temperature'] !== null ? e($v['temperature']) . '°F' : '-' ?></td>
              <td class="text-mono"><?= $v['pulse_rate'] !== null ? e($v['pulse_rate']) . ' bpm' : '-' ?></td>
              <td class="text-mono"><?= $v['oxygen_level'] !== null ? e($v['oxygen_level']) . '%' : '-' ?></td>
              <td><?= e($v['recorded_by_name'] ?: '-') ?></td>
              <td style="font-size:.8rem;"><?= e($v['notes'] ?: '-') ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
