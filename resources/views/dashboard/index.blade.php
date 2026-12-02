@extends('layouts.app')

@section('title', 'Luzira Complex Dashboard')
@section('header_title', 'Luzira Complex Detainee Justice Dashboard')
@section('header_subtitle', 'Integrated Justice Chain Monitoring: Uganda Prisons • Judiciary (ECCMIS) • ODPP (PROCAMIS)')

@section('content')

    <!-- Executive Welcome & Jurisdiction Overview Banner -->
    <div class="dash-banner">
        <div class="dash-banner-left">
            <h2>Luzira Complex <span>Detainee Justice Dashboard</span></h2>
            <p>Integrated Justice Chain Monitoring: Uganda Prisons Service • The Judiciary (ECCMIS) • ODPP (PROCAMIS)</p>
        </div>
        <div class="dash-banner-badges">
            <span class="dash-badge-live">
                <span class="pulse-dot-green"></span>
                <span>Live Custodial Watch</span>
            </span>
            <span class="dash-badge-gold">
                <span>🇺🇬 Art. 23(6) Watchdog Active</span>
            </span>
        </div>
    </div>

    <!-- Top Statistical KPI Grid (Enlarged, Clear & Appealing) -->
    <div class="stat-grid">
        <!-- Total In Custody Card -->
        <div class="stat-card">
            <div class="stat-info">
                <h3>Total In Custody</h3>
                <div class="stat-value" style="color: #4a0e4e;">{{ number_format($totalDetainees) }}</div>
                <div class="stat-desc">
                    <strong style="color: #4a0e4e;">{{ $convictedCount }} Convicted</strong> • <strong style="color: #dc2626;">{{ $dischargedCount }} Discharged (-1 Inmate)</strong>
                </div>
            </div>
            <div class="stat-icon purple">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        <!-- Pre-Trial Remand Ratio Card -->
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
                    <strong style="color: #dc2626;">Art. 23(6) Threshold Exceeded</strong>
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

    <!-- =========================================================
         ANALYTICS & CUSTODIAL DYNAMICS GRAPHS SECTION
         Shows admissions increasing and discharges decreasing population
         ========================================================= -->
    <div class="analytics-grid">
        
        <!-- Left: Interactive Population & Discharge Trend Graph -->
        <div class="chart-card">
            <div class="chart-card-header">
                <div>
                    <h3>
                        <svg width="20" height="20" fill="none" stroke="#4a0e4e" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                        </svg>
                        Custodial Population Dynamics & Discharge Trend
                    </h3>
                    <p style="font-size: 13px; color: var(--slate-500); margin: 3px 0 0 0;">
                        Tracking admissions vs. court-ordered discharges over the last 6 months
                    </p>
                </div>
                
                @if($latestRelease)
                    <div class="chart-callout-pill" title="Discharge event directly reduced total detainees in custody">
                        <span>▼</span>
                        <span>Discharge Recorded: -1 Detainee</span>
                    </div>
                @endif
            </div>

            <div class="chart-body">
                @php
                    // Compute SVG Coordinates for 6 Months
                    $totalPoints = count($trendMonths);
                    $chartW = 620;
                    $chartH = 220;
                    $padL = 50;
                    $padR = 50;
                    $padT = 40;
                    $padB = 40;
                    $plotW = $chartW - $padL - $padR;
                    $plotH = $chartH - $padT - $padB;
                    $xStep = $totalPoints > 1 ? $plotW / ($totalPoints - 1) : $plotW;

                    $points = [];
                    $areaPoints = [];
                    foreach ($trendMonths as $idx => $m) {
                        $x = round($padL + ($idx * $xStep), 1);
                        $ratio = $trendMax > 0 ? ($m['in_custody'] / $trendMax) : 0;
                        $y = round(($chartH - $padB) - ($ratio * $plotH), 1);
                        $points[] = ['x' => $x, 'y' => $y, 'data' => $m];
                    }

                    // Build SVG Line Path & Area Path
                    $linePath = '';
                    $areaPath = '';
                    if (!empty($points)) {
                        $linePath = 'M ' . $points[0]['x'] . ',' . $points[0]['y'];
                        $areaPath = 'M ' . $points[0]['x'] . ',' . ($chartH - $padB) . ' L ' . $points[0]['x'] . ',' . $points[0]['y'];
                        for ($k = 1; $k < count($points); $k++) {
                            $linePath .= ' L ' . $points[$k]['x'] . ',' . $points[$k]['y'];
                            $areaPath .= ' L ' . $points[$k]['x'] . ',' . $points[$k]['y'];
                        }
                        $areaPath .= ' L ' . end($points)['x'] . ',' . ($chartH - $padB) . ' Z';
                    }
                @endphp

                <!-- Responsive SVG Chart -->
                <div class="svg-chart-wrap">
                    <svg viewBox="0 0 {{ $chartW }} {{ $chartH }}" preserveAspectRatio="xMidYMid meet">
                        <!-- Horizontal Grid Lines & Y-Axis Labels -->
                        @for($level = 0; $level <= 4; $level++)
                            @php
                                $val = round(($trendMax / 4) * $level);
                                $gridY = round(($chartH - $padB) - (($level / 4) * $plotH), 1);
                            @endphp
                            <line x1="{{ $padL - 10 }}" y1="{{ $gridY }}" x2="{{ $chartW - $padR + 10 }}" y2="{{ $gridY }}" stroke="#e2e8f0" stroke-width="1" stroke-dasharray="3,3" />
                            <text x="{{ $padL - 16 }}" y="{{ $gridY + 4 }}" fill="#94a3b8" font-size="11" font-weight="600" text-anchor="end">{{ $val }}</text>
                        @endfor

                        <!-- Solid Area Fill Under Curve (Zero Gradients) -->
                        <path d="{{ $areaPath }}" fill="rgba(74, 14, 78, 0.08)" />

                        <!-- Active Detainees Trend Line -->
                        <path d="{{ $linePath }}" fill="none" stroke="#4a0e4e" stroke-width="3.5" stroke-linejoin="round" stroke-linecap="round" />

                        <!-- Inflow/Outflow Bars at the base of each month -->
                        @foreach($points as $idx => $p)
                            @php
                                $admH = min(40, $p['data']['admissions'] * 12);
                                $disH = min(40, $p['data']['discharges'] * 16);
                                $barY_base = $chartH - $padB;
                            @endphp

                            <!-- Admissions Bar (Purple) -->
                            @if($p['data']['admissions'] > 0)
                                <rect x="{{ $p['x'] - 14 }}" y="{{ $barY_base - $admH }}" width="11" height="{{ $admH }}" rx="2" fill="#581c87" opacity="0.9" />
                                <text x="{{ $p['x'] - 8 }}" y="{{ $barY_base - $admH - 4 }}" font-size="10" font-weight="700" fill="#581c87" text-anchor="middle">+{{ $p['data']['admissions'] }}</text>
                            @endif

                            <!-- Outflow Bar (Red/Crimson) showing decrease -->
                            @if($p['data']['discharges'] > 0)
                                <rect x="{{ $p['x'] + 3 }}" y="{{ $barY_base - $disH }}" width="11" height="{{ $disH }}" rx="2" fill="#dc2626" opacity="0.95" />
                                <text x="{{ $p['x'] + 9 }}" y="{{ $barY_base - $disH - 4 }}" font-size="10" font-weight="700" fill="#dc2626" text-anchor="middle">-{{ $p['data']['discharges'] }}</text>
                            @endif

                            <!-- Month Label on X-Axis -->
                            <text x="{{ $p['x'] }}" y="{{ $chartH - 12 }}" fill="#475569" font-size="12" font-weight="700" text-anchor="middle">
                                {{ $p['data']['short_month'] }}
                            </text>

                            <!-- Data Point Node Circle -->
                            <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="5" fill="#ffffff" stroke="#4a0e4e" stroke-width="3" />

                            <!-- Active In Custody Number Badge -->
                            <rect x="{{ $p['x'] - 13 }}" y="{{ $p['y'] - 26 }}" width="26" height="18" rx="4" fill="#4a0e4e" />
                            <text x="{{ $p['x'] }}" y="{{ $p['y'] - 13 }}" fill="#ffffff" font-size="11" font-weight="800" text-anchor="middle">
                                {{ $p['data']['in_custody'] }}
                            </text>

                            <!-- Special Downward Callout Marker when Discharge Decreases Population -->
                            @if($p['data']['discharges'] > 0)
                                <g>
                                    <!-- Downward Red Triangle Pointer -->
                                    <polygon points="{{ $p['x'] }},{{ $p['y'] + 8 }} {{ $p['x'] - 5 }},{{ $p['y'] + 16 }} {{ $p['x'] + 5 }},{{ $p['y'] + 16 }}" fill="#dc2626" />
                                    <!-- Badge Box -->
                                    <rect x="{{ $p['x'] - 54 }}" y="{{ $p['y'] + 16 }}" width="108" height="22" rx="4" fill="#dc2626" />
                                    <text x="{{ $p['x'] }}" y="{{ $p['y'] + 31 }}" fill="#ffffff" font-size="10.5" font-weight="800" text-anchor="middle">
                                        ▼ -{{ $p['data']['discharges'] }} Discharged
                                    </text>
                                </g>
                            @endif
                        @endforeach
                    </svg>
                </div>

                <!-- Professional Chart Legend -->
                <div class="chart-legend-row">
                    <div class="legend-item">
                        <span class="legend-line-sample"></span>
                        <span>Net Inmates In Custody</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-bar-inflow"></span>
                        <span>New Admissions (+ Inflow)</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-bar-outflow"></span>
                        <span>Court Releases & Bail (- Outflow)</span>
                    </div>
                </div>

                <!-- Real-World Custodial Impact Note -->
                <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #334155; line-height: 1.45; display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 18px;">💡</span>
                    <div>
                        <strong>Discharge Dynamic:</strong> When a detainee is discharged (e.g. David Okot on bail warrant), active custodial headcount decreases in real time from <strong>6 down to 5</strong>, instantly updating the capacity meters and safeguarding constitutional detention timelines.
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Custody Classification & Station Capacity Meters -->
        <div class="custody-breakdown-card">
            <div>
                <h3>Luzira Station Occupancy</h3>
                <p style="font-size: 13px; color: var(--slate-500); margin: 3px 0 0 0;">
                    Real-time muster roll and capacity tracking across the 3 piloted stations
                </p>
            </div>

            <!-- Stations Muster Roll Progress Meters -->
            <div>
                @foreach($stations as $st)
                    @php
                        $rate = $st->capacity > 0 ? round(($st->active_inmates / $st->capacity) * 100, 1) : 0;
                        $barClass = $rate > 100 ? '#dc2626' : ($rate > 80 ? '#d97706' : '#059669');
                    @endphp
                    <div class="station-row-block">
                        <div class="station-row-header">
                            <div>
                                <span class="station-row-title">{{ $st->name }}</span>
                                <span style="font-size: 12px; color: var(--slate-500); margin-left: 6px;">({{ $st->code }})</span>
                            </div>
                            <div>
                                <strong style="color: {{ $barClass }}; font-size: 13px;">{{ $st->active_inmates }} / {{ $st->capacity }} ({{ $rate }}%)</strong>
                            </div>
                        </div>
                        <div class="station-row-meter">
                            <div class="station-row-meter-fill" style="width: {{ max(4, min($rate, 100)) }}%; background-color: {{ $barClass }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Custody Classification Breakdown -->
            <div style="border-top: 1px solid var(--slate-200); padding-top: 14px;">
                <h4 style="font-size: 14px; font-weight: 700; color: var(--slate-900); margin-bottom: 8px;">Custodial Status Breakdown</h4>
                
                <div class="custody-stat-row">
                    <div class="custody-stat-label">
                        <span style="width: 10px; height: 10px; border-radius: 50%; background-color: #b45309; display: inline-block;"></span>
                        <span>Pre-Trial Remandees</span>
                    </div>
                    <div class="custody-stat-val">{{ $remandCount }} <span style="font-size: 12px; color: var(--slate-500); font-weight: normal;">({{ $remandPercentage }}%)</span></div>
                </div>

                <div class="custody-stat-row">
                    <div class="custody-stat-label">
                        <span style="width: 10px; height: 10px; border-radius: 50%; background-color: #4a0e4e; display: inline-block;"></span>
                        <span>Convicted Inmates</span>
                    </div>
                    <div class="custody-stat-val">{{ $convictedCount }} <span style="font-size: 12px; color: var(--slate-500); font-weight: normal;">({{ $totalDetainees > 0 ? round(($convictedCount / $totalDetainees) * 100, 1) : 0 }}%)</span></div>
                </div>

                <div class="custody-stat-row">
                    <div class="custody-stat-label">
                        <span style="width: 10px; height: 10px; border-radius: 50%; background-color: #059669; display: inline-block;"></span>
                        <span>Discharged / Released</span>
                    </div>
                    <div class="custody-stat-val" style="color: #059669;">{{ $dischargedCount }} <span style="font-size: 12px; color: var(--slate-500); font-weight: normal;">(Bail/Order)</span></div>
                </div>
            </div>
        </div>

    </div>

    <!-- =========================================================
         OPERATIONAL PRIORITY: REMAND WATCH vs COURT APPEARANCES
         Clean, uncluttered, highly legible cards
         ========================================================= -->
    <div class="ops-grid">
        
        <!-- Left: Urgent Remand Watch (Art. 23(6)) -->
        <div class="ops-card">
            <div class="ops-card-header" style="background-color: #fff8f8;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-block; width: 9px; height: 9px; background-color: #dc2626; border-radius: 50%;"></span>
                    <h3 style="color: #991b1b;">Urgent Remand Watch (Art. 23(6))</h3>
                </div>
                <a href="{{ route('remand-watch.index') }}" class="btn btn-secondary btn-sm">Full Registry &rarr;</a>
            </div>

            <div>
                @forelse($overdueRemands as $remandee)
                    @php
                        $alert = $remandee->remand_alert_level;
                        $firstCase = $remandee->courtCases->first();
                        $pct = min(100, round(($remandee->days_on_remand / max(1, $alert['limit'])) * 100));
                    @endphp
                    <div class="ops-item-row">
                        <div class="ops-item-left">
                            <div class="ops-item-name">{{ $remandee->full_name }}</div>
                            <div class="ops-item-meta">
                                <span style="font-family: monospace; font-weight: 700; color: #4a0e4e;">{{ $remandee->prison_number }}</span>
                                <span>•</span>
                                <span>{{ $remandee->station->name }}</span>
                                <span>•</span>
                                <span style="color: #b91c1c; font-weight: 600;">{{ $firstCase?->charge_title ?? 'Offense Pending' }}</span>
                            </div>
                            <div style="margin-top: 4px; display: flex; align-items: center; gap: 8px;">
                                <div style="width: 140px; height: 6px; background-color: #fee2e2; border-radius: 9999px; overflow: hidden;">
                                    <div style="width: {{ $pct }}%; height: 100%; background-color: #dc2626;"></div>
                                </div>
                                <span style="font-size: 12px; font-weight: 700; color: #dc2626;">
                                    {{ $remandee->days_on_remand }} days on remand (Limit: {{ $alert['limit'] }}d)
                                </span>
                            </div>
                        </div>

                        <div class="ops-item-right">
                            <a href="{{ route('detainees.show', $remandee) }}" class="btn btn-secondary btn-sm" title="View Inmate Docket">
                                View Docket
                            </a>
                        </div>
                    </div>
                @empty
                    <div style="padding: 30px; text-align: center; color: var(--slate-500); font-size: 14px;">
                        No detainees currently exceeding constitutional remand thresholds.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right: Upcoming Court Escort Productions -->
        <div class="ops-card">
            <div class="ops-card-header">
                <h3>Upcoming Court Escort Productions</h3>
                <a href="{{ route('appearances.index') }}" class="btn btn-secondary btn-sm">Court Calendar &rarr;</a>
            </div>

            <div>
                @forelse($upcomingAppearances as $app)
                    <div class="ops-item-row">
                        <div class="ops-item-left">
                            <div class="ops-item-name" style="color: #4a0e4e;">
                                {{ $app->appearance_date->format('D, d M Y') }} • {{ $app->appearance_time ? date('h:i A', strtotime($app->appearance_time)) : '09:00 AM' }}
                            </div>
                            <div class="ops-item-meta">
                                <strong style="color: #0f172a;">{{ $app->detainee->full_name }}</strong>
                                <span style="font-family: monospace;">({{ $app->detainee->prison_number }})</span>
                                <span>•</span>
                                <span>{{ $app->courtCase->court_name }}</span>
                            </div>
                            <div style="font-size: 13px; color: var(--slate-700); margin-top: 2px;">
                                {{ $app->hearing_type }} &bull; <span style="color: var(--slate-500);">Escort: {{ $app->escort_officer_name ?? 'Assigned Guard' }}</span>
                            </div>
                        </div>

                        <div class="ops-item-right">
                            <span class="badge badge-info">{{ $app->appearance_status }}</span>
                        </div>
                    </div>
                @empty
                    <div style="padding: 30px; text-align: center; color: var(--slate-500); font-size: 14px;">
                        No court appearances scheduled in the next 7 days.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- =========================================================
         SYSTEM ACCOUNTABILITY & INTEGRITY AUDIT TRAIL
         Clean, readable feed format without raw IP clutter
         ========================================================= -->
    <div class="card">
        <div class="card-header">
            <h3>Recent System Audit Trail (Data Protection & Accountability)</h3>
            <a href="{{ route('audit-logs.index') }}" class="btn btn-secondary btn-sm">Full Audit Trail &rarr;</a>
        </div>
        <div class="audit-timeline">
            @foreach($recentAuditLogs as $log)
                <div class="audit-entry">
                    <div class="audit-avatar">
                        {{ strtoupper(substr($log->user_name, 0, 2)) }}
                    </div>
                    <div class="audit-content">
                        <div class="audit-header-line">
                            <span class="audit-user">{{ $log->user_name }} ({{ $log->user_role }})</span>
                            <span class="audit-time">{{ $log->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="audit-desc">
                            <span class="badge badge-neutral" style="font-family: monospace; font-size: 11.5px; margin-right: 6px;">{{ $log->action }}</span>
                            <span style="font-weight: 600; color: #4a0e4e; margin-right: 6px;">[{{ $log->module }}]</span>
                            {{ $log->description }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

@endsection
