<x-app.header title="My Profile" />
<!-- Content Area -->
<div class="content-area fade-in ms-center-page d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-md-12">
                <div class="row m-0 justify-content-between">
                    <!-- Profile Information Form -->
                    <div class="auth-card col-md-6 p-0">
                        <div class="auth-header bg-dark">
                            <div class="logo-circle">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z" />
                                </svg>
                            </div>
                            <h2>Personal Information</h2>
                            <p>Update your profile details</p>
                        </div>
                        <form method="POST" action="{{ route('staff.profile') }}" class="ms-form">
                            @csrf
                            <div class="auth-body">
                                <div class="mb-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="first_name" class="form-control"
                                        value="{{ old('first_name', auth()->user()->first_name) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="last_name" class="form-control"
                                        value="{{ old('last_name', auth()->user()->last_name) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', auth()->user()->email) }}" required>
                                </div>
                                <!-- <div class="mb-4">
                                <label class="form-label">Phone Number (Optional)</label>
                                <input type="tel" name="phone" class="form-control" 
                                       value="{{ old('phone', auth()->user()->phone ?? '') }}">
                            </div> -->
                                <button type="submit" class="btn btn-primary w-100 py-3 justify-content-center">
                                    <i class="fas fa-save"></i> Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- Change Password Form -->
                    <div class="auth-card col-md-6 p-0">
                        <div class="auth-header bg-dark">
                            <div class="logo-circle">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z" />
                                </svg>
                            </div>
                            <h2>Change Password</h2>
                            <p>Ensure your account is secure</p>
                        </div>
                        <form method="POST" action="{{ route('staff.password.update') }}" class="ms-form">
                            @csrf
                            <div class="auth-body">
                                <div class="mb-3">
                                    <label class="form-label">Current Password</label>
                                    <div class="input-group">
                                        <input type="password" name="current_password" id="current_pass"
                                            class="form-control" required>
                                        <button class="eye-btn" onclick="togglePass('current_pass', this)"
                                            type="button">
                                            👁
                                        </button>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <div class="input-group">
                                        <input type="password" name="password" minlength="8" id="new_pass"
                                            class="form-control" minlength="8" required>
                                        <button class="eye-btn" onclick="togglePass('new_pass', this)" type="button">
                                            👁
                                        </button>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Confirm New Password</label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" minlength="8"
                                            id="confirm_pass" class="form-control" required>
                                        <button class="eye-btn" onclick="togglePass('confirm_pass', this)"
                                            type="button">
                                            👁
                                        </button>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-danger w-100 py-3 justify-content-center">
                                    <i class="fas fa-key"></i> Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<x-app.footer />
<script>
    function togglePass(id, btn) {
        const input = document.getElementById(id);
        const isText = input.type === 'text';
        input.type = isText ? 'password' : 'text';
        btn.textContent = isText ? '👁' : '🙈';
    }
</script>