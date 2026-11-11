@extends('layouts.app')

@section('title', 'Luzira Complex Dashboard')
@section('header_title', 'Luzira Complex Detainee Justice Dashboard')
@section('header_subtitle', 'Integrated Justice Chain Monitoring: Uganda Prisons • Judiciary (ECCMIS) • ODPP (PROCAMIS)')

@section('content')

    <!-- Top Statistical KPI Grid -->
    <div class="stat-grid">
        <!-- Detainees Card -->
        <div class="stat-card">
            <div class="stat-info">
                <h3>Total In Custody</h3>
                <div class="stat-value" style="color: #4a0e4e;">{{ number_format($totalDetainees) }}</div>
                <div class="stat-desc">
                    <span style="color: #4a0e4e; font-weight: 700;">{{ $convictedCount }} Convicted</span> • {{ $dischargedCount }} Released
                </div>
            </div>
            <div class="stat-icon purple">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        <!-- Remand Ratio Card -->
        <div class="stat-card">
            <div class="stat-info">
                <h3>Pre-Trial Remand Ratio</h3>
                <div class="stat-value" style="color: #b45309;">{{ $remandPercentage }}%</div>
                <div class="stat-desc">
                    <strong>{{ $remandCount }}</strong> pre-trial detainees (Nat'l avg: 44.9%)
                </div>
            </div>
            <div class="stat-icon amber">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>

        <!-- Constitutional Remand Overdue Alerts -->
        <div class="stat-card">
            <div class="stat-info">
                <h3>Constitutional Alerts</h3>
                <div class="stat-value" style="color: #dc2626;">{{ $overdueRemands->count() }}</div>
                <div class="stat-desc">
                    <span style="color: #dc2626; font-weight: 700;">Art. 23(6) Threshold Exceeded</span>
                </div>
            </div>
            <div class="stat-icon red">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- Court Appearances This Week -->
        <div class="stat-card">
            <div class="stat-info">
                <h3>Hearings (Next 7 Days)</h3>
                <div class="stat-value" style="color: #4a0e4e;">{{ $upcomingAppearances->count() }}</div>
                <div class="stat-desc">
                    Scheduled court productions
                </div>
            </div>
            <div class="stat-icon purple">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Stations Muster Roll & Occupancy Overview -->
    <div class="card">
        <div class="card-header">
            <h3>Luzira Prison Complex Muster Roll & Station Occupancy</h3>
            <span class="badge badge-neutral">3 Piloted Stations (PMIS Pilot Site)</span>
        </div>
        <div class="card-body">
            <div class="stations-grid">
                @foreach($stations as $st)
                    @php
                        $rate = $st->capacity > 0 ? round(($st->active_inmates / $st->capacity) * 100, 1) : 0;
                        $barClass = $rate > 100 ? '#dc2626' : ($rate > 80 ? '#d97706' : '#059669');
                    @endphp
                    <div class="station-card">
                        <div class="station-card-top">
                            <div>
                                <h4>{{ $st->name }}</h4>
                                <div class="code-line">{{ $st->code }} &bull; {{ $st->security_level }} Security</div>
                            </div>
                            <span class="badge badge-info">{{ $st->active_inmates }} Inmates</span>
                        </div>

                        <div class="station-meter-block">
                            <div class="station-meter-header">
                                <span style="color: var(--slate-500);">Capacity: {{ $st->active_inmates }} / {{ $st->capacity }}</span>
                                <strong style="color: {{ $barClass }};">{{ $rate }}% Occupancy</strong>
                            </div>
                            <div class="station-meter-track">
                                <div class="station-meter-fill" style="width: {{ min($rate, 100) }}%; background: {{ $barClass }};"></div>
                            </div>
                        </div>

                        <div class="station-stats-grid">
                            <div class="mini-stat">
                                <span>Remandees</span>
                                <strong>{{ $st->remand_inmates }}</strong>
                            </div>
                            <div class="mini-stat">
                                <span>Convicted</span>
                                <strong>{{ $st->active_inmates - $st->remand_inmates }}</strong>
                            </div>
                        </div>

                        <div class="station-officer-line">
                            <span>Officer in Charge:</span>
                            <strong>{{ $st->officer_in_charge }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Two-Column Layout: Constitutional Remand Watch vs Upcoming Court Hearings -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(440px, 1fr)); gap: 16px;">
        
        <!-- Overdue Constitutional Remand Watch -->
        <div class="card">
            <div class="card-header" style="background: #fff8f8;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-block; width: 9px; height: 9px; background: #dc2626; border-radius: 50%;"></span>
                    <h3 style="color: #991b1b;">Urgent Remand Watch (Art. 23(6))</h3>
                </div>
                <a href="{{ route('remand-watch.index') }}" class="btn btn-secondary btn-sm">Full Registry &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 32%;">Detainee</th>
                            <th style="width: 28%;">Remand Tracker</th>
                            <th style="width: 26%;">Charge & Court</th>
                            <th style="width: 14%; text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($overdueRemands as $remandee)
                            @php
                                $alert = $remandee->remand_alert_level;
                                $firstCase = $remandee->courtCases->first();
                            @endphp
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #0f172a; line-height: 1.2;">{{ $remandee->full_name }}</div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                        <span style="font-family: monospace; font-weight: 600; color: #4a0e4e;">{{ $remandee->prison_number }}</span>
                                        • <span class="badge badge-neutral" style="padding: 1px 5px; font-size: 10px;">{{ $remandee->station->code }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $alert['class'] }}">
                                        {{ $remandee->days_on_remand }}d (Limit: {{ $alert['limit'] }}d)
                                    </span>
                                    <div class="remand-meter" style="width: 100%; max-width: 130px; margin-top: 4px;">
                                        @php
                                            $pct = min(100, round(($remandee->days_on_remand / $alert['limit']) * 100));
                                        @endphp
                                        <div class="remand-fill {{ $alert['level'] }}" style="width: {{ $pct }}%;"></div>
                                    </div>
                                </td>
                                <td>
                                    @if($firstCase)
                                        <div style="font-size: 12px; font-weight: 600; color: #1e293b; line-height: 1.2;">{{ $firstCase->charge_title }}</div>
                                        <div style="font-size: 11px; color: #64748b; margin-top: 2px;">{{ $firstCase->court_name }}</div>
                                    @else
                                        <span style="color: #94a3b8; font-size: 11.5px;">No case attached</span>
                                    @endif
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <a href="{{ route('detainees.show', $remandee) }}" class="btn btn-secondary btn-sm" title="View Inmate Docket">
                                        Docket
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: #64748b; padding: 24px;">
                                    No detainees currently exceeding constitutional remand thresholds.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Upcoming Court Appearances & Production List -->
        <div class="card">
            <div class="card-header">
                <h3>Upcoming Court Escort Productions</h3>
                <a href="{{ route('appearances.index') }}" class="btn btn-secondary btn-sm">Court Calendar &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 32%;">Hearing & Court</th>
                            <th style="width: 28%;">Inmate Particulars</th>
                            <th style="width: 24%;">Type & Escort</th>
                            <th style="width: 16%; text-align: right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($upcomingAppearances as $app)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #4a0e4e; line-height: 1.2;">
                                        {{ $app->appearance_date->format('D, d M') }}
                                        <span style="font-size: 11px; color: #64748b; font-weight: normal;">• {{ $app->appearance_time ? date('h:i A', strtotime($app->appearance_time)) : '09:00 AM' }}</span>
                                    </div>
                                    <div style="font-size: 11px; color: #475569; margin-top: 2px;">{{ $app->courtCase->court_name }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #0f172a; line-height: 1.2;">{{ $app->detainee->full_name }}</div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                        <span style="font-family: monospace;">{{ $app->detainee->prison_number }}</span>
                                        ({{ $app->detainee->station->code }})
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 12px; font-weight: 600; color: #1e293b;">{{ $app->hearing_type }}</div>
                                    <div style="font-size: 10.5px; color: #64748b; margin-top: 2px;">Escort: {{ $app->escort_officer_name ?? 'Assigned Guard' }}</div>
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <span class="badge badge-info">{{ $app->appearance_status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: #64748b; padding: 24px;">
                                    No court appearances scheduled in the next 7 days.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent System Audit Trail & Compliance Log -->
    <div class="card">
        <div class="card-header">
            <h3>Recent System Audit Trail (Data Protection & Accountability)</h3>
            <a href="{{ route('audit-logs.index') }}" class="btn btn-secondary btn-sm">Full Audit Trail &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 18%;">Timestamp & IP</th>
                        <th style="width: 22%;">Actor & Role</th>
                        <th style="width: 18%;">Action & Module</th>
                        <th style="width: 42%;">Audit Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAuditLogs as $log)
                        <tr>
                            <td>
                                <div style="font-size: 12px; font-weight: 600; color: #334155;">{{ $log->created_at->format('d M Y, H:i') }}</div>
                                <div style="font-size: 10.5px; color: #94a3b8; font-family: monospace;">{{ $log->ip_address }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #0f172a; line-height: 1.2;">{{ $log->user_name }}</div>
                                <span class="badge badge-neutral" style="font-size: 10px; margin-top: 2px;">{{ $log->user_role }}</span>
                            </td>
                            <td>
                                <span class="badge badge-neutral" style="font-family: monospace; font-size: 11px;">{{ $log->action }}</span>
                                <div style="font-size: 11px; color: #4a0e4e; margin-top: 2px; font-weight: 600;">{{ $log->module }}</div>
                            </td>
                            <td style="font-size: 12.5px; color: #334155; line-height: 1.35;">
                                {{ $log->description }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
