<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account · <?= APP_NAME ?></title>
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
      <h1>Your own portal for appointments, prescriptions &amp; reports.</h1>
      <p class="lead-note">Book with the right doctor, track visit history, and view lab results the moment they're ready — all in one place.</p>
    </div>
    <div style="position:relative;z-index:1;">
      <div class="hero-grid mb-3">
        <div class="hero-mini"><div class="n">24/7</div><div class="l">Booking</div></div>
        <div class="hero-mini"><div class="n">1</div><div class="l">Health record</div></div>
        <div class="hero-mini"><div class="n">0</div><div class="l">Paperwork</div></div>
      </div>
      <div class="d-flex justify-content-between" style="color:#5F8C81;font-family:var(--font-mono);font-size:11px;">
        <span>PATIENT SELF SERVICE</span>
        <span>SECURE SESSION</span>
      </div>
    </div>
  </div>

  <div class="auth-form-side">
    <div class="auth-card" style="max-width:440px;">
      <div class="step-tag mb-2">New patient</div>
      <h3 class="font-display fw-600 mb-1">Create your account</h3>
      <p class="text-secondary mb-4" style="font-size:.88rem;">Takes less than a minute.</p>

      <?php $error = $_SESSION['flash']['error'] ?? null; unset($_SESSION['flash']['error']); ?>
      <?php if ($error): ?>
        <div class="alert alert-danger py-2" style="font-size:.85rem;"><i class="fa-solid fa-triangle-exclamation me-1"></i> <?= e($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="<?= url('registerPatient') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Full name</label>
          <input type="text" name="name" class="form-control" required autofocus>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Date of birth</label>
            <input type="date" name="dob" class="form-control">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-teal w-100 py-2 mt-2">Create account <i class="fa-solid fa-arrow-right ms-1"></i></button>
      </form>

      <p class="text-center mt-4" style="font-size:.85rem;">Already have an account? <a href="<?= url('home') ?>" style="color:var(--teal-700);font-weight:600;">Sign in</a></p>
    </div>
  </div>
</div>
</body>
</html>
