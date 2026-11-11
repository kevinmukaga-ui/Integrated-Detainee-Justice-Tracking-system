@extends('layouts.app')

@section('title', 'Schedule Court Appearance')
@section('header_title', 'Schedule Court Hearing & Escort')
@section('header_subtitle', 'Calendar upcoming court sessions and assign escort officers for Luzira detainees')

@section('content')

    <div style="max-width: 800px; margin: 0 auto;">
        <div class="card">
            <div class="card-header">
                <h3>Court Hearing Scheduling Form</h3>
                <a href="{{ route('appearances.index') }}" class="btn btn-secondary btn-sm">&larr; Back to Calendar</a>
            </div>

            <div class="card-body">
                <form action="{{ route('appearances.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="detainee_id">Select Detainee <span style="color: red;">*</span></label>
                        <select name="detainee_id" id="detainee_id" class="form-control" required>
                            <option value="">-- Choose detainee in custody --</option>
                            @foreach($detainees as $d)
                                <option value="{{ $d->id }}" {{ (old('detainee_id', $selectedDetaineeId) == $d->id) ? 'selected' : '' }}>
                                    {{ $d->full_name }} ({{ $d->prison_number }}) - {{ $d->station->code }} [{{ $d->custody_status }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="court_case_id">Associated Court Case <span style="color: red;">*</span></label>
                        <select name="court_case_id" id="court_case_id" class="form-control" required>
                            <option value="">-- Choose active court case --</option>
                            @foreach($cases as $case)
                                <option value="{{ $case->id }}" {{ (old('court_case_id', $selectedCaseId) == $case->id) ? 'selected' : '' }}>
                                    {{ $case->case_number }} - {{ $case->charge_title }} ({{ $case->court_name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
                        <div class="form-group">
                            <label for="appearance_date">Scheduled Date <span style="color: red;">*</span></label>
                            <input type="date" name="appearance_date" id="appearance_date" class="form-control" required value="{{ old('appearance_date', date('Y-m-d', strtotime('+2 days'))) }}">
                        </div>

                        <div class="form-group">
                            <label for="appearance_time">Appearance Time</label>
                            <input type="time" name="appearance_time" id="appearance_time" class="form-control" value="{{ old('appearance_time', '09:00') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="hearing_type">Hearing Stage / Nature <span style="color: red;">*</span></label>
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
                        <label for="courtroom">Courtroom / Chamber Specifics</label>
                        <input type="text" name="courtroom" id="courtroom" class="form-control" value="{{ old('courtroom') }}" placeholder="e.g. Courtroom 2, Chief Magistrate">
                    </div>

                    <div class="form-group">
                        <label for="escort_officer_name">Assigned Escort Officer</label>
                        <input type="text" name="escort_officer_name" id="escort_officer_name" class="form-control" value="{{ old('escort_officer_name') }}" placeholder="e.g. Corporal John Odongo (Escort Unit)">
                    </div>

                    <div class="form-group">
                        <label for="production_notes">Production Instructions / Warrants</label>
                        <textarea name="production_notes" id="production_notes" class="form-control" placeholder="Production warrant number, security risk level, medical escort details...">{{ old('production_notes') }}</textarea>
                    </div>

                    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px;">
                        <a href="{{ route('appearances.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">
                            Save & Dispatch Hearing Notice
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
