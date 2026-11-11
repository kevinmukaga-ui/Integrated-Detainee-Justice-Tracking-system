@extends('layouts.app')

@section('title', 'Inter-Station Transfers')
@section('header_title', 'Inter-Station Transfers Registry')
@section('header_subtitle', 'Manage custodial relocations between Luzira Upper, Murchison Bay, and Luzira Women\'s Prison')

@section('content')

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; gap: 10px; align-items: center;">
            <span class="badge badge-neutral" style="font-size: 13px; padding: 6px 12px;">
                Total Transfers: {{ $transfers->total() }}
            </span>
        </div>

        <button onclick="openModal('modalNewTransfer')" class="btn btn-primary">
            + Request Inter-Station Transfer
        </button>
    </div>

    <!-- Transfers Table Card -->
    <div class="card">
        <div class="card-header">
            <h3>Custody Transfer Log</h3>
            <span class="badge badge-neutral">Showing Page {{ $transfers->currentPage() }} of {{ $transfers->lastPage() }}</span>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Transfer Date</th>
                        <th>Detainee Particulars</th>
                        <th>Origin Station</th>
                        <th>Destination Station</th>
                        <th>Transfer Reason</th>
                        <th>Authorized By</th>
                        <th>Escort Officer</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transfers as $tr)
                        <tr>
                            <td style="white-space: nowrap; font-size: 13px; color: #475569;">
                                {{ $tr->transfer_date->format('d M Y') }}
                            </td>
                            <td>
                                <strong>{{ $tr->detainee->full_name }}</strong>
                                <div style="font-size: 11px; color: #0284c7; font-family: monospace;">{{ $tr->detainee->prison_number }}</div>
                            </td>
                            <td><span class="badge badge-neutral">{{ $tr->fromStation->name }}</span></td>
                            <td><strong style="color: #0284c7;">{{ $tr->toStation->name }}</strong></td>
                            <td style="font-size: 13px; max-width: 200px;">{{ $tr->transfer_reason }}</td>
                            <td style="font-size: 12px;">{{ $tr->authorized_by }}</td>
                            <td style="font-size: 12px;">{{ $tr->escort_officer_name ?? 'Senior Escort Guard' }}</td>
                            <td>
                                @if($tr->status === 'Completed')
                                    <span class="badge badge-success">Completed</span>
                                @elseif($tr->status === 'In Transit')
                                    <span class="badge badge-info">In Transit</span>
                                @else
                                    <span class="badge badge-warning">{{ $tr->status }}</span>
                                @endif
                            </td>
                            <td style="white-space: nowrap;">
                                @if($tr->status !== 'Completed' && $tr->status !== 'Cancelled')
                                    <form action="{{ route('transfers.status', $tr) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        @if($tr->status === 'Pending Approval')
                                            <input type="hidden" name="status" value="In Transit">
                                            <button type="submit" class="btn btn-secondary btn-sm" title="Mark In Transit">Dispatch</button>
                                        @elseif($tr->status === 'In Transit')
                                            <input type="hidden" name="status" value="Completed">
                                            <button type="submit" class="btn btn-primary btn-sm" title="Confirm Receipt at Destination">Confirm Receipt</button>
                                        @endif
                                    </form>
                                @else
                                    <span style="font-size: 12px; color: #059669; font-weight: 600;">✓ Finalized</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; color: #64748b; padding: 32px;">
                                No transfer records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding: 16px 20px; border-top: 1px solid #e2e8f0;">
            {{ $transfers->links() }}
        </div>
    </div>

    <!-- MODAL: New Transfer Request -->
    <div class="modal-overlay" id="modalNewTransfer">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Request Inter-Station Transfer</h3>
                <button onclick="closeModal('modalNewTransfer')" class="modal-close">&times;</button>
            </div>
            <form action="{{ route('transfers.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="detainee_id">Select Detainee <span style="color: red;">*</span></label>
                        <select name="detainee_id" id="detainee_id" class="form-control" required onchange="updateOriginStation(this)">
                            <option value="">-- Choose detainee --</option>
                            @foreach($detainees as $d)
                                <option value="{{ $d->id }}" data-station-id="{{ $d->station_id }}" data-station-name="{{ $d->station->name }}">
                                    {{ $d->full_name }} ({{ $d->prison_number }}) - At {{ $d->station->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="from_station_id" id="from_station_id">

                    <div class="form-group">
                        <label>Current Station</label>
                        <input type="text" id="origin_station_display" class="form-control" disabled placeholder="Select detainee first">
                    </div>

                    <div class="form-group">
                        <label for="to_station_id">Destination Station <span style="color: red;">*</span></label>
                        <select name="to_station_id" id="to_station_id" class="form-control" required>
                            @foreach($stations as $s)
                                <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="transfer_date">Transfer Date <span style="color: red;">*</span></label>
                        <input type="date" name="transfer_date" id="transfer_date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="form-group">
                        <label for="transfer_reason">Transfer Reason <span style="color: red;">*</span></label>
                        <select name="transfer_reason" id="transfer_reason" class="form-control" required>
                            <option value="Security Re-classification (Capital Committal)">Security Re-classification (Capital Committal)</option>
                            <option value="Medical Referral / Hospital Ward Placement">Medical Referral / Hospital Ward Placement</option>
                            <option value="Court Proximity & Escort Logistics">Court Proximity & Escort Logistics</option>
                            <option value="De-congestion of Cell Blocks">De-congestion of Cell Blocks</option>
                            <option value="Disciplinary Transfer">Disciplinary Transfer</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="authorized_by">Authorizing Officer <span style="color: red;">*</span></label>
                        <input type="text" name="authorized_by" id="authorized_by" class="form-control" required value="Commissioner of Prisons (Custodial)">
                    </div>

                    <div class="form-group">
                        <label for="escort_officer_name">Escort Officer Assigned</label>
                        <input type="text" name="escort_officer_name" id="escort_officer_name" class="form-control" placeholder="e.g. Principal Officer II James Mukasa">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal('modalNewTransfer')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Transfer Request</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function updateOriginStation(select) {
        const option = select.options[select.selectedIndex];
        const stationId = option.getAttribute('data-station-id');
        const stationName = option.getAttribute('data-station-name');
        document.getElementById('from_station_id').value = stationId || '';
        document.getElementById('origin_station_display').value = stationName || '';
    }
</script>
@endpush
