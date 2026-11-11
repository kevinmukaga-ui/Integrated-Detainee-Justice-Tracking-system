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
                <div class="stat-value">{{ number_format($totalDetainees) }}</div>
                <div class="stat-desc">
                    <span style="color: #059669; font-weight: 600;">{{ $convictedCount }} Convicted</span> • {{ $dischargedCount }} Released
                </div>
            </div>
            <div class="stat-icon blue">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        <!-- Remand Ratio Card -->
        <div class="stat-card">
            <div class="stat-info">
                <h3>Pre-Trial Remand Ratio</h3>
                <div class="stat-value" style="color: #d97706;">{{ $remandPercentage }}%</div>
                <div class="stat-desc">
                    <strong>{{ $remandCount }}</strong> pre-trial detainees (Nat'l avg: 44.9%)
                </div>
            </div>
            <div class="stat-icon amber">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- Court Appearances This Week -->
        <div class="stat-card">
            <div class="stat-info">
                <h3>Hearings (Next 7 Days)</h3>
                <div class="stat-value" style="color: #0284c7;">{{ $upcomingAppearances->count() }}</div>
                <div class="stat-desc">
                    Scheduled court productions
                </div>
            </div>
            <div class="stat-icon blue">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                @foreach($stations as $st)
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                            <div>
                                <h4 style="font-size: 15px; font-weight: 700; color: #0f172a;">{{ $st->name }}</h4>
                                <span style="font-size: 12px; color: #64748b;">Code: <strong>{{ $st->code }}</strong> • {{ $st->security_level }} Security</span>
                            </div>
                            <span class="badge badge-info">{{ $st->active_inmates }} Detainees</span>
                        </div>

                        <!-- Occupancy Bar -->
                        @php
                            $rate = $st->capacity > 0 ? round(($st->active_inmates / $st->capacity) * 100, 1) : 0;
                            $barClass = $rate > 100 ? '#dc2626' : ($rate > 80 ? '#d97706' : '#059669');
                        @endphp
                        <div style="margin: 12px 0;">
                            <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 4px;">
                                <span style="color: #64748b;">Muster vs Capacity ({{ $st->capacity }} max)</span>
                                <strong style="color: {{ $barClass }};">{{ $rate }}% Occupancy</strong>
                            </div>
                            <div style="background: #e2e8f0; height: 8px; border-radius: 999px; overflow: hidden;">
                                <div style="background: {{ $barClass }}; width: {{ min($rate, 100) }}%; height: 100%; border-radius: 999px;"></div>
                            </div>
                        </div>

                        <div style="font-size: 11.5px; color: #64748b; display: flex; justify-content: space-between; border-top: 1px solid #e2e8f0; padding-top: 8px;">
                            <span>Remand: <strong>{{ $st->remand_inmates }}</strong></span>
                            <span>Officer in Charge: <strong>{{ $st->officer_in_charge }}</strong></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Two-Column Layout: Constitutional Remand Watch vs Upcoming Court Hearings -->
    <div style="display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 24px; margin-bottom: 28px;">
        
        <!-- Overdue Constitutional Remand Watch -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header" style="background: #fff8f8;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-block; width: 10px; height: 10px; background: #dc2626; border-radius: 50%;"></span>
                    <h3 style="color: #991b1b;">Urgent Remand Watch (Art. 23(6) Overstay)</h3>
                </div>
                <a href="{{ route('remand-watch.index') }}" class="btn btn-secondary btn-sm">Full Remand Registry &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Prisoner / NIN</th>
                            <th>Station</th>
                            <th>Days on Remand</th>
                            <th>Offense / Case</th>
                            <th>Action</th>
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
                                    <div style="font-weight: 700; color: #0f172a;">{{ $remandee->full_name }}</div>
                                    <div style="font-size: 11.5px; color: #64748b;">No: <strong>{{ $remandee->prison_number }}</strong></div>
                                </td>
                                <td>
                                    <span class="badge badge-neutral">{{ $remandee->station->code }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $alert['class'] }}">
                                        {{ $alert['status'] }}
                                    </span>
                                    <div class="remand-meter" style="width: 100px;">
                                        @php
                                            $pct = min(100, round(($remandee->days_on_remand / $alert['limit']) * 100));
                                        @endphp
                                        <div class="remand-fill {{ $alert['level'] }}" style="width: {{ $pct }}%;"></div>
                                    </div>
                                </td>
                                <td>
                                    @if($firstCase)
                                        <div style="font-size: 12px; font-weight: 600;">{{ $firstCase->charge_title }}</div>
                                        <div style="font-size: 11px; color: #64748b;">{{ $firstCase->court_name }}</div>
                                    @else
                                        <span style="color: #94a3b8; font-size: 12px;">No case attached</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('detainees.show', $remandee) }}" class="btn btn-secondary btn-sm">
                                        View Docket
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: #64748b; padding: 24px;">
                                    No detainees currently exceeding constitutional remand thresholds.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Upcoming Court Appearances & Production List -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <h3>Upcoming Court Escort Productions</h3>
                <a href="{{ route('appearances.index') }}" class="btn btn-secondary btn-sm">Court Calendar &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date / Court</th>
                            <th>Detainee</th>
                            <th>Hearing Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($upcomingAppearances as $app)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #0284c7;">
                                        {{ $app->appearance_date->format('D, d M') }}
                                        <span style="font-size: 11px; color: #64748b;">({{ $app->appearance_time ? date('h:i A', strtotime($app->appearance_time)) : '09:00 AM' }})</span>
                                    </div>
                                    <div style="font-size: 11.5px; color: #475569;">{{ $app->courtCase->court_name }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 600;">{{ $app->detainee->full_name }}</div>
                                    <div style="font-size: 11px; color: #64748b;">{{ $app->detainee->prison_number }} ({{ $app->detainee->station->code }})</div>
                                </td>
                                <td>
                                    <div style="font-size: 12px;">{{ $app->hearing_type }}</div>
                                    <div style="font-size: 10.5px; color: #94a3b8;">Escort: {{ $app->escort_officer_name ?? 'Pending' }}</div>
                                </td>
                                <td>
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
                        <th>Timestamp</th>
                        <th>User & Role</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Audit Description</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAuditLogs as $log)
                        <tr>
                            <td style="font-size: 12px; color: #64748b; white-space: nowrap;">
                                {{ $log->created_at->format('d M Y H:i:s') }}
                            </td>
                            <td>
                                <strong style="color: #0f172a;">{{ $log->user_name }}</strong>
                                <div style="font-size: 11px; color: #64748b;">{{ $log->user_role }}</div>
                            </td>
                            <td>
                                <span class="badge badge-neutral" style="font-family: monospace;">{{ $log->action }}</span>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $log->module }}</span>
                            </td>
                            <td style="font-size: 13px;">{{ $log->description }}</td>
                            <td style="font-size: 12px; color: #64748b; font-family: monospace;">{{ $log->ip_address }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
