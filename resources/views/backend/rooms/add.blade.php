<x-app.header title="Add Room" />
<style>
    .auth-header .logo-circle {
        background: rgba(33, 37, 41, 0.18) !important;
        border: 2px solid rgba(33, 37, 41, 0.18) !important;
    }
    .auth-header .logo-circle svg {
        fill: rgba(var(--bs-dark-rgb), var(--bs-text-opacity)) !important;
    }
</style>
<div class="content-area fade-in d-flex align-items-center">
    <div class="row m-0 justify-content-between w-100">
        <div class="auth-card col-md-12 p-0" style="max-width:100%;">
            <div class="auth-header" style="background: #f3f3f4;">
                <div class="logo-circle">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 10h18v10H3zM3 4h18v4H3z" />
                    </svg>
                </div>
                <h2 class="text-dark">
                    {{ isset($room) ? 'Edit Room' : 'Add New Room' }}
                </h2>
                <p class="m-0 text-dark">
                    Enter room details to create a new room.
                </p>
            </div>
            <form method="POST" action="{{ isset($room) ? route('admin.rooms.update', $room->id) : route('admin.rooms.store') }}"
                class="ms-form ms-register-form">
                @csrf
                <div class="auth-body">
                    <div class="form-panel">
                        {{-- Room Number --}}
                        <div class="mb-field">
                            <label class="form-label">Room Number</label>
                            <input type="text" name="room_number" class="form-control" placeholder="e.g. A-12"
                                value="{{ old('room_number', $room->room_number ?? '') }}" required>
                        </div>
                        {{-- Room Type --}}
                        <div class="mb-field">
                            <label class="form-label">Room Type</label>
                            <select name="type" class="form-control" required>
                                <option value="">Select Room Type</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type }}" {{ old('type', $room->type ?? '') == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Capacity --}}
                        <div class="mb-field">
                            <label class="form-label">Capacity</label>
                            <input type="number" name="capacity" class="form-control" placeholder="1, 2, 3..."
                                value="{{ old('capacity', $room->capacity ?? '') }}" required>
                        </div>
                         {{-- Capacity --}}
                        <div class="mb-field">
                            <label class="form-label">Monthly Rent (MYR)</label>
                            <input type="number" name="monthly_rent" class="form-control" placeholder="e.g 500"
                                value="{{ old('monthly_rent', $room->monthly_rent ?? '') }}" required>
                        </div>
                        <button type="submit" class="btn-primary-custom" style="width:max-content;">
                            {{ isset($room) ? 'Update Room' : 'Create Room' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<x-app.footer />