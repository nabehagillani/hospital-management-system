<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= APP_NAME ?> — Choose your portal</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<div class="home-wrap">
  <div class="home-card">

    <div class="text-center mb-4">
      <div class="d-inline-flex align-items-center gap-2 mb-2">
        <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg, var(--teal-500), var(--teal-700));display:flex;align-items:center;justify-content:center;">
          <i class="fa-solid fa-heart-pulse text-white"></i>
        </div>
        <div class="text-start">
          <div class="font-display fw-600" style="font-size:1.2rem;color:var(--teal-900);"><?= APP_NAME ?></div>
          <div class="text-mono" style="font-size:10px;letter-spacing:.12em;color:var(--teal-600);text-transform:uppercase;">Hospital Management System</div>
        </div>
      </div>
      <h4 class="font-display fw-600 mt-3 mb-1">Welcome — who's signing in?</h4>
      <p class="text-secondary" style="font-size:.9rem;">Choose your portal below to continue.</p>
    </div>

    <?php $success = $_SESSION['flash']['success'] ?? null; unset($_SESSION['flash']['success']); ?>
    <?php $error = $_SESSION['flash']['error'] ?? null; unset($_SESSION['flash']['error']); ?>
    <?php if ($success): ?>
      <div class="alert alert-success py-2 mb-3" style="font-size:.85rem;"><i class="fa-solid fa-circle-check me-1"></i> <?= e($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-danger py-2 mb-3" style="font-size:.85rem;"><i class="fa-solid fa-triangle-exclamation me-1"></i> <?= e($error) ?></div>
    <?php endif; ?>

    <?php
      $roles = [
        ['key' => 'admin', 'label' => 'Admin Portal', 'sub' => 'Full hospital administration', 'icon' => 'fa-user-shield'],
        ['key' => 'doctor', 'label' => 'Doctor Portal', 'sub' => 'Appointments, patients & prescriptions', 'icon' => 'fa-user-doctor'],
        ['key' => 'receptionist', 'label' => 'Receptionist Portal', 'sub' => 'Front desk & billing', 'icon' => 'fa-user-tie'],
        ['key' => 'nurse', 'label' => 'Nurse Portal', 'sub' => 'Patient care & ward management', 'icon' => 'fa-user-nurse'],
        ['key' => 'staff', 'label' => 'Staff Portal', 'sub' => 'Lab, support & other staff', 'icon' => 'fa-user-gear'],
        ['key' => 'patient', 'label' => 'Patient Portal', 'sub' => 'Book visits & view your records', 'icon' => 'fa-user'],
      ];
    ?>

    <div class="row g-3">
      <?php foreach ($roles as $r): ?>
      <div class="col-md-6">
        <button type="button" class="role-card <?= $r['key'] ?>" data-bs-toggle="modal" data-bs-target="#loginModal-<?= $r['key'] ?>">
          <div class="role-icon"><i class="fa-solid <?= $r['icon'] ?>"></i></div>
          <div>
            <div class="role-title"><?= e($r['label']) ?></div>
            <div class="role-sub"><?= e($r['sub']) ?></div>
          </div>
          <i class="fa-solid fa-chevron-right role-arrow"></i>
        </button>
      </div>
      <?php endforeach; ?>
    </div>

    <p class="text-center text-secondary mt-4 mb-0" style="font-size:.8rem;">
      New patient? <a href="<?= url('registerPatient') ?>" style="color:var(--teal-700);font-weight:600;">Create an account</a>
    </p>
  </div>
</div>

<?php foreach ($roles as $r): ?>
<div class="modal fade" id="loginModal-<?= $r['key'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header role-modal-header <?= $r['key'] ?>">
        <div>
          <h5 class="modal-title mb-0"><i class="fa-solid <?= $r['icon'] ?> me-2"></i><?= e($r['label']) ?></h5>
          <div style="font-size:.78rem;opacity:.85;">Sign in with your <?= strtolower($r['key']) ?> credentials</div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pt-4">
        <form method="POST" action="<?= url('login') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="expected_role" value="<?= $r['key'] ?>">
          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" placeholder="you@hms.com" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
          </div>
          <button type="submit" class="btn w-100 py-2 text-white" style="background: var(--teal-700);">Sign in <i class="fa-solid fa-arrow-right ms-1"></i></button>
        </form>
        <?php if ($r['key'] === 'patient'): ?>
        <p class="text-center mt-3 mb-0" style="font-size:.82rem;">New here? <a href="<?= url('registerPatient') ?>" style="color:var(--teal-700);font-weight:600;">Create a patient account</a></p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($error): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var reopen = sessionStorage.getItem('hms_reopen_modal');
  if (reopen) {
    sessionStorage.removeItem('hms_reopen_modal');
    var el = document.getElementById('loginModal-' + reopen);
    if (el) new bootstrap.Modal(el).show();
  }
});
</script>
<?php endif; ?>
<script>
document.querySelectorAll('.role-card').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var target = this.getAttribute('data-bs-target').replace('#loginModal-', '');
    sessionStorage.setItem('hms_reopen_modal', target);
  });
});
</script>
</body>
</html>
