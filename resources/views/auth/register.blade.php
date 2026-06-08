<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="{{asset('uploads/favicon.png')}}">
  <title>Register to get started</title>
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
        <h2 id="header-title">Create an account</h2>
        <p id="header-sub">Register to get started</p>
      </div>
      <form method="POST" action="{{ route('register') }}" class="ms-form ms-register-form ms-staff-form">
        @csrf 
        <div class="auth-body">
          <!-- SIGNUP FORM -->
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
          <div id="signup-panel" class="form-panel">
            <div class="name-row mb-field">
              <div>
                <label class="form-label">First name</label>
                <div class="input-group">
                  <input type="text" name="first_name" class="form-control" placeholder="Erik" value="{{ old('first_name') }}" required>
                </div>
              </div>
              <div>
                <label class="form-label">Last name</label>
                <input type="text" name="last_name" class="form-control" placeholder="Yeong" value="{{ old('last_name') }}" required>
              </div>
            </div>
            <div class="mb-field">
              <label class="form-label">Email address</label>
              <div class="input-group">
                <input type="email" name="email" class="form-control" placeholder="erikyeong@example.com" value="{{ old('email') }}" required>
              </div>
            </div>
            <div class="mb-field">
              <label class="form-label">Phone Number</label>
              <div class="input-group">
                <input type="text" name="phone_no" class="form-control" placeholder="+60XXXXXXXXXX" value="{{ old('phone_no') }}" required>
              </div>
            </div>
            <div class="mb-field">
              <label class="form-label">CNIC / ID Number</label>
              <div class="input-group">
                <input type="text" name="id_number" class="form-control" placeholder="XXXXX-XXXXXXX-X" value="{{ old('id_number') }}" required>
              </div>
            </div>
            <div class="mb-field">
              <label class="form-label">Vehicle Number (Optional)</label>
              <div class="input-group">
                <input type="text" name="vehicle_number" class="form-control" placeholder="ABC-123" value="{{ old('vehicle_number') }}">
              </div>
            </div>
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
            <div class="mb-field">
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
            <!-- <div class="mb-field">
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="terms">
              <label class="form-check-label" for="terms">I agree to the <a href="#" class="link-text">Terms of
                  Service</a> and <a href="#" class="link-text">Privacy Policy</a></label>
            </div>
          </div> -->
            <button type="submit" class="btn-primary-custom">Create Account</button>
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

</html>