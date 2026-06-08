<x-app.header title="Notifications" />
<div class="content-area">
    <div class="data-section">
        <div class="section-header">
            <div>
                <h2 class="section-title">All Notifications</h2>
                <p class="text-muted mb-0">
                    View all system notifications in one place
                </p>
            </div>
        </div>
        <div class="table-container table-responsive" id="dataTable">
            <table class="data-table mb-3" id="msdatatable2">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications as $notification)
                        <tr>
                            <td>
                                @if($notification->is_read)
                                    <span class="status-badge status-online">Read</span>
                                @else
                                    <span class="status-badge status-offline">Unread</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ $notification->link }}"
                                   onclick="return markAsRead(event, {{ $notification->id }}, this)"
                                   style="text-decoration:none; color:inherit;">
                                    {{ $notification->message }}
                                </a>
                            </td>
                            <td>
                                {{ $notification->created_at->format('d M Y h:i A') }}
                            </td>
                            <td>
                                <a href="{{ $notification->link }}"
                                   class="btn btn-sm btn-primary"
                                   onclick="return markAsRead(event, {{ $notification->id }}, this)">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No notifications found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3 d-flex justify-content-center">
            {{ $notifications->links() }}
        </div>
    </div>
</div>
<x-app.footer />