<x-app.header title="Resident Details" />

<div class="content-area">
    <div class="back-to-page mb-4">
        <a href="{{ route('admin.residents.index') }}" class="btn btn-dark">
            <i class="fas fa-arrow-left"></i> Back 
        </a>
    </div>
    <div class="data-section">

        {{-- HEADER --}}
        <div class="section-header">
            <div>
                <h2 class="section-title">Resident Details</h2>
                <p class="text-muted mb-0" style="font-size: 13px;">
                    Complete profile, room assignment, and preferences.
                </p>
            </div>
        </div>

        <div class="row p-4">

            {{-- LEFT SIDE --}}
            <div class="col-md-8">

                {{-- Preferences --}}
                <div class="card p-4 mb-3">
                    <h6 class="section-title mb-3">Preferences</h6>

                    @if($preferences->count())

                        @foreach($preferences as $pref)

                            @php
                                $prefs = is_array($pref->preferences)
                                    ? $pref->preferences
                                    : json_decode($pref->preferences, true);
                            @endphp

                            <div class="mb-3 p-3 border rounded">

                                <div class="mb-2">
                                    <strong>Room Type:</strong>
                                    {{ ucfirst($pref->room_type) }}
                                </div>

                                <div class="mb-2">
                                    <strong>Floor:</strong>
                                    {{ ucfirst($pref->preferred_floor ?? 'N/A') }}
                                </div>

                                <div class="mb-2">
                                    <strong>Preferences:</strong><br>

                                    @foreach($prefs ?? [] as $key)
                                        <span class="status-badge status-online mb-1 d-inline-block">
                                            {{ ucfirst(str_replace('_',' ', $key)) }}
                                        </span>
                                    @endforeach
                                </div>

                                <div class="mb-0">
                                    <strong>Notes:</strong>
                                    <p class="mb-0 text-muted">
                                        {{ $pref->additional_notes ?? '-' }}
                                    </p>
                                </div>

                            </div>

                        @endforeach

                    @else
                        <p class="text-muted">No preferences found</p>
                    @endif
                </div>

            </div>

            {{-- RIGHT SIDE --}}
            <div class="col-md-4">

                {{-- Resident Info --}}
                <div class="card p-4">
                    <h6 class="section-title mb-3">Resident Info</h6>

                    <div class="mb-3">
                        <small class="text-muted">Name</small>
                        <p class="mb-0">
                            {{ $resident->first_name }} {{ $resident->last_name }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Email</small>
                        <p class="mb-0">{{ $resident->email }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Room</small>
                        <p class="mb-0">
                            <span class="status-badge status-{{ ($resident->roomAssignment && $resident->roomAssignment->room) ? 'online' : 'offline' }}">
                                {{ $resident->roomAssignment->room->room_number ?? 'Not Assigned' }}
                            </span>
                        </p>
                    </div>
                </div>

                {{-- ACTION BOX --}}
                <div class="card p-4 mt-3">
                    <h6 class="section-title mb-3">Room Action</h6>

                    @if($resident->roomAssignment && $resident->roomAssignment->room_status === 'active')

                        <form method="POST" action="{{ route('admin.residents.unassign', $resident->roomAssignment->id) }}">
                            @csrf
                            <button class="btn btn-warning w-100 p-3 justify-content-center">
                                Vacate Room
                            </button>
                        </form>

                    @else

                        <form method="POST" action="{{ route('admin.residents.assign.store', $resident->id) }}">
                            @csrf

                            <select name="room_id" class="form-control mb-2" required>
                                <option value="">Select Room</option>
                                @foreach(App\Models\Room::all() as $room)
                                    <option value="{{ $room->id }}">
                                        {{ $room->room_number }} - {{ ucfirst($room->type) }} ({{ $room->capacity }} pax)
                                    </option>
                                @endforeach
                            </select>

                            <button class="btn btn-primary w-100 p-3 justify-content-center">
                                Assign Room
                            </button>
                        </form>

                    @endif

                </div>

            </div>

        </div>

    </div>
</div>

<x-app.footer />