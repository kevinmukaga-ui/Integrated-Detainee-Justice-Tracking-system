@extends('layouts.app')

@section('title', 'Register Court Case')
@section('header_title', 'Register Court Case & Charges')
@section('header_subtitle', 'Record judicial indictment, court venue, and prosecution particulars')

@section('content')

    <div style="max-width: 850px; margin: 0 auto;">
        <div class="card">
            <div class="card-header">
                <h3>Court Case Registration Form</h3>
                <a href="{{ route('cases.index') }}" class="btn btn-secondary btn-sm">&larr; Back to Cases</a>
            </div>

            <div class="card-body">
                <form action="{{ route('cases.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="case_number">Official Case Number <span style="color: red;">*</span></label>
                            <input type="text" name="case_number" id="case_number" class="form-control" value="{{ old('case_number') }}" required placeholder="e.g. CR-CO-0992/2026 or HCT-00-CR-SC-0112/2026">
                        </div>

                        <div class="form-group">
                            <label for="police_file_number">Police File Number (CRB)</label>
                            <input type="text" name="police_file_number" id="police_file_number" class="form-control" value="{{ old('police_file_number') }}" placeholder="e.g. CRB 312/2026 Jinja Road Police">
                        </div>

                        <div class="form-group">
                            <label for="offense_category">Offense Classification <span style="color: red;">*</span></label>
                            <select name="offense_category" id="offense_category" class="form-control" required>
                                <option value="Capital" {{ old('offense_category') === 'Capital' ? 'selected' : '' }}>Capital (Murder, Robbery, Treason - 180d Limit)</option>
                                <option value="Non-Capital" {{ old('offense_category') === 'Non-Capital' ? 'selected' : '' }}>Non-Capital (Theft, Assault, Fraud - 60d Limit)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="court_name">Trial Court Station <span style="color: red;">*</span></label>
                            <input type="text" name="court_name" id="court_name" class="form-control" value="{{ old('court_name', 'Buganda Road Chief Magistrate\'s Court') }}" required placeholder="e.g. High Court Criminal Division Kampala">
                        </div>

                        <div class="form-group">
                            <label for="presiding_officer">Presiding Judge / Magistrate</label>
                            <input type="text" name="presiding_officer" id="presiding_officer" class="form-control" value="{{ old('presiding_officer') }}" placeholder="e.g. Her Worship Sarah Namusoke">
                        </div>

                        <div class="form-group">
                            <label for="case_status">Current Case Status <span style="color: red;">*</span></label>
                            <select name="case_status" id="case_status" class="form-control" required>
                                <option value="Pre-Trial Remand">Pre-Trial Remand</option>
                                <option value="Hearing in Progress">Hearing in Progress</option>
                                <option value="Plea Taking & Mention">Plea Taking & Mention</option>
                                <option value="Bail Application Pending">Bail Application Pending</option>
                                <option value="Committed to High Court">Committed to High Court</option>
                                <option value="Judgment Pending">Judgment Pending</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="charge_title">Primary Charge Title <span style="color: red;">*</span></label>
                        <input type="text" name="charge_title" id="charge_title" class="form-control" value="{{ old('charge_title') }}" required placeholder="e.g. Aggravated Robbery c/s 285 & 286(2) Penal Code Act">
                    </div>

                    <div class="form-group">
                        <label for="charge_particulars">Statement of Charge Particulars</label>
                        <textarea name="charge_particulars" id="charge_particulars" class="form-control" placeholder="Detailed specifics of the alleged offense, date, locus, and stolen items/acts...">{{ old('charge_particulars') }}</textarea>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="prosecution_station">ODPP Prosecution Station</label>
                            <input type="text" name="prosecution_station" id="prosecution_station" class="form-control" value="{{ old('prosecution_station', 'ODPP Buganda Road Station') }}">
                        </div>

                        <div class="form-group">
                            <label for="prosecutor_name">Lead State Attorney</label>
                            <input type="text" name="prosecutor_name" id="prosecutor_name" class="form-control" value="{{ old('prosecutor_name') }}" placeholder="e.g. Senior State Attorney Joseph Kigozi">
                        </div>

                        <div class="form-group">
                            <label for="defense_counsel">Defense Advocate / Firm</label>
                            <input type="text" name="defense_counsel" id="defense_counsel" class="form-control" value="{{ old('defense_counsel') }}" placeholder="e.g. Counsel Diana Namakula">
                        </div>

                        <div class="form-group" style="justify-content: center;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-top: 15px;">
                                <input type="checkbox" name="has_legal_aid" value="1" {{ old('has_legal_aid') ? 'checked' : '' }}>
                                <span style="font-weight: 600;">State-Funded / Pro Bono Legal Aid Assigned</span>
                            </label>
                        </div>
                    </div>

                    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px;">
                        <a href="{{ route('cases.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">
                            Register Case
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
