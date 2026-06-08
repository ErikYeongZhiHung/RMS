<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="{{asset('uploads/favicon.png')}}">
  <title>Forgot Password</title>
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
        <h2 id="header-title">Forgot Password</h2>
        <p id="header-sub">Enter your email to receive reset instructions</p>
      </div>
      <form method="POST" action="{{ route('forgot.password') }}" class="ms-form ms-login-form">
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
            <div class="mb-field mb-4">
              <label class="form-label">Email address</label>
              <div class="input-group">
                <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
              </div>
            </div>
            <button type="sbumit" class="btn-primary-custom">Next</button>
          </div>
          </div>
        </form>
         <div class="auth-footer">
        <p id="footer-text">Already have an account? <a href="{{ route('login') }}" class="link-text">Login</a></p>
      </div>
    </div>
  </div>
  <div class="success-toast" id="toast"></div>

</body>

</html>