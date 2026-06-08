<x-app.header title="Resident Preferences" />
<!-- Content Area -->
<div class="content-area fade-in d-flex align-items-center">
    <div class="w-100">
        <div class="data-section">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Resident Preferences</h2>
                    <p class="text-muted mb-0" style="font-size: 13px;">
                        Overview of all saved resident room preferences.
                    </p>
                </div>
                <div class="section-actions">
                    <a href="{{ route('resident.preferences.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        <span>Add Preference</span>
                    </a>
                </div>
            </div>
            <div class="table-container table-responsive" id="dataTable">
                <table class="data-table" id="msdatatable">
                    <thead>
                        <tr>
                            <th>SR #</th>
                            <th>Room Type</th>
                            <th>Floor</th>
                            <th style="max-width: 230px;">Preferences</th>
                            <th>Notes</th>
                            <th>Status</th>
                            <!-- <th>Date</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($preferences as $key => $pref)
                            <tr>
                                <td>
                                    <span class="pump-id">
                                        PR{{ str_pad($pref->id, 3, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td>
                                    {{ ucfirst($pref->room_type) }}
                                </td>
                                <td>
                                    {{ ucfirst($pref->preferred_floor ?? 'N/A') }}
                                </td>
                               <td>
                                    @php
                                        $prefs = is_array($pref->preferences)
                                            ? $pref->preferences
                                            : (json_decode($pref->preferences, true) ?? []);
                                    @endphp
                                    @if(!empty($prefs) && is_array($prefs))
                                        @foreach($prefs as $key)
                                            <span class="status-badge status-warning mb-1" style="display:inline-block;">
                                                {{ ucfirst(str_replace('_', ' ', $key)) }}
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="status-badge status-offline">
                                            No Preferences
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size: 12px;">
                                        {{ \Illuminate\Support\Str::limit($pref->additional_notes, 30, '...') }}
                                    </span>
                                </td>
                                <td><span class="status-badge status-{{ $pref->status == 'pending' ? 'offline' : 'online' }}">{{ ucfirst($pref->status) ?? 'Pending' }}</span></td>
                                <!-- <td>
                                    <span class="revenue-amount">
                                        {{ $pref->created_at->format('d M Y') }}
                                    </span>
                                </td> -->
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    No preferences found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<x-app.footer />