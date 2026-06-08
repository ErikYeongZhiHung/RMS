<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="{{asset('uploads/favicon.png')}}">
  <title>Reset your password</title>
  <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{asset('assets/css/form.css')}}" rel="stylesheet">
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
        <h2 id="header-title">Reset your password</h2>
        <p id="header-sub">Enter a new password for your account</p>
      </div>
      <form method="POST" action="{{ route('reset.password.update') }}" class="ms-form ms-login-form">
        @csrf
        <div class="auth-body">
          <!-- LOGIN FORM -->
          @if (session('success'))
            <div class="alert alert-success">
              {{ session('success') }}
            </div>
          @endif

          @if (session('error'))
            <div class="alert alert-danger">
              {{ session('error') }}
            </div>
          @endif
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          <div id="login-panel" class="form-panel active">
            <input type="hidden" name="email" value="{{ $email ?? '' }}">
            <div class="mb-field">
              <label class="form-label">Password</label>
              <div class="input-group">
                <input type="password" name="password" minlength="8" class="form-control" placeholder="Min. 8 characters"
                  id="signup-pass" oninput="checkStrength(this.value)">
                <button class="eye-btn" onclick="togglePass('signup-pass',this)" type="button">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                </button>
              </div>
              <div class="strength-bar" id="strength-bar">
                <span id="s1"></span><span id="s2"></span><span id="s3"></span><span id="s4"></span>
              </div>
              <span class="strength-label" id="strength-label"></span>
            </div>
            <div class="mb-field mb-4">
              <label class="form-label">Confirm password</label>
              <div class="input-group">
                <input type="password" name="password_confirmation" minlength="8" class="form-control" placeholder="Repeat password" id="confirm-pass">
                <button class="eye-btn" onclick="togglePass('confirm-pass',this)" type="button">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                </button>
              </div>
            </div>
            <button type="sbumit" class="btn-primary-custom">Submit</button>
          </div>
          </div>
        </form>
         <div class="auth-footer">
        <p id="footer-text">Already have an account? <a href="{{ route('login') }}" class="link-text">Login</a></p>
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
  </script>

</body>

</html>