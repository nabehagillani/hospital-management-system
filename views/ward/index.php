<?php $pageTitle = 'Wards & Beds'; $active = 'ward'; $pageSub = 'Bed occupancy & patient admissions'; $role = Auth::role(); ?>

<div class="row g-3 mb-3">
  <?php foreach ($wards as $w): ?>
  <div class="col-md-4">
    <div class="panel p-3">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="eyebrow text-uppercase"><?= e($w['type']) ?></div>
          <h6 class="mb-0"><?= e($w['name']) ?></h6>
        </div>
        <div class="text-end">
          <div class="text-mono fw-semibold" style="font-size:1.2rem;"><?= $w['available_count'] ?>/<?= $w['bed_count'] ?></div>
          <div class="small text-secondary">beds free</div>
        </div>
      </div>
      <div class="progress mt-2" style="height:6px;border-radius:99px;">
        <?php $pct = $w['bed_count'] ? round((($w['bed_count']-$w['available_count'])/$w['bed_count'])*100) : 0; ?>
        <div class="progress-bar" style="width:<?= $pct ?>%; background:var(--teal-600);"></div>
      </div>
      <div class="small text-secondary mt-2 text-mono"><?= money($w['charge_per_day']) ?> / day</div>
    </div>
  </div>
  <?php endforeach; ?>

  <?php if ($role === 'admin'): ?>
  <div class="col-md-4">
    <button class="btn btn-outline-teal w-100 h-100" data-bs-toggle="modal" data-bs-target="#addWardModal" style="min-height:120px;">
      <i class="fa-solid fa-plus d-block mb-1"></i> Add new ward
    </button>
  </div>
  <?php endif; ?>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="panel">
      <div class="panel-head">
        <h6>Currently admitted patients</h6>
        <?php if (in_array($role, ['admin','receptionist','nurse'], true)): ?>
        <button class="btn btn-teal btn-sm" data-bs-toggle="modal" data-bs-target="#admitModal"><i class="fa-solid fa-plus me-1"></i> Admit Patient</button>
        <?php else: ?>
        <button class="btn btn-teal btn-sm" data-bs-toggle="modal" data-bs-target="#requestModal"><i class="fa-solid fa-paper-plane me-1"></i> Request Admit/Discharge</button>
        <?php endif; ?>
      </div>
      <div class="table-responsive">
        <table class="table table-clean mb-0">
          <thead><tr><th>Patient</th><th>Bed</th><th>Doctor</th><th>Admitted</th><th></th></tr></thead>
          <tbody>
          <?php if (empty($admissions)): ?><tr><td colspan="5" class="empty-state">No patients currently admitted</td></tr><?php endif; ?>
          <?php foreach ($admissions as $ad): ?>
            <tr>
              <td class="fw-semibold" style="font-size:.85rem;"><?= e($ad['patient_name']) ?></td>
              <td><?= e($ad['ward_name']) ?> · <?= e($ad['bed_number']) ?></td>
              <td><?= $ad['doctor_name'] ? 'Dr. ' . e($ad['doctor_name']) : '-' ?></td>
              <td class="text-mono"><?= fdatetime($ad['admit_date']) ?></td>
              <td class="text-end">
                <?php if (in_array($role, ['admin','receptionist','nurse'], true)): ?>
                <form method="POST" action="<?= url('ward/discharge/' . $ad['id']) ?>" onsubmit="return confirm('Discharge this patient?');">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-gold">Discharge</button>
                </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php if (!empty($pendingRequests) && in_array($role, ['admin','receptionist','nurse'], true)): ?>
    <div class="panel mt-3">
      <div class="panel-head"><h6>Pending admit/discharge requests <span class="text-secondary fw-normal">(<?= count($pendingRequests) ?>)</span></h6></div>
      <div class="table-responsive">
        <table class="table table-clean mb-0">
          <thead><tr><th>Patient</th><th>Doctor</th><th>Type</th><th>Reason</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($pendingRequests as $r): ?>
            <tr>
              <td class="fw-semibold" style="font-size:.85rem;"><?= e($r['patient_name']) ?></td>
              <td>Dr. <?= e($r['doctor_name']) ?></td>
              <td class="text-capitalize"><span class="badge bg-info-subtle text-info border"><?= e($r['request_type']) ?></span></td>
              <td style="font-size:.82rem;"><?= e($r['reason'] ?: '-') ?></td>
              <td class="text-end">
                <form method="POST" action="<?= url('ward/requestResolve/' . $r['id']) ?>" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="decision" value="approved">
                  <button class="btn btn-sm btn-teal">Approve</button>
                </form>
                <form method="POST" action="<?= url('ward/requestResolve/' . $r['id']) ?>" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="decision" value="rejected">
                  <button class="btn btn-sm btn-rose">Reject</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <div class="col-lg-5">
    <div class="panel">
      <div class="panel-head"><h6>All beds</h6></div>
      <div class="panel-body pt-2" style="max-height:420px;overflow-y:auto;">
        <div class="row g-2">
        <?php foreach ($beds as $b): ?>
          <div class="col-4">
            <div class="border rounded-3 p-2 text-center" style="border-color:var(--border) !important;">
              <div class="text-mono fw-semibold" style="font-size:.8rem;"><?= e($b['bed_number']) ?></div>
              <div class="small text-secondary"><?= e($b['ward_name']) ?></div>
              <?= statusBadge($b['status']) ?>
            </div>
          </div>
        <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Add Ward Modal -->
<div class="modal fade" id="addWardModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="<?= url('ward/storeWard') ?>">
        <?= csrf_field() ?>
        <div class="modal-header"><h5 class="modal-title">Add new ward</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Ward name</label><input type="text" name="name" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Type</label>
            <select name="type" class="form-select">
              <option value="general">General</option><option value="private">Private</option>
              <option value="icu">ICU</option><option value="emergency">Emergency</option>
            </select>
          </div>
          <div class="row">
            <div class="col-6 mb-3"><label class="form-label">Charge / day</label><input type="number" step="0.01" name="charge_per_day" class="form-control"></div>
            <div class="col-6 mb-3"><label class="form-label">Number of beds</label><input type="number" min="1" name="bed_count" class="form-control" required></div>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-teal">Create ward</button></div>
      </form>
    </div>
  </div>
</div>

<!-- Admit Patient Modal -->
<div class="modal fade" id="admitModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="<?= url('ward/admit') ?>">
        <?= csrf_field() ?>
        <div class="modal-header"><h5 class="modal-title">Admit patient</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-select" required>
              <option value="">Select patient…</option>
              <?php foreach ((new Patient())->all('name ASC') as $p): ?>
                <option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Bed</label>
            <select name="bed_id" class="form-select" required>
              <option value="">Select bed…</option>
              <?php foreach ($beds as $b): if ($b['status'] === 'available'): ?>
                <option value="<?= $b['id'] ?>"><?= e($b['ward_name']) ?> — <?= e($b['bed_number']) ?></option>
              <?php endif; endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Attending doctor</label>
            <select name="doctor_id" class="form-select">
              <option value="">Unassigned</option>
              <?php foreach ((new Doctor())->allWithUser() as $d): ?>
                <option value="<?= $d['id'] ?>">Dr. <?= e($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-teal">Admit patient</button></div>
      </form>
    </div>
  </div>
</div>

<!-- Doctor: Request Admit/Discharge Modal -->
<div class="modal fade" id="requestModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="<?= url('ward/requestAdmission') ?>">
        <?= csrf_field() ?>
        <div class="modal-header"><h5 class="modal-title">Request admission / discharge</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-select" required>
              <option value="">Select patient…</option>
              <?php foreach ((new Patient())->all('name ASC') as $p): ?>
                <option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Request type</label>
            <select name="request_type" class="form-select">
              <option value="admit">Admit</option>
              <option value="discharge">Discharge</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Reason / instructions</label>
            <textarea name="reason" class="form-control" rows="3" placeholder="e.g. Requires observation for chest pain"></textarea>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-teal">Submit request</button></div>
      </form>
    </div>
  </div>
</div>
