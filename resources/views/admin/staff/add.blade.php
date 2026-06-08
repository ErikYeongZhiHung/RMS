<x-app.header title="Add Staff" />
<style>
    .auth-header .logo-circle {
        background: rgba(33, 37, 41, 0.18) !important;
        border: 2px solid rgba(33, 37, 41, 0.18) !important;
    }
    .auth-header .logo-circle svg {
        fill: rgba(var(--bs-dark-rgb), var(--bs-text-opacity)) !important;
    }
</style>
<!-- Content Area -->
<div class="content-area fade-in d-flex align-items-center">
    <div class="row m-0 justify-content-between w-100">
        <!-- Profile Information Form -->
        <div class="auth-card col-md-12 p-0" style="max-width:100%;">
            <div class="auth-header" style="background: #f3f3f4;">
                <div class="logo-circle">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z" />
                    </svg>
                </div>
                <h2 class="text-dark">Add New Staff Member</h2>
                <p class="m-0 text-dark">Enter staff details to create a new account.</p>
            </div>
            <form method="POST" action="{{ isset($staff) ? route('admin.staff.update',$staff->id) : route('admin.staff.store') }}" class="ms-form ms-register-form ms-staff-form">
                @csrf
                <div class="auth-body">
                    <div id="signup-panel" class="form-panel">
                        <div class="name-row mb-field">
                            <div>
                                <label class="form-label">First name</label>
                                <div class="input-group">
                                    <input type="text" name="first_name" class="form-control" placeholder="Erik"
                                        value="{{ old('first_name', $staff->first_name ?? '') }}" required>
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Last name</label>
                                <input type="text" name="last_name" class="form-control" placeholder="Yeong"
                                    value="{{ old('last_name', $staff->last_name ?? '') }}" required>
                            </div>
                        </div>
                        <div class="mb-field">
                            <label class="form-label">Email address</label>
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" placeholder="abc123@example.com"
                                    value="{{ old('email', $staff->email ?? '') }}" required>
                            </div>
                        </div>
                        @if (!isset($staff) && empty($staff))
                        <div class="mb-field">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" minlength="8" class="form-control"
                                    placeholder="Min. 8 characters" id="signup-pass"
                                    oninput="checkStrength(this.value)">
                                <button class="eye-btn" onclick="togglePass('signup-pass',this)" type="button">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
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
                                <input type="password" name="password_confirmation" minlength="8" class="form-control"
                                    placeholder="Repeat password" id="confirm-pass">
                                <button class="eye-btn" onclick="togglePass('confirm-pass',this)" type="button">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        @endif
                        <button type="submit" class="btn-primary-custom" style="width:max-content;">{{ isset($staff) ? 'Update' : 'Create' }} Staff Account</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<x-app.footer />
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