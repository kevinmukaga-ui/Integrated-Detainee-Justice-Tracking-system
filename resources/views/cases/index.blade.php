@extends('layouts.app')

@section('title', 'Court Cases Registry')
@section('header_title', 'Court Cases & Charges Registry')
@section('header_subtitle', 'Inter-agency case tracking across High Court, Chief Magistrate Courts, and ODPP')

@section('content')

    <!-- Search & Filter Bar -->
    <div class="filter-bar">
        <form action="{{ route('cases.index') }}" method="GET" class="filter-inputs">
            <input type="text" name="search" class="form-control" style="width: 260px;" placeholder="Search case no, police CRB, charge..." value="{{ request('search') }}">

            <select name="offense_category" class="form-control" style="width: 170px;">
                <option value="">All Categories</option>
                <option value="Capital" {{ request('offense_category') === 'Capital' ? 'selected' : '' }}>Capital (180d Limit)</option>
                <option value="Non-Capital" {{ request('offense_category') === 'Non-Capital' ? 'selected' : '' }}>Non-Capital (60d Limit)</option>
            </select>

            <select name="case_status" class="form-control" style="width: 180px;">
                <option value="">All Case Statuses</option>
                <option value="Pre-Trial Remand" {{ request('case_status') === 'Pre-Trial Remand' ? 'selected' : '' }}>Pre-Trial Remand</option>
                <option value="Hearing in Progress" {{ request('case_status') === 'Hearing in Progress' ? 'selected' : '' }}>Hearing in Progress</option>
                <option value="Plea Taking & Mention" {{ request('case_status') === 'Plea Taking & Mention' ? 'selected' : '' }}>Plea Taking & Mention</option>
                <option value="Bail Application Pending" {{ request('case_status') === 'Bail Application Pending' ? 'selected' : '' }}>Bail Application Pending</option>
                <option value="Concluded" {{ request('case_status') === 'Concluded' ? 'selected' : '' }}>Concluded</option>
            </select>

            <button type="submit" class="btn btn-secondary">Filter</button>

            @if(request()->hasAny(['search', 'offense_category', 'case_status']))
                <a href="{{ route('cases.index') }}" class="btn btn-secondary" style="color: #64748b;">Reset</a>
            @endif
        </form>

        <a href="{{ route('cases.create') }}" class="btn btn-primary">
            + Register Court Case
        </a>
    </div>

    <!-- Cases Table Card -->
    <div class="card">
        <div class="card-header">
            <h3>Registered Court Cases ({{ $cases->total() }} Records)</h3>
            <span class="badge badge-neutral">Showing Page {{ $cases->currentPage() }} of {{ $cases->lastPage() }}</span>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 30%;">Case Particulars & Charge</th>
                        <th style="width: 16%;">Category & Remand Limit</th>
                        <th style="width: 20%;">Court & Presiding Officer</th>
                        <th style="width: 24%;">Accused & Next Production</th>
                        <th style="width: 10%; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cases as $case)
                        @php
                            $nextApp = $case->nextScheduledAppearance();
                        @endphp
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <strong style="color: #0284c7; font-size: 13.5px; font-family: monospace;">{{ $case->case_number }}</strong>
                                    <span style="font-size: 11px; color: #64748b;">CRB: {{ $case->police_file_number ?? 'Pending' }}</span>
                                </div>
                                <div style="font-weight: 700; color: #0f172a; font-size: 13.5px; margin-top: 3px; line-height: 1.2;">
                                    {{ $case->charge_title }}
                                </div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px; line-height: 1.3;">
                                    {{ \Illuminate\Support\Str::limit($case->charge_particulars, 85) }}
                                </div>
                            </td>
                            <td>
                                <div>
                                    @if($case->offense_category === 'Capital')
                                        <span class="badge badge-danger">Capital Offense</span>
                                        <div style="font-size: 11px; color: #991b1b; margin-top: 3px; font-weight: 600;">Max 180 Days Remand</div>
                                    @else
                                        <span class="badge badge-neutral">Non-Capital Offense</span>
                                        <div style="font-size: 11px; color: #475569; margin-top: 3px; font-weight: 600;">Max 60 Days Remand</div>
                                    @endif
                                </div>
                                <div style="font-size: 10px; color: #94a3b8; margin-top: 2px;">Art. 23(6) Threshold</div>
                            </td>
                            <td>
                                <div style="font-size: 12.5px; font-weight: 600; color: #0f172a; line-height: 1.2;">{{ $case->court_name }}</div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">{{ $case->presiding_officer ?? 'Registrar' }}</div>
                                <div style="margin-top: 4px;">
                                    <span class="badge badge-info">{{ $case->case_status }}</span>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Inmates ({{ $case->detainees->count() }}):</div>
                                <div style="margin-top: 2px;">
                                    @foreach($case->detainees as $d)
                                        <div style="font-size: 12px;">
                                            <a href="{{ route('detainees.show', $d) }}" style="font-weight: 600; color: #0284c7; text-decoration: none;">
                                                {{ $d->full_name }}
                                            </a>
                                            <span style="font-size: 10px; color: #64748b;">({{ $d->station->code }})</span>
                                        </div>
                                    @endforeach
                                </div>
                                <div style="margin-top: 4px; padding-top: 4px; border-top: 1px dashed #e2e8f0; font-size: 11px;">
                                    @if($nextApp)
                                        <span style="color: #059669; font-weight: 600;">Hearing: {{ $nextApp->appearance_date->format('d M Y') }}</span>
                                        <span style="color: #64748b;">({{ $nextApp->hearing_type }})</span>
                                    @else
                                        <span style="color: #94a3b8;">No scheduled hearing</span>
                                    @endif
                                </div>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 4px;">
                                    <a href="{{ route('cases.show', $case) }}" class="btn btn-secondary btn-sm" title="View Case Record">
                                        Docket
                                    </a>
                                    <a href="{{ route('cases.edit', $case) }}" class="btn btn-secondary btn-sm" style="color: #64748b;" title="Edit Case Particulars">
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b; padding: 32px;">
                                No court cases found matching your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding: 16px 20px; border-top: 1px solid #e2e8f0;">
            {{ $cases->links() }}
        </div>
    </div>

@endsection
