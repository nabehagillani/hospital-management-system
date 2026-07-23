<?php $pageTitle = "Doctor's Notes & Orders"; $active = 'nursing.notes'; $pageSub = 'Instructions for nursing & support staff'; $role = Auth::role(); ?>

<?php if ($role === 'doctor'): ?>
<div class="panel mb-3">
  <div class="panel-head"><h6>Add a note / order</h6></div>
  <div class="panel-body">
    <form method="POST" action="<?= url('nursing/notesStore') ?>">
      <?= csrf_field() ?>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Patient</label>
          <select name="patient_id" class="form-select" required>
            <option value="">Select patient…</option>
            <?php foreach ($patients as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Order type</label>
          <select name="order_type" class="form-select">
            <option value="general">General</option>
            <option value="test">Test</option>
            <option value="procedure">Procedure</option>
            <option value="medication">Medication</option>
            <option value="diet">Diet</option>
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Note / instructions</label>
        <textarea name="note" class="form-control" rows="3" placeholder="e.g. Start IV drip, order chest X-ray, restrict salt intake…" required></textarea>
      </div>
      <button type="submit" class="btn btn-teal px-4">Add note</button>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="panel">
  <div class="panel-head"><h6>Recent notes & orders</h6></div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Patient</th><th>Doctor</th><th>Type</th><th>Note</th><th>Date</th></tr></thead>
      <tbody>
      <?php if (empty($notes)): ?>
        <tr><td colspan="5" class="empty-state"><i class="fa-solid fa-notes-medical d-block"></i>No notes yet</td></tr>
      <?php endif; ?>
      <?php foreach ($notes as $n): ?>
        <tr>
          <td class="fw-semibold" style="font-size:.85rem;"><?= e($n['patient_name']) ?></td>
          <td>Dr. <?= e($n['doctor_name']) ?></td>
          <td><span class="badge bg-secondary-subtle text-secondary border text-capitalize"><?= e($n['order_type']) ?></span></td>
          <td style="font-size:.82rem;max-width:320px;"><?= e($n['note']) ?></td>
          <td class="text-mono"><?= fdatetime($n['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
