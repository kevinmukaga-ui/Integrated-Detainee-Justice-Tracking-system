@extends('layouts.app')

@section('title', 'Court Calendar & Escort Management')
@section('header_title', 'Court Appearance Schedule & Escort Operations')
@section('header_subtitle', 'Coordinate daily court production runs between Luzira Complex and Kampala Court Registries')

@section('content')

    <!-- Top Action & Filter Row -->
    <div class="filter-bar">
        <form action="{{ route('appearances.index') }}" method="GET" class="filter-inputs">
            <select name="date_filter" class="form-control" style="width: 170px;" onchange="this.form.submit()">
                <option value="upcoming" {{ request('date_filter', 'upcoming') === 'upcoming' ? 'selected' : '' }}>Upcoming Hearings</option>
                <option value="today" {{ request('date_filter') === 'today' ? 'selected' : '' }}>Today's Cause List</option>
                <option value="adjourned" {{ request('date_filter') === 'adjourned' ? 'selected' : '' }}>Adjourned Cases</option>
                <option value="past" {{ request('date_filter') === 'past' ? 'selected' : '' }}>Past Records</option>
            </select>

            <input type="text" name="court" class="form-control" style="width: 240px;" placeholder="Filter by court (e.g. Buganda Road)..." value="{{ request('court') }}">

            <button type="submit" class="btn btn-secondary">Filter</button>

            @if(request()->hasAny(['date_filter', 'court']))
                <a href="{{ route('appearances.index') }}" class="btn btn-secondary" style="color: #64748b;">Reset</a>
            @endif
        </form>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('appearances.sheet', ['date' => date('Y-m-d')]) }}" target="_blank" class="btn btn-secondary">
                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Print Escort Manifest</span>
            </a>
            <a href="{{ route('appearances.create') }}" class="btn btn-primary">
                + Schedule Appearance
            </a>
        </div>
    </div>

    <!-- Cause List Table Card -->
    <div class="card">
        <div class="card-header">
            <h3>Court Production Cause List ({{ $appearances->total() }} Hearings Found)</h3>
            <span class="badge badge-neutral">Page {{ $appearances->currentPage() }} of {{ $appearances->lastPage() }}</span>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 26%;">Date, Time & Court</th>
                        <th style="width: 24%;">Detainee & Station</th>
                        <th style="width: 24%;">Case & Charge</th>
                        <th style="width: 14%;">Hearing & Status</th>
                        <th style="width: 12%; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appearances as $app)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <strong style="color: #0284c7; font-size: 13.5px;">{{ $app->appearance_date->format('d M Y') }}</strong>
                                    <span style="font-size: 11px; color: #64748b;">• {{ $app->appearance_time ? date('h:i A', strtotime($app->appearance_time)) : '09:00 AM' }}</span>
                                </div>
                                <div style="font-weight: 600; color: #1e293b; font-size: 12.5px; margin-top: 2px;">{{ $app->courtCase->court_name }}</div>
                                <div style="font-size: 11px; color: #64748b;">{{ $app->courtroom ?? 'Chamber / Main Room' }}</div>
                            </td>
                            <td>
                                <strong style="color: #0f172a; font-size: 13.5px;">{{ $app->detainee->full_name }}</strong>
                                <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                                    No: <strong style="font-family: monospace; color: #0284c7;">{{ $app->detainee->prison_number }}</strong>
                                    • <span class="badge badge-neutral" style="font-size: 9.5px; padding: 1px 4px;">{{ $app->detainee->station->code }}</span>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 12px; font-weight: 700; color: #0f172a; font-family: monospace;">
                                    {{ $app->courtCase->case_number }}
                                </div>
                                <div style="font-size: 12px; color: #334155; margin-top: 2px; font-weight: 600;">
                                    {{ $app->courtCase->charge_title }}
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 4px; flex-wrap: wrap;">
                                    <span class="badge badge-neutral">{{ $app->hearing_type }}</span>
                                    @if($app->appearance_status === 'Produced in Court')
                                        <span class="badge badge-success">Produced</span>
                                    @elseif($app->appearance_status === 'Scheduled')
                                        <span class="badge badge-info">Scheduled</span>
                                    @elseif($app->appearance_status === 'Adjourned')
                                        <span class="badge badge-warning">Adjourned</span>
                                    @else
                                        <span class="badge badge-danger">{{ $app->appearance_status }}</span>
                                    @endif
                                </div>
                                <div style="font-size: 10.5px; color: #64748b; margin-top: 3px;">
                                    Escort: {{ $app->escort_officer_name ?? 'Senior Escort Guard' }}
                                </div>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 4px;">
                                    <button onclick="openOutcomeModal({{ $app->id }}, '{{ addslashes($app->detainee->full_name) }}', '{{ $app->courtCase->case_number }}')" class="btn btn-secondary btn-sm" title="Record court proceedings">
                                        Outcome
                                    </button>
                                    <a href="{{ route('detainees.show', $app->detainee) }}" class="btn btn-secondary btn-sm" style="color: #64748b;" title="View Inmate Docket">
                                        Docket
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b; padding: 32px;">
                                No court appearance records match the active criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                                No court appearance records match the active criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding: 16px 20px; border-top: 1px solid #e2e8f0;">
            {{ $appearances->links() }}
        </div>
    </div>

    <!-- MODAL: Log Court Appearance Outcome & Adjournment -->
    <div class="modal-overlay" id="modalOutcome">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Record Court Hearing Outcome</h3>
                <button onclick="closeModal('modalOutcome')" class="modal-close">&times;</button>
            </div>
            <form id="formOutcome" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <p style="font-size: 13px; color: #475569; margin-bottom: 16px;" id="outcomeDetaineeLabel">
                        Recording hearing outcome for detainee.
                    </p>

                    <div class="form-group">
                        <label for="appearance_status">Appearance Outcome Status <span style="color: red;">*</span></label>
                        <select name="appearance_status" id="appearance_status" class="form-control" required onchange="toggleAdjournmentFields(this.value)">
                            <option value="Produced in Court">Produced in Court (Hearing Conducted)</option>
                            <option value="Adjourned">Adjourned (Matter Deferred)</option>
                            <option value="Not Produced - Transport Lack">Not Produced - Transport Breakdown / Fuel Shortage</option>
                            <option value="Not Produced - Sick">Not Produced - Detainee Hospitalized / Unfit</option>
                            <option value="Not Produced - Court Not Sitting">Not Produced - Magistrate / Judge Absent</option>
                        </select>
                    </div>

                    <div class="form-group" id="groupAdjournmentReason">
                        <label for="adjournment_reason">Reason for Adjournment / Non-Production</label>
                        <textarea name="adjournment_reason" id="adjournment_reason" class="form-control" placeholder="e.g. State witnesses absent, defense counsel requested time to review disclosures..."></textarea>
                    </div>

                    <div class="form-group" id="groupNextAppearance">
                        <label for="next_appearance_date">Next Adjourned Appearance Date</label>
                        <input type="date" name="next_appearance_date" id="next_appearance_date" class="form-control">
                        <small style="color: #64748b; font-size: 11.5px;">Auto-creates the next scheduled appearance in the court calendar.</small>
                    </div>

                    <div class="form-group">
                        <label for="outcome_notes">Presiding Judicial Orders / General Notes</label>
                        <textarea name="outcome_notes" id="outcome_notes" class="form-control" placeholder="Remand extended, witness summons issued, bail ruling scheduled..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal('modalOutcome')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Hearing Outcome</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function openOutcomeModal(id, detaineeName, caseNumber) {
        document.getElementById('formOutcome').action = '/appearances/' + id + '/outcome';
        document.getElementById('outcomeDetaineeLabel').innerHTML = 'Recording court outcome for <strong>' + detaineeName + '</strong> (Case No: <strong>' + caseNumber + '</strong>)';
        openModal('modalOutcome');
    }

    function toggleAdjournmentFields(val) {
        const groupAdj = document.getElementById('groupAdjournmentReason');
        const groupNext = document.getElementById('groupNextAppearance');
        if (val === 'Produced in Court') {
            groupAdj.style.display = 'none';
        } else {
            groupAdj.style.display = 'block';
        }
    }
</script>
@endpush
