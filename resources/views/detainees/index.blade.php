@extends('layouts.app')

@section('title', 'Detainee Register')
@section('header_title', 'Luzira Detainee Register')
@section('header_subtitle', 'Comprehensive custody registry across Luzira Upper, Murchison Bay, and Luzira Women\'s Prison')

@section('content')

    <!-- Search & Filter Bar -->
    <div class="filter-bar">
        <form action="{{ route('detainees.index') }}" method="GET" class="filter-inputs">
            <input type="text" name="search" class="form-control" style="width: 260px;" placeholder="Search name, prison no, NIN..." value="{{ request('search') }}">

            <select name="station_id" class="form-control" style="width: 200px;">
                <option value="">All Stations</option>
                @foreach($stations as $s)
                    <option value="{{ $s->id }}" {{ request('station_id') == $s->id ? 'selected' : '' }}>
                        {{ $s->code }} - {{ $s->name }}
                    </option>
                @endforeach
            </select>

            <select name="custody_status" class="form-control" style="width: 170px;">
                <option value="">All Custody Statuses</option>
                <option value="Remand" {{ request('custody_status') == 'Remand' ? 'selected' : '' }}>Remand (Pre-Trial)</option>
                <option value="Convicted" {{ request('custody_status') == 'Convicted' ? 'selected' : '' }}>Convicted</option>
                <option value="Transferred" {{ request('custody_status') == 'Transferred' ? 'selected' : '' }}>Transferred</option>
                <option value="Discharged" {{ request('custody_status') == 'Discharged' ? 'selected' : '' }}>Discharged / Released</option>
            </select>

            <select name="gender" class="form-control" style="width: 130px;">
                <option value="">Any Gender</option>
                <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
            </select>

            <button type="submit" class="btn btn-secondary">
                Filter
            </button>

            @if(request()->hasAny(['search', 'station_id', 'custody_status', 'gender']))
                <a href="{{ route('detainees.index') }}" class="btn btn-secondary" style="color: #64748b;">
                    Reset
                </a>
            @endif
        </form>

        <div>
            <a href="{{ route('detainees.create') }}" class="btn btn-primary">
                + New Detainee Admission
            </a>
        </div>
    </div>

    <!-- Detainees Table Card -->
    <div class="card">
        <div class="card-header">
            <h3>Registered Detainees ({{ $detainees->total() }} Records Found)</h3>
            <span class="badge badge-neutral">Showing Page {{ $detainees->currentPage() }} of {{ $detainees->lastPage() }}</span>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 28%;">Detainee Identity & NIN</th>
                        <th style="width: 20%;">Facility & Cell Location</th>
                        <th style="width: 24%;">Custody & Remand Clock</th>
                        <th style="width: 20%;">Linked Case & Charge</th>
                        <th style="width: 8%; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($detainees as $d)
                        @php
                            $alert = $d->remand_alert_level;
                            $firstCase = $d->courtCases->first();
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: #0f172a; font-size: 14px; line-height: 1.2;">
                                    {{ $d->full_name }}
                                </div>
                                <div style="font-size: 11.5px; color: #64748b; margin-top: 3px;">
                                    No: <strong style="font-family: monospace; color: #0284c7;">{{ $d->prison_number }}</strong>
                                    • NIN: {{ $d->national_id_nin ?? 'Not Recorded' }}
                                </div>
                                <div style="font-size: 11px; color: #94a3b8; margin-top: 1px;">
                                    {{ $d->gender }}, {{ $d->date_of_birth ? $d->date_of_birth->age . ' yrs' : 'Age N/A' }} • Origin: {{ $d->district_of_origin ?? 'Uganda' }}
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <span class="badge badge-neutral" style="font-weight: 700;">{{ $d->station->code }}</span>
                                    <span style="font-weight: 600; color: #1e293b; font-size: 12.5px;">{{ $d->station->name }}</span>
                                </div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 3px;">
                                    Cell: <strong>{{ $d->cell_block ?? 'Unassigned' }}</strong>
                                </div>
                                <div style="font-size: 10.5px; color: #94a3b8; margin-top: 1px;">
                                    Admitted: {{ $d->admission_date->format('d M Y') }}
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                    @if($d->custody_status === 'Remand')
                                        <span class="badge badge-warning">Remand</span>
                                        <span class="badge {{ $alert['class'] }}">{{ $alert['status'] }}</span>
                                    @elseif($d->custody_status === 'Convicted')
                                        <span class="badge badge-neutral">Convicted</span>
                                    @elseif($d->custody_status === 'Discharged')
                                        <span class="badge badge-success">Discharged</span>
                                    @else
                                        <span class="badge badge-info">{{ $d->custody_status }}</span>
                                    @endif
                                </div>
                                @if($d->custody_status === 'Remand')
                                    <div class="remand-meter" style="width: 100%; max-width: 140px; margin-top: 6px;">
                                        @php
                                            $pct = min(100, round(($d->days_on_remand / $alert['limit']) * 100));
                                        @endphp
                                        <div class="remand-fill {{ $alert['level'] }}" style="width: {{ $pct }}%;"></div>
                                    </div>
                                    <div style="font-size: 10.5px; color: #64748b; margin-top: 2px;">
                                        {{ $d->days_on_remand }} days elapsed of {{ $alert['limit'] }}d limit
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($firstCase)
                                    <div style="font-size: 12.5px; font-weight: 600; color: #0f172a; line-height: 1.2;">
                                        {{ $firstCase->charge_title }}
                                    </div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                        <span style="font-family: monospace; color: #0284c7; font-weight: 600;">{{ $firstCase->case_number }}</span>
                                        • <span class="badge badge-neutral" style="font-size: 9.5px; padding: 1px 4px;">{{ $firstCase->offense_category }}</span>
                                    </div>
                                    <div style="font-size: 10.5px; color: #94a3b8; margin-top: 1px;">
                                        {{ $firstCase->court_name }}
                                    </div>
                                @else
                                    <span style="color: #94a3b8; font-size: 12px;">No cases linked</span>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 4px;">
                                    <a href="{{ route('detainees.show', $d) }}" class="btn btn-secondary btn-sm" title="View Inmate Docket">
                                        Docket
                                    </a>
                                    <a href="{{ route('detainees.edit', $d) }}" class="btn btn-secondary btn-sm" style="color: #64748b;" title="Edit Inmate Record">
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b; padding: 32px;">
                                No detainee records found matching the specified search criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding: 16px 20px; border-top: 1px solid #e2e8f0;">
            {{ $detainees->links() }}
        </div>
    </div>

@endsection
