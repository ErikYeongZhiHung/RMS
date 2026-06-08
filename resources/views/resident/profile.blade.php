<x-app.header title="My Profile" />
<!-- Content Area -->
 @php
    $vehicles = old(
        'vehicle_numbers',
        auth()->user()->vehicle_numbers ?? []
    );
@endphp
<div class="content-area fade-in ms-center-page d-flex align-items-center" style="height:unset;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-md-12">
                <div class="row m-0 justify-content-between">
                    <!-- Profile Information Form -->
                    <div class="auth-card col-md-8 p-0" style="max-width:67%;">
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
                        <form method="POST" action="{{ route('resident.profile') }}" class="ms-form">
                            @csrf
                            <div class="auth-body">
                                <div class="row m-0">
                                    <div class="mb-3 col-md-6">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="first_name" class="form-control"
                                        value="{{ old('first_name', auth()->user()->first_name) }}" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="last_name" class="form-control"
                                        value="{{ old('last_name', auth()->user()->last_name) }}" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', auth()->user()->email) }}" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="phone_no" class="form-control"
                                        value="{{ old('phone_no', auth()->user()->phone_no ?? '') }}" required>
                                </div>
                           {{-- Car Park Requirement --}}
                            <div class="mb-4">
                                <label class="form-label">Car Park Requirement</label>
                                <select name="carpark_required" class="form-control" id="carpark_required">
                                    @for($i = 1; $i <= 7; $i++)
                                        <option value="{{ $i }}"
                                            {{ old('carpark_required', auth()->user()->carpark_required ?? 1) == $i ? 'selected' : '' }}>
                                            {{ $i }} car park slot{{ $i > 1 ? 's' : '' }}
                                        </option>
                                    @endfor
                                </select>
                                <small class="text-success">
                                    Select number of car park slots.
                                </small>
                            </div>
                            {{-- Vehicle Numbers Dynamic --}}
                            <div class="mb-3">
                                <div id="vehicle-wrapper" class="row"></div>
                            </div>
                                {{-- Additional Car Park Reason --}}
                                <div class="mb-4" id="additional_carpark_reason_wrapper"
                                    style="{{ (old('carpark_required', auth()->user()->carpark_required ?? 1) > 1) ? '' : 'display:none;' }}">
                                    <label class="form-label">Additional Car Park Request Reason</label>
                                    <textarea name="carpark_reason" class="form-control" rows="3"
                                        placeholder="Example: I own more than one vehicle.">{{ old('carpark_reason', auth()->user()->carpark_reason ?? '') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-3 justify-content-center">
                                    <i class="fas fa-save"></i> Update Profile
                                </button>
                            </div>
                            </div>
                        </form>
                    </div>
                    <!-- Change Password Form -->
                    <div class="auth-card col-md-8 p-0" style="max-width:30%;height: fit-content;">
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
                        <form method="POST" action="{{ route('resident.password.update') }}" class="ms-form">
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
    let existingVehicles = @json($vehicles);
    function generateVehicleFields(count, values = []) {
        let wrapper = document.getElementById('vehicle-wrapper');
        wrapper.innerHTML = '';
        for (let i = 0; i < count; i++) {
            let value = values[i] ?? '';
            let html = `
                <div class="mb-3 vehicle-item col-md-4">
                    <label class="form-label">Vehicle ${i + 1} Number</label>
                    <input type="text"
                        name="vehicle_numbers[]"
                        class="form-control"
                        value="${value}"
                        placeholder="ABC-123-${i + 1}">
                </div>
            `;
            wrapper.insertAdjacentHTML('beforeend', html);
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        let select = document.getElementById('carpark_required');
        function render() {
            let count = parseInt(select.value || 1);
            generateVehicleFields(count, existingVehicles);
        }
        render();
        select.addEventListener('change', function () {
            render();
        });
    });
</script>