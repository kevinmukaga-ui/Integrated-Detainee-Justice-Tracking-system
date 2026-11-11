@extends('layouts.app')

@section('title', 'Justice Docket: ' . $detainee->prison_number)
@section('header_title', 'Detainee Justice Docket')
@section('header_subtitle', 'Integrated custodial tracking profile: ' . $detainee->full_name . ' (' . $detainee->prison_number . ')')

@section('content')

    <!-- Top Action Toolbar -->
    <div class="docket-toolbar">
        <a href="{{ route('detainees.index') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Registry
        </a>

        <div class="docket-toolbar-actions">
            <button onclick="openModal('modalScheduleAppearance')" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                + Schedule Court Hearing
            </button>
            <button onclick="openModal('modalLinkCase')" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                </svg>
                + Link Court Case
            </button>
            <button onclick="openModal('modalTransfer')" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
                Initiate Transfer
            </button>
            @if($detainee->custody_status !== 'Discharged')
                <button onclick="openModal('modalRelease')" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px; border-color: #cbd5e1; color: #991b1b;">
                    <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Execute Discharge
                </button>
            @endif
            <a href="{{ route('detainees.edit', $detainee) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                </svg>
                Edit Bio
            </a>
        </div>
    </div>

    <!-- Constitutional Remand Watch Banner (Article 23(6) Uganda Constitution) -->
    @php
        $alert = $detainee->remand_alert_level;
    @endphp
    @if($detainee->custody_status === 'Remand')
        <div class="remand-compliance-card {{ $alert['level'] }}">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px;">
                <div style="flex: 1 1 500px; min-width: 0;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px; flex-wrap: wrap;">
                        <span class="badge {{ $alert['class'] }}" style="font-size: 11.5px; padding: 4px 10px; font-weight: 700; letter-spacing: 0.3px;">
                            {{ $alert['status'] }}
                        </span>
                        <span style="color: #0f172a; font-size: 14.5px; font-weight: 800;">
                            Uganda Constitution &bull; Article 23(6) Remand Status
                        </span>
                    </div>
                    <p style="color: #475569; font-size: 13px; line-height: 1.5; margin: 0;">
                        {{ $alert['message'] }} 
                        @if($detainee->isCapitalOffense())
                            (Capital offense statutory pre-trial remand limit is <strong>180 days</strong> before mandatory constitutional entitlement to apply for bail).
                        @else
                            (Non-capital offense statutory pre-trial remand limit is <strong>60 days</strong> before mandatory constitutional entitlement to apply for bail).
                        @endif
                    </p>
                </div>

                <div style="text-align: right; flex-shrink: 0;">
                    <div style="font-size: 26px; font-weight: 800; line-height: 1; color: {{ $alert['level'] === 'overdue' ? '#dc2626' : ($alert['level'] === 'critical' ? '#d97706' : '#4a0e4e') }};">
                        {{ $detainee->days_on_remand }} <span style="font-size: 13px; color: #64748b; font-weight: 600;">/ {{ $alert['limit'] }} days</span>
                    </div>
                    <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;">
                        Remanded since: <strong style="color: #1e293b;">{{ $detainee->remand_start_date ? $detainee->remand_start_date->format('d M Y') : 'N/A' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Sleek Progress Meter with Milestones -->
            @php
                $pct = $alert['limit'] > 0 ? min(100, round(($detainee->days_on_remand / $alert['limit']) * 100)) : 0;
            @endphp
            <div style="margin-top: 14px;">
                <div style="display: flex; justify-content: space-between; font-size: 11px; color: #64748b; margin-bottom: 2px;">
                    <span>Remand Inception (0 days)</span>
                    <span>Statutory Limit ({{ $alert['limit'] }} days)</span>
                </div>
                <div class="remand-meter">
                    <div class="remand-fill {{ $alert['level'] }}" style="width: {{ $pct }}%;"></div>
                </div>
            </div>
        </div>
    @endif

    <!-- Profile Grid Layout -->
    <div class="profile-grid">
        
        <!-- Left Column: Bio Details Card -->
        <div class="bio-card">
            <div class="detainee-avatar-placeholder">
                {{ strtoupper(substr($detainee->first_name, 0, 1) . substr($detainee->last_name, 0, 1)) }}
            </div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin-bottom: 2px;">{{ $detainee->full_name }}</h3>
            <div style="font-size: 13px; color: #4a0e4e; font-weight: 700; font-family: monospace; margin: 4px 0 10px;">
                {{ $detainee->prison_number }}
            </div>

            <span class="badge {{ $detainee->custody_status === 'Remand' ? 'badge-warning' : ($detainee->custody_status === 'Discharged' ? 'badge-success' : 'badge-neutral') }}" style="font-size: 11px; padding: 4px 10px;">
                {{ $detainee->custody_status }}
            </span>

            <div class="bio-details-list">
                <div class="bio-group-title">Custodial Placement</div>
                <div class="bio-item">
                    <span>Facility Station:</span>
                    <span>{{ $detainee->station->name }}</span>
                </div>
                <div class="bio-item">
                    <span>Cell / Ward:</span>
                    <span>{{ $detainee->cell_block ?? 'Unassigned' }}</span>
                </div>
                <div class="bio-item">
                    <span>Admission Date:</span>
                    <span>{{ $detainee->admission_date->format('d M Y') }}</span>
                </div>

                <div class="bio-group-title">Civil & Biometric Identity</div>
                <div class="bio-item">
                    <span>National ID / NIN:</span>
                    <span style="font-family: monospace;">{{ $detainee->national_id_nin ?? 'Not Provided' }}</span>
                </div>
                <div class="bio-item">
                    <span>Gender / Age:</span>
                    <span>{{ $detainee->gender }}, {{ $detainee->date_of_birth ? $detainee->date_of_birth->age . ' yrs' : 'N/A' }}</span>
                </div>
                <div class="bio-item">
                    <span>District of Origin:</span>
                    <span>{{ $detainee->district_of_origin ?? 'Uganda' }}</span>
                </div>
                <div class="bio-item">
                    <span>PMIS Biometric Ref:</span>
                    <span style="font-size: 11px; font-family: monospace; color: #4a0e4e;">{{ $detainee->biometric_reference }}</span>
                </div>

                <div class="bio-group-title">Next of Kin & Contact</div>
                <div class="bio-item">
                    <span>Next of Kin:</span>
                    <span>{{ $detainee->next_of_kin_name ?? 'None' }}</span>
                </div>
                <div class="bio-item">
                    <span>Contact Phone:</span>
                    <span>{{ $detainee->next_of_kin_phone ?? 'None' }}</span>
                </div>
            </div>

            @if($detainee->health_notes)
                <div style="margin-top: 18px; text-align: left; background: #fff8f8; border: 1px solid #fee2e2; border-radius: 8px; padding: 12px; font-size: 12px;">
                    <strong style="color: #991b1b;">Medical Assessment Notes:</strong>
                    <p style="color: #475569; margin-top: 4px;">{{ $detainee->health_notes }}</p>
                </div>
            @endif
        </div>

        <!-- Right Column: Cases, Appearances, Transfers, Releases -->
        <div>
            
            <!-- Court Cases Section -->
            <div class="card">
                <div class="card-header">
                    <h3>Attached Court Cases & Charges ({{ $detainee->courtCases->count() }})</h3>
                    <button onclick="openModal('modalLinkCase')" class="btn btn-secondary btn-sm">+ Link Case</button>
                </div>
                <div class="card-body">
                    @forelse($detainee->courtCases as $case)
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                                <div>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <a href="{{ route('cases.show', $case) }}" style="font-size: 15px; font-weight: 700; color: #4a0e4e; text-decoration: none;">
                                            {{ $case->case_number }}
                                        </a>
                                        <span class="badge {{ $case->offense_category === 'Capital' ? 'badge-danger' : 'badge-neutral' }}">
                                            {{ $case->offense_category }} Offense
                                        </span>
                                    </div>
                                    <div style="font-size: 13px; font-weight: 600; color: #1e293b; margin-top: 4px;">
                                        {{ $case->charge_title }}
                                    </div>
                                </div>
                                <span class="badge badge-info">{{ $case->case_status }}</span>
                            </div>

                            <p style="font-size: 12.5px; color: #475569; margin-bottom: 10px;">
                                {{ $case->charge_particulars }}
                            </p>

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 8px; font-size: 12px; border-top: 1px solid #e2e8f0; padding-top: 10px; color: #64748b;">
                                <div>Court: <strong style="color: #0f172a;">{{ $case->court_name }}</strong></div>
                                <div>Presiding: <strong style="color: #0f172a;">{{ $case->presiding_officer ?? 'Registrar' }}</strong></div>
                                <div>Prosecutor: <strong style="color: #0f172a;">{{ $case->prosecutor_name ?? 'ODPP' }}</strong></div>
                                <div>Defense: <strong style="color: #0f172a;">{{ $case->defense_counsel ?? 'Self / Legal Aid' }}</strong></div>
                                <div>Plea: <strong style="color: #0f172a;">{{ $case->pivot->plea }}</strong></div>
                                <div>Warrant No: <strong style="color: #0f172a;">{{ $case->pivot->remand_warrant_number ?? 'N/A' }}</strong></div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; color: #64748b; padding: 20px;">
                            No court cases currently linked to this detainee.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Court Appearance History -->
            <div class="card">
                <div class="card-header">
                    <h3>Court Appearance History & Production Schedule</h3>
                    <button onclick="openModal('modalScheduleAppearance')" class="btn btn-primary btn-sm">+ Schedule Production</button>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Court & Room</th>
                                <th>Hearing Type</th>
                                <th>Production Status</th>
                                <th>Escort Officer</th>
                                <th>Outcome / Adjournment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($detainee->courtAppearances as $app)
                                <tr>
                                    <td>
                                        <div style="font-weight: 700; color: #0f172a;">{{ $app->appearance_date->format('d M Y') }}</div>
                                        <div style="font-size: 11px; color: #64748b;">{{ $app->appearance_time ? date('h:i A', strtotime($app->appearance_time)) : '09:00 AM' }}</div>
                                    </td>
                                    <td>
                                        <div style="font-size: 12.5px;">{{ $app->courtCase->court_name }}</div>
                                        <div style="font-size: 11px; color: #64748b;">{{ $app->courtroom ?? 'Main Chamber' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-neutral">{{ $app->hearing_type }}</span>
                                    </td>
                                    <td>
                                        @if($app->appearance_status === 'Produced in Court')
                                            <span class="badge badge-success">Produced</span>
                                        @elseif($app->appearance_status === 'Scheduled')
                                            <span class="badge badge-info">Scheduled</span>
                                        @elseif($app->appearance_status === 'Adjourned')
                                            <span class="badge badge-warning">Adjourned</span>
                                        @else
                                            <span class="badge badge-danger">{{ $app->appearance_status }}</span>
                                        @endif
                                    </td>
                                    <td style="font-size: 12px;">{{ $app->escort_officer_name ?? 'Pending' }}</td>
                                    <td style="font-size: 12px; max-width: 200px;">
                                        @if($app->adjournment_reason)
                                            <div style="color: #b45309; font-weight: 600;">Adjourned:</div>
                                            <div>{{ $app->adjournment_reason }}</div>
                                            @if($app->next_appearance_date)
                                                <div style="font-size: 11px; color: #4a0e4e; font-weight: 600; margin-top: 2px;">
                                                    Next: {{ $app->next_appearance_date->format('d M Y') }}
                                                </div>
                                            @endif
                                        @else
                                            {{ $app->outcome_notes ?? $app->production_notes ?? 'No remarks' }}
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #64748b; padding: 20px;">
                                        No court appearances recorded for this detainee yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Inter-Station Transfers Log -->
            @if($detainee->transfers->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h3>Inter-Station Transfer Records</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>From Station</th>
                                    <th>To Station</th>
                                    <th>Reason</th>
                                    <th>Authorized By</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($detainee->transfers as $tr)
                                    <tr>
                                        <td>{{ $tr->transfer_date->format('d M Y') }}</td>
                                        <td><strong>{{ $tr->fromStation->code }}</strong></td>
                                        <td><strong style="color: #4a0e4e;">{{ $tr->toStation->code }}</strong></td>
                                        <td style="font-size: 12.5px;">{{ $tr->transfer_reason }}</td>
                                        <td style="font-size: 12px;">{{ $tr->authorized_by }}</td>
                                        <td>
                                            <span class="badge {{ $tr->status === 'Completed' ? 'badge-success' : 'badge-warning' }}">
                                                {{ $tr->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Release / Discharge Record (If Applicable) -->
            @if($detainee->releaseRecord)
                <div class="card" style="border: 2px solid #bbf7d0; background: #f0fdf4;">
                    <div class="card-header" style="background: transparent;">
                        <h3 style="color: #166534;">Discharge & Release Warrant Verification</h3>
                        <span class="badge badge-success">Discharged</span>
                    </div>
                    <div class="card-body" style="font-size: 13.5px; color: #1e293b;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
                            <div>Release Date: <strong>{{ $detainee->releaseRecord->release_date->format('d M Y') }}</strong></div>
                            <div>Release Type: <strong>{{ $detainee->releaseRecord->release_type }}</strong></div>
                            <div>Warrant No: <strong style="font-family: monospace;">{{ $detainee->releaseRecord->release_warrant_number }}</strong></div>
                            <div>Issuing Court: <strong>{{ $detainee->releaseRecord->issuing_court }}</strong></div>
                            <div>Verified Officer: <strong>{{ $detainee->releaseRecord->verified_by_officer }}</strong></div>
                        </div>
                        @if($detainee->releaseRecord->discharge_notes)
                            <div style="margin-top: 10px; font-size: 12.5px; color: #475569;">
                                Notes: {{ $detainee->releaseRecord->discharge_notes }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>

    <!-- MODAL 1: Schedule Court Appearance -->
    <div class="modal-overlay" id="modalScheduleAppearance">
        <div class="modal-box modal-lg">
            <div class="modal-header">
                <h3>Schedule Court Appearance</h3>
                <button onclick="closeModal('modalScheduleAppearance')" class="modal-close">&times;</button>
            </div>
            <form action="{{ route('appearances.store') }}" method="POST">
                @csrf
                <input type="hidden" name="detainee_id" value="{{ $detainee->id }}">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="court_case_id">Select Court Case <span style="color: red;">*</span></label>
                        <select name="court_case_id" id="court_case_id" class="form-control" required>
                            @foreach($detainee->courtCases as $c)
                                <option value="{{ $c->id }}">{{ $c->case_number }} - {{ $c->charge_title }} ({{ $c->court_name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
                        <div class="form-group">
                            <label for="appearance_date">Appearance Date <span style="color: red;">*</span></label>
                            <input type="date" name="appearance_date" id="appearance_date" class="form-control" required value="{{ date('Y-m-d', strtotime('+3 days')) }}">
                        </div>
                        <div class="form-group">
                            <label for="appearance_time">Appearance Time</label>
                            <input type="time" name="appearance_time" id="appearance_time" class="form-control" value="09:00">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="hearing_type">Hearing Type <span style="color: red;">*</span></label>
                        <select name="hearing_type" id="hearing_type" class="form-control" required>
                            <option value="Mention / Remand Extension">Mention / Remand Extension</option>
                            <option value="Bail Application Hearing">Bail Application Hearing</option>
                            <option value="Plea Taking">Plea Taking</option>
                            <option value="Prosecution Hearing">Prosecution Hearing</option>
                            <option value="Defense Hearing">Defense Hearing</option>
                            <option value="Committal to High Court">Committal to High Court</option>
                            <option value="Judgment / Ruling">Judgment / Ruling</option>
                            <option value="Sentencing">Sentencing</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="courtroom">Courtroom / Chamber</label>
                        <input type="text" name="courtroom" id="courtroom" class="form-control" placeholder="e.g. Courtroom 2, Chief Magistrate">
                    </div>

                    <div class="form-group">
                        <label for="escort_officer_name">Assigned Escort Officer</label>
                        <input type="text" name="escort_officer_name" id="escort_officer_name" class="form-control" placeholder="e.g. Corporal John Odongo">
                    </div>

                    <div class="form-group">
                        <label for="production_notes">Production Notes / Security Instructions</label>
                        <textarea name="production_notes" id="production_notes" class="form-control" placeholder="Special escort orders, security category, medical escort required..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal('modalScheduleAppearance')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Schedule Hearing</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: Link Existing Court Case -->
    <div class="modal-overlay" id="modalLinkCase">
        <div class="modal-box modal-lg">
            <div class="modal-header">
                <h3>Link Court Case to Docket</h3>
                <button onclick="closeModal('modalLinkCase')" class="modal-close">&times;</button>
            </div>
            <form action="{{ route('detainees.attach-case', $detainee) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="link_court_case_id">Select Court Case <span style="color: red;">*</span></label>
                            <select name="court_case_id" id="link_court_case_id" class="form-control" required>
                                @forelse($availableCases as $ac)
                                    <option value="{{ $ac->id }}">{{ $ac->case_number }} - {{ $ac->charge_title }} ({{ $ac->court_name }})</option>
                                @empty
                                    <option value="" disabled>No unlinked court cases available. Create one first.</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="link_plea">Plea Entered <span style="color: red;">*</span></label>
                            <select name="plea" id="link_plea" class="form-control" required>
                                <option value="Not Taken">Not Taken</option>
                                <option value="Not Guilty">Not Guilty</option>
                                <option value="Guilty">Guilty</option>
                                <option value="Reserved">Reserved</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row-2" style="margin-top: 12px;">
                        <div class="form-group">
                            <label for="link_remand_date">Remand Date <span style="color: red;">*</span></label>
                            <input type="date" name="remand_date" id="link_remand_date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="form-group">
                            <label for="link_remand_warrant">Remand Warrant Number</label>
                            <input type="text" name="remand_warrant_number" id="link_remand_warrant" class="form-control" placeholder="e.g. WAR-BGR-2026-904">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal('modalLinkCase')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Link Case to Detainee</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: Inter-Station Transfer -->
    <div class="modal-overlay" id="modalTransfer">
        <div class="modal-box modal-lg">
            <div class="modal-header">
                <h3>Request Inter-Station Transfer</h3>
                <button onclick="closeModal('modalTransfer')" class="modal-close">&times;</button>
            </div>
            <form action="{{ route('transfers.store') }}" method="POST">
                @csrf
                <input type="hidden" name="detainee_id" value="{{ $detainee->id }}">
                <input type="hidden" name="from_station_id" value="{{ $detainee->station_id }}">
                <div class="modal-body">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Current Station</label>
                            <input type="text" class="form-control" value="{{ $detainee->station->name }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="to_station_id">Destination Facility Station <span style="color: red;">*</span></label>
                            <select name="to_station_id" id="to_station_id" class="form-control" required>
                                @foreach($stations as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->code }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-row-2" style="margin-top: 12px;">
                        <div class="form-group">
                            <label for="transfer_date">Transfer Date <span style="color: red;">*</span></label>
                            <input type="date" name="transfer_date" id="transfer_date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="form-group">
                            <label for="transfer_reason">Transfer Justification <span style="color: red;">*</span></label>
                            <select name="transfer_reason" id="transfer_reason" class="form-control" required>
                                <option value="Security Re-classification (Capital Committal)">Security Re-classification (Capital Committal)</option>
                                <option value="Medical Referral / Hospital Ward Placement">Medical Referral / Hospital Ward Placement</option>
                                <option value="Court Proximity & Escort Logistics">Court Proximity & Escort Logistics</option>
                                <option value="De-congestion of Cell Blocks">De-congestion of Cell Blocks</option>
                                <option value="Disciplinary Transfer">Disciplinary Transfer</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row-2" style="margin-top: 12px;">
                        <div class="form-group">
                            <label for="authorized_by">Authorizing Official <span style="color: red;">*</span></label>
                            <input type="text" name="authorized_by" id="authorized_by" class="form-control" required value="Commissioner of Prisons (Custodial)">
                        </div>

                        <div class="form-group">
                            <label for="escort_officer_name">Escort Officer Assigned</label>
                            <input type="text" name="escort_officer_name" id="escort_officer_name" class="form-control" placeholder="e.g. Principal Officer II James Mukasa">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal('modalTransfer')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Initiate Transfer Request</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4: Execute Release / Discharge -->
    <div class="modal-overlay" id="modalRelease">
        <div class="modal-box modal-lg">
            <div class="modal-header">
                <h3>Execute Discharge / Release Warrant</h3>
                <button onclick="closeModal('modalRelease')" class="modal-close">&times;</button>
            </div>
            <form action="{{ route('releases.store') }}" method="POST">
                @csrf
                <input type="hidden" name="detainee_id" value="{{ $detainee->id }}">
                <div class="modal-body">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="release_type">Discharge Order Type <span style="color: red;">*</span></label>
                            <select name="release_type" id="release_type" class="form-control" required>
                                <option value="Bail Granted (Article 23(6) Compliance)">Bail Granted (Article 23(6) Compliance)</option>
                                <option value="Acquitted by Court">Acquitted by Court</option>
                                <option value="Charges Dismissed / Nolle Prosequi">Charges Dismissed / Nolle Prosequi</option>
                                <option value="Sentence Served Fully">Sentence Served Fully</option>
                                <option value="Presidential Pardon / Prerogative of Mercy">Presidential Pardon / Prerogative of Mercy</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="release_warrant_number">Court Release Warrant Number <span style="color: red;">*</span></label>
                            <input type="text" name="release_warrant_number" id="release_warrant_number" class="form-control" required placeholder="e.g. REL-BGR-2026-881">
                        </div>
                    </div>

                    <div class="form-row-2" style="margin-top: 12px;">
                        <div class="form-group">
                            <label for="issuing_court">Issuing Court Authority <span style="color: red;">*</span></label>
                            <input type="text" name="issuing_court" id="issuing_court" class="form-control" required value="Buganda Road Chief Magistrate's Court">
                        </div>

                        <div class="form-group">
                            <label for="release_date">Discharge Date <span style="color: red;">*</span></label>
                            <input type="date" name="release_date" id="release_date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="form-row-1" style="margin-top: 12px;">
                        <div class="form-group">
                            <label for="verified_by_officer">Verifying Prison Superintendent <span style="color: red;">*</span></label>
                            <input type="text" name="verified_by_officer" id="verified_by_officer" class="form-control" required value="{{ auth()->user()->name }}">
                        </div>
                    </div>

                    <div class="form-row-1" style="margin-top: 12px;">
                        <div class="form-group">
                            <label for="discharge_notes">Discharge Remarks & Handover Notes</label>
                            <textarea name="discharge_notes" id="discharge_notes" class="form-control" placeholder="Property returned, bail conditions verified with court registry..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal('modalRelease')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-danger">Authorize Discharge</button>
                </div>
            </form>
        </div>
    </div>

@endsection
