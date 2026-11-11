@extends('layouts.app')

@section('title', 'Constitutional Remand Limit Watch')
@section('header_title', 'Constitutional Remand Watch (Article 23(6))')
@section('header_subtitle', 'Automated statutory threshold tracking: 60 days (Non-Capital) & 180 days (Capital) mandatory bail watch')

@section('content')

    <!-- Summary Statistics Grid -->
    <div class="stat-grid">
        <div class="stat-card" style="border-left: 4px solid #dc2626;">
            <div class="stat-info">
                <h3>Overdue Remand</h3>
                <div class="stat-value" style="color: #dc2626;">{{ $overdueList->count() }}</div>
                <div class="stat-desc">Exceeded constitutional threshold</div>
            </div>
            <div class="stat-icon red">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>

        <div class="stat-card" style="border-left: 4px solid #ea580c;">
            <div class="stat-info">
                <h3>Critical (120-179 Days)</h3>
                <div class="stat-value" style="color: #ea580c;">{{ $criticalList->count() }}</div>
                <div class="stat-desc">Approaching 180d capital committal</div>
            </div>
            <div class="stat-icon amber">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div class="stat-card" style="border-left: 4px solid #d97706;">
            <div class="stat-info">
                <h3>Warning (45-59 Days)</h3>
                <div class="stat-value" style="color: #d97706;">{{ $warningList->count() }}</div>
                <div class="stat-desc">Approaching 60d non-capital bail</div>
            </div>
            <div class="stat-icon amber">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div class="stat-card" style="border-left: 4px solid #059669;">
            <div class="stat-info">
                <h3>Statutory Compliance</h3>
                <div class="stat-value" style="color: #059669;">{{ $normalList->count() }}</div>
                <div class="stat-desc">Within standard timelines</div>
            </div>
            <div class="stat-icon green">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Legal Framework Notice & Automated Alert Dispatch -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div style="max-width: 750px;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                <span class="badge badge-neutral" style="font-weight: 700;">CONSTITUTIONAL PROVISION</span>
                <strong style="color: #0f172a; font-size: 14.5px;">Constitution of the Republic of Uganda (1995), Article 23(6)</strong>
            </div>
            <p style="font-size: 13px; color: #64748b; line-height: 1.4;">
                "(b) In the case of an offense triable by the High Court as well as by a subordinate court, if that person is remanded for <strong>60 days</strong> before trial; or (c) in the case of an offense triable only by the High Court, if that person is remanded for <strong>180 days</strong> before committal, that person shall be released on bail on such reasonable conditions as court considers reasonable."
            </p>
        </div>

        <form action="{{ route('remand-watch.trigger-alerts') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger" style="box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.3);">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span>Dispatch Overdue Notices to ODPP & Legal Aid</span>
            </button>
        </form>
    </div>

    <!-- Active Remandees Table -->
    <div class="card">
        <div class="card-header">
            <h3>Active Pre-Trial Remandees ({{ $allRemandees->count() }} Total Tracked)</h3>
            <div style="display: flex; gap: 8px;">
                <input type="text" data-table-filter="tableRemandWatch" class="form-control" style="width: 220px; padding: 5px 10px; font-size: 13px;" placeholder="Quick filter table...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="tableRemandWatch">
                <thead>
                    <tr>
                        <th>Detainee Particulars</th>
                        <th>Station</th>
                        <th>Remand Start</th>
                        <th>Days Elapsed</th>
                        <th>Offense Class</th>
                        <th>Statutory Limit</th>
                        <th>Constitutional Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allRemandees as $d)
                        @php
                            $alert = $d->remand_alert_level;
                            $firstCase = $d->courtCases->first();
                            $isCap = $d->isCapitalOffense();
                        @endphp
                        <tr>
                            <td>
                                <strong style="color: #0f172a; font-size: 14px;">{{ $d->full_name }}</strong>
                                <div style="font-size: 11.5px; color: #0284c7; font-family: monospace;">{{ $d->prison_number }}</div>
                            </td>
                            <td>
                                <span class="badge badge-neutral">{{ $d->station->code }}</span>
                                <div style="font-size: 11px; color: #64748b;">{{ $d->cell_block ?? 'Cell Block' }}</div>
                            </td>
                            <td style="font-size: 13px; color: #475569; white-space: nowrap;">
                                {{ $d->remand_start_date ? $d->remand_start_date->format('d M Y') : 'N/A' }}
                            </td>
                            <td>
                                <div style="font-size: 16px; font-weight: 800; color: {{ $alert['level'] === 'overdue' ? '#dc2626' : ($alert['level'] === 'critical' ? '#ea580c' : '#0f172a') }}; font-variant-numeric: tabular-nums;">
                                    {{ $d->days_on_remand }} days
                                </div>
                                <div class="remand-meter" style="width: 110px;">
                                    @php
                                        $pct = min(100, round(($d->days_on_remand / $alert['limit']) * 100));
                                    @endphp
                                    <div class="remand-fill {{ $alert['level'] }}" style="width: {{ $pct }}%;"></div>
                                </div>
                            </td>
                            <td>
                                @if($firstCase)
                                    <span class="badge {{ $isCap ? 'badge-danger' : 'badge-neutral' }}">
                                        {{ $firstCase->offense_category }}
                                    </span>
                                    <div style="font-size: 11.5px; color: #475569; max-width: 170px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $firstCase->charge_title }}">
                                        {{ $firstCase->charge_title }}
                                    </div>
                                @else
                                    <span style="color: #94a3b8; font-size: 12px;">Unlinked</span>
                                @endif
                            </td>
                            <td style="font-size: 13px; font-weight: 600; color: #64748b;">
                                {{ $alert['limit'] }} days max
                            </td>
                            <td>
                                <span class="badge {{ $alert['class'] }}">
                                    {{ $alert['status'] }}
                                </span>
                            </td>
                            <td style="white-space: nowrap;">
                                <a href="{{ route('detainees.show', $d) }}" class="btn btn-secondary btn-sm">
                                    Docket Profile
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: #64748b; padding: 30px;">
                                No pre-trial remand detainees found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
