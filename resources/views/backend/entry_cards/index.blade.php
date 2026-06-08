<x-app.header title="Entry Cards" />

<div class="content-area fade-in d-flex align-items-center">
    <div class="w-100">

        <div class="data-section">

            {{-- HEADER --}}
            <div class="section-header">
                <div>
                    <h2 class="section-title">Entry Card List</h2>
                    <p class="text-muted mb-0" style="font-size: 13px;">
                        Manage resident entry cards and access control.
                    </p>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="table-container table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>SR #</th>
                            <th>Resident</th>
                            <th>Card Number</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($cards as $card)

                            <tr>

                                {{-- SR --}}
                                <td>
                                    <span class="pump-id">
                                        EC{{ str_pad($card->id, 3, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                {{-- Resident (SAFE NULL CHECK) --}}
                                <td>
                                    {{ $card->resident->first_name ?? '' }}
                                    {{ $card->resident->last_name ?? '' }}
                                </td>

                                {{-- CARD NUMBER --}}
                                <td>
                                    <strong>{{ $card->card_number }}</strong>
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if($card->status)
                                        <span class="status-badge status-online">Active</span>
                                    @else
                                        <span class="status-badge status-offline">Blocked</span>
                                    @endif
                                </td>

                                {{-- ACTION --}}
                                <td>

                                    @if($card->status)

                                        <form method="POST" action="{{ route('admin.entry.cards.block', $card->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-danger">
                                                Block
                                            </button>
                                        </form>

                                    @else

                                        <form method="POST" action="{{ route('admin.entry.cards.unblock', $card->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-success">
                                                Unblock
                                            </button>
                                        </form>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No entry cards found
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