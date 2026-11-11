@extends('layouts.app')

@section('title', 'Case: ' . $courtCase->case_number)
@section('header_title', 'Court Case Docket')
@section('header_subtitle', $courtCase->case_number . ' • ' . $courtCase->court_name)

@section('content')

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <a href="{{ route('cases.index') }}" class="btn btn-secondary btn-sm">&larr; Back to Cases</a>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('cases.edit', $courtCase) }}" class="btn btn-secondary btn-sm">Edit Case</a>
            <a href="{{ route('appearances.create', ['case_id' => $courtCase->id]) }}" class="btn btn-primary btn-sm">+ Schedule Hearing</a>
        </div>
    </div>

    <!-- Case Header Card -->
    <div class="card">
        <div class="card-header">
            <div>
                <span class="badge {{ $courtCase->offense_category === 'Capital' ? 'badge-danger' : 'badge-neutral' }}">
                    {{ $courtCase->offense_category }} Offense
                </span>
                <span class="badge badge-info">{{ $courtCase->case_status }}</span>
                @if($courtCase->has_legal_aid)
                    <span class="badge badge-success">Legal Aid Assigned</span>
                @endif
            </div>
            <span style="font-size: 12px; color: #64748b;">Registered: {{ $courtCase->created_at->format('d M Y') }}</span>
        </div>
        <div class="card-body">
            <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">
                {{ $courtCase->case_number }}
            </h2>
            <h4 style="font-size: 16px; font-weight: 700; color: #4a0e4e; margin-bottom: 12px;">
                {{ $courtCase->charge_title }}
            </h4>
            <p style="font-size: 14px; color: #334155; line-height: 1.5; margin-bottom: 20px;">
                {{ $courtCase->charge_particulars }}
            </p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; font-size: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
                <div>Court Authority: <strong>{{ $courtCase->court_name }}</strong></div>
                <div>Police File Ref: <strong>{{ $courtCase->police_file_number ?? 'None' }}</strong></div>
                <div>Presiding Judicial Officer: <strong>{{ $courtCase->presiding_officer ?? 'Registrar' }}</strong></div>
                <div>Prosecution Office: <strong>{{ $courtCase->prosecution_station ?? 'ODPP' }}</strong></div>
                <div>Lead State Attorney: <strong>{{ $courtCase->prosecutor_name ?? 'ODPP Desk' }}</strong></div>
                <div>Defense Counsel: <strong>{{ $courtCase->defense_counsel ?? 'Self / Legal Aid' }}</strong></div>
            </div>
        </div>
    </div>

    <!-- Accused Detainees in Custody -->
    <div class="card">
        <div class="card-header">
            <h3>Accused Detainees in Luzira Custody ({{ $courtCase->detainees->count() }})</h3>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Prison No.</th>
                        <th>Detainee Full Name</th>
                        <th>Facility Station</th>
                        <th>Custody Status</th>
                        <th>Days on Remand</th>
                        <th>Plea</th>
                        <th>Warrant Ref</th>
                        <th>Docket</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courtCase->detainees as $d)
                        @php
                            $alert = $d->remand_alert_level;
                        @endphp
                        <tr>
                            <td style="font-family: monospace; font-weight: 700; color: #4a0e4e;">{{ $d->prison_number }}</td>
                            <td>
                                <strong>{{ $d->full_name }}</strong>
                                <div style="font-size: 11px; color: #64748b;">NIN: {{ $d->national_id_nin ?? 'N/A' }}</div>
                            </td>
                            <td><span class="badge badge-neutral">{{ $d->station->code }}</span></td>
                            <td><span class="badge badge-warning">{{ $d->custody_status }}</span></td>
                            <td>
                                <span class="badge {{ $alert['class'] }}">{{ $alert['status'] }}</span>
                            </td>
                            <td>{{ $d->pivot->plea }}</td>
                            <td style="font-family: monospace; font-size: 12px;">{{ $d->pivot->remand_warrant_number ?? 'Pending' }}</td>
                            <td>
                                <a href="{{ route('detainees.show', $d) }}" class="btn btn-secondary btn-sm">View Docket</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: #64748b; padding: 24px;">
                                No detainees currently linked to this case docket.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Court Appearances for this Case -->
    <div class="card">
        <div class="card-header">
            <h3>Scheduled & Past Court Appearances</h3>
            <a href="{{ route('appearances.create', ['case_id' => $courtCase->id]) }}" class="btn btn-primary btn-sm">+ Add Hearing</a>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Detainee</th>
                        <th>Hearing Type</th>
                        <th>Status</th>
                        <th>Courtroom</th>
                        <th>Escort Officer</th>
                        <th>Remarks / Adjournment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courtCase->courtAppearances as $app)
                        <tr>
                            <td>
                                <strong style="color: #4a0e4e;">{{ $app->appearance_date->format('d M Y') }}</strong>
                                <div style="font-size: 11px; color: #64748b;">{{ $app->appearance_time ? date('h:i A', strtotime($app->appearance_time)) : '09:00 AM' }}</div>
                            </td>
                            <td><strong>{{ $app->detainee->full_name }}</strong></td>
                            <td><span class="badge badge-neutral">{{ $app->hearing_type }}</span></td>
                            <td><span class="badge badge-info">{{ $app->appearance_status }}</span></td>
                            <td>{{ $app->courtroom ?? 'Chamber' }}</td>
                            <td>{{ $app->escort_officer_name ?? 'Pending' }}</td>
                            <td>{{ $app->adjournment_reason ?? $app->outcome_notes ?? 'No notes' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: #64748b; padding: 20px;">
                                No appearances logged for this case yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
