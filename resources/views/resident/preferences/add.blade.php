<x-app.header title="Resident Preferences" />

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
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
                    </svg>
                </div>
                <h2 class="text-dark">Resident Preferences</h2>
                <p class="m-0 text-dark">Tell us your room preferences for better allocation.</p>
            </div>

            <form method="POST" action="{{ route('resident.preferences.store') }}">
                @csrf

                <div class="auth-body">
                    <div class="form-panel">

                        <!-- ROOM TYPE -->
                        <div class="mb-field">
                            <label class="form-label">Room Type</label>
                            <select name="room_type" class="form-control" required>
                                <option value="">Select Room Type</option>
                                <option value="single">Single Room</option>
                                <option value="double">Double Room</option>
                            </select>
                        </div>

                        <!-- FLOOR -->
                        <div class="mb-field">
                            <label class="form-label">Preferred Floor</label>
                            <select name="preferred_floor" class="form-control">
                                <option value="any">Any</option>
                                <option value="ground">Ground Floor</option>
                                <option value="first">First Floor</option>
                                <option value="second">Second Floor</option>
                            </select>
                        </div>

                        <!-- CHECKBOX OPTIONS -->
                        <div class="mb-field">
                            <label class="form-label">Preferences</label>

                            <div class="row">

                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" name="preferences[]" id="near_parking" value="near_parking"
                                            class="form-check-input">
                                        <label for="near_parking" class="form-check-label">Near Parking</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" name="preferences[]" id="quiet_area" value="quiet_area"
                                            class="form-check-input">
                                        <label for="quiet_area" class="form-check-label">Quiet Area</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" name="preferences[]" id="near_elevator" value="near_elevator"
                                            class="form-check-input">
                                        <label for="near_elevator" class="form-check-label">Near Elevator</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" name="preferences[]" id="ground_floor" value="ground_floor"
                                            class="form-check-input">
                                        <label for="ground_floor" class="form-check-label">Ground Floor</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" name="preferences[]" id="window_view" value="window_view"
                                            class="form-check-input">
                                        <label for="window_view" class="form-check-label">Window View</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" name="preferences[]" id="study_friendly" value="study_friendly"
                                            class="form-check-input">
                                        <label for="study_friendly" class="form-check-label">Study Friendly Area</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" name="preferences[]" id="near_restroom" value="near_restroom"
                                            class="form-check-input">
                                        <label for="near_restroom" class="form-check-label">Near Restroom</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" name="preferences[]" id="friendly_area" value="friendly_area"
                                            class="form-check-input">
                                        <label for="friendly_area" class="form-check-label">Friendly Area</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" name="preferences[]" id="near_exit" value="near_exit"
                                            class="form-check-input">
                                        <label for="near_exit" class="form-check-label">Near Exit</label>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ADDITIONAL NOTES -->
                        <div class="mb-field">
                            <label class="form-label">Additional Notes</label>
                            <textarea name="additional_notes" class="form-control" rows="4"
                                placeholder="Any special request..."></textarea>
                        </div>

                        <button type="submit" class="btn-primary-custom">
                            Request Preferences
                        </button>

                    </div>
                </div>

            </form>

        </div>
    </div>
</div>

<x-app.footer />