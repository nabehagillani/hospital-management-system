<?php $pageTitle = 'Receptionists'; $active = 'admin.receptionists'; $pageSub = 'Manage front-desk staff accounts'; ?>

<div class="panel">
  <div class="panel-head">
    <h6>All receptionists <span class="text-secondary fw-normal">(<?= count($receptionists) ?>)</span></h6>
    <a href="<?= url('admin/receptionistsCreate') ?>" class="btn btn-teal btn-sm"><i class="fa-solid fa-plus me-1"></i> Add Receptionist</a>
  </div>
  <div class="table-responsive">
    <table class="table table-clean mb-0">
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Joined</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($receptionists)): ?>
        <tr><td colspan="6" class="empty-state"><i class="fa-solid fa-user-tie d-block"></i>No receptionists added yet</td></tr>
      <?php endif; ?>
      <?php foreach ($receptionists as $r): ?>
        <tr>
          <td class="fw-semibold"><?= e($r['name']) ?></td>
          <td><?= e($r['email']) ?></td>
          <td><?= e($r['phone'] ?: '-') ?></td>
          <td><?= statusBadge($r['status']) ?></td>
          <td class="text-mono"><?= fdate($r['created_at']) ?></td>
          <td class="text-end">
            <a href="<?= url('admin/receptionistsEdit/' . $r['id']) ?>" class="btn btn-sm btn-outline-teal"><i class="fa-solid fa-pen"></i></a>
            <form method="POST" action="<?= url('admin/receptionistsDelete/' . $r['id']) ?>" class="d-inline" onsubmit="return confirm('Remove this receptionist?');">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-rose"><i class="fa-solid fa-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
