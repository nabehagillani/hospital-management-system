<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign in · <?= APP_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-side">
    <div class="hero-orbs"><span></span><span></span><span></span></div>
    <div class="brand" style="position:relative;z-index:1;">
      <div class="mark"><i class="fa-solid fa-heart-pulse text-white"></i></div>
      <div>
        <div style="font-family:var(--font-display);font-weight:600;font-size:1.15rem;"><?= APP_NAME ?></div>
        <div style="font-family:var(--font-mono);font-size:10.5px;letter-spacing:.12em;color:#7FB9AC;">HOSPITAL MANAGEMENT SYSTEM</div>
      </div>
    </div>

    <div style="position:relative;z-index:1;">
      <h1>Every patient journey, on one steady pulse.</h1>
      <p class="lead-note">Admissions, appointments, prescriptions, billing and lab work — coordinated from a single, calm dashboard built for real hospital shifts.</p>
    </div>

    <div style="position:relative;z-index:1;">
      <div class="hero-grid mb-3">
        <div class="hero-mini"><div class="n">24/7</div><div class="l">Front desk</div></div>
        <div class="hero-mini"><div class="n">4</div><div class="l">Role portals</div></div>
        <div class="hero-mini"><div class="n">1</div><div class="l">Unified record</div></div>
      </div>
      <div class="d-flex justify-content-between" style="color:#5F8C81;font-family:var(--font-mono);font-size:11px;">
        <span>ADMIN · DOCTOR · RECEPTIONIST · PATIENT</span>
        <span>SECURE SESSION</span>
      </div>
    </div>
  </div>

  <div class="auth-form-side">
    <div class="auth-card">
      <div class="step-tag mb-2">Welcome back</div>
      <h3 class="font-display fw-600 mb-1">Sign in to your account</h3>
      <p class="text-secondary mb-4" style="font-size:.88rem;">Enter your credentials to access your dashboard.</p>

      <?php $success = $_SESSION['flash']['success'] ?? null; unset($_SESSION['flash']['success']); ?>
      <?php $error = $_SESSION['flash']['error'] ?? null; unset($_SESSION['flash']['error']); ?>
      <?php if ($success): ?>
        <div class="alert alert-success py-2" style="font-size:.85rem;"><i class="fa-solid fa-circle-check me-1"></i> <?= e($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger py-2" style="font-size:.85rem;"><i class="fa-solid fa-triangle-exclamation me-1"></i> <?= e($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="<?= url('login') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Email address</label>
          <input type="email" name="email" class="form-control" placeholder="you@hms.com" required autofocus>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-teal w-100 py-2 mt-2">Sign in <i class="fa-solid fa-arrow-right ms-1"></i></button>
      </form>

      <div class="divider-label my-4">or</div>

      <a href="<?= url('registerPatient') ?>" class="btn btn-outline-teal w-100 py-2">
        <i class="fa-solid fa-user-plus me-1"></i> Create a patient account
      </a>

      <div class="mt-4 p-3 rounded-3" style="background:var(--surface-soft); font-size:.78rem; color:var(--ink-soft);">
        <strong class="d-block mb-1 text-teal-900" style="color:var(--teal-800)">Demo credentials</strong>
        Admin: admin@hms.com / Admin@123<br>
        Doctor: doctor@hms.com / Doctor@123<br>
        Receptionist: reception@hms.com / Reception@123
      </div>
    </div>
  </div>
</div>
</body>
</html>
