<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="<?php echo e(asset('uploads/favicon.png')); ?>">
  <title>Sign in to your account</title>
  <link href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" rel="stylesheet">
  <link href="<?php echo e(asset('assets/css/form.css')); ?>" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-header">
        <div class="logo-circle">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z" />
          </svg>
        </div>
        <h2 id="header-title">Welcome back</h2>
        <p id="header-sub">Sign in to your account to continue</p>
      </div>
      <form method="POST" action="<?php echo e(route('login')); ?>" class="ms-form ms-login-form">
        <?php echo csrf_field(); ?>
        <div class="auth-body">
          <!-- LOGIN FORM -->
          <?php if(session('success')): ?>
            <div class="alert alert-success">
              <?php echo e(session('success')); ?>

            </div>
          <?php endif; ?>

          <?php if(session('error')): ?>
            <div class="alert alert-danger">
              <?php echo e(session('error')); ?>

            </div>
          <?php endif; ?>
          <?php if($errors->any()): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </ul>
            </div>
          <?php endif; ?>
          <div id="login-panel" class="form-panel active">
            <div class="mb-field">
              <label class="form-label">Email address</label>
              <div class="input-group">
                <input type="email" name="email" class="form-control" placeholder="erikyeong@example.com" value="<?php echo e(old('email')); ?>" required>
              </div>
            </div>
            <div class="mb-field">
              <label class="form-label">Password</label>
              <div class="input-group">
                <input type="password" name="password" class="form-control" placeholder="Enter your password" id="login-pass" required>
                <button class="eye-btn" onclick="togglePass('login-pass',this)" type="button">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                </button>
              </div>
            </div>
            <div class="forgot-row">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remember">
                <label class="form-check-label" name="remember_me" for="remember">Remember me</label>
              </div>
              <a href="<?php echo e(route('forgot.password')); ?>" class="link-text">Forgot password?</a>
            </div>
            <button type="sbumit" class="btn-primary-custom">Sign In</button>
          </div>
          </div>
        </form>
        
        <div class="auth-footer">
          <p id="footer-text">Don't have an account? <a href="<?php echo e(route('register')); ?>" class="link-text">Create one</a></p>
        </div>
    </div>
  </div>
  <div class="success-toast" id="toast"></div>
  <script>
    function togglePass(id, btn) {
      const input = document.getElementById(id);
      const isText = input.type === 'text';
      input.type = isText ? 'password' : 'text';
      btn.style.color = isText ? 'var(--gray-400)' : 'var(--primary)';
    }
    function checkStrength(val) {
      const bars = [document.getElementById('s1'), document.getElementById('s2'), document.getElementById('s3'), document.getElementById('s4')];
      const label = document.getElementById('strength-label');
      bars.forEach(b => { b.className = ''; });
      if (!val) { label.textContent = ''; return; }
      let score = 0;
      if (val.length >= 8) score++;
      if (/[A-Z]/.test(val)) score++;
      if (/[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;
      const cls = score <= 1 ? 'weak' : score <= 2 ? 'fair' : 'strong';
      const labels = ['', 'Weak', 'Weak', 'Fair', 'Strong'];
      for (let i = 0; i < score; i++) bars[i].className = cls;
      label.textContent = labels[score];
      label.style.color = score <= 2 ? 'var(--danger)' : score === 3 ? 'var(--warning)' : 'var(--success)';
    }
    function showToast(msg) {
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.classList.add('show');
      setTimeout(() => t.classList.remove('show'), 2800);
    }
    function handleSignup() {
      const terms = document.getElementById('terms').checked;
      const pass = document.getElementById('signup-pass').value;
      const confirm = document.getElementById('confirm-pass').value;
      if (!terms) { showToast('Please accept the terms first'); return; }
      if (pass !== confirm) { showToast('Passwords do not match'); return; }
      if (pass.length < 8) { showToast('Password must be 8+ characters'); return; }
      showToast('Account created successfully!');
    }
  </script>
</body>

</html><?php /**PATH C:\wamp64\www\smart-residence\resources\views/auth/login.blade.php ENDPATH**/ ?>