@extends('layouts.app')

@section('title', 'Edit Case: ' . $courtCase->case_number)
@section('header_title', 'Edit Court Case Particulars')
@section('header_subtitle', 'Updating case ' . $courtCase->case_number)

@section('content')

    <div style="max-width: 850px; margin: 0 auto;">
        <div class="card">
            <div class="card-header">
                <h3>Edit Case Details</h3>
                <a href="{{ route('cases.show', $courtCase) }}" class="btn btn-secondary btn-sm">&larr; Back to Case</a>
            </div>

            <div class="card-body">
                <form action="{{ route('cases.update', $courtCase) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Official Case Number</label>
                            <input type="text" class="form-control" value="{{ $courtCase->case_number }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="police_file_number">Police File Number (CRB)</label>
                            <input type="text" name="police_file_number" id="police_file_number" class="form-control" value="{{ old('police_file_number', $courtCase->police_file_number) }}">
                        </div>

                        <div class="form-group">
                            <label for="offense_category">Offense Classification <span style="color: red;">*</span></label>
                            <select name="offense_category" id="offense_category" class="form-control" required>
                                <option value="Capital" {{ old('offense_category', $courtCase->offense_category) === 'Capital' ? 'selected' : '' }}>Capital (180d Limit)</option>
                                <option value="Non-Capital" {{ old('offense_category', $courtCase->offense_category) === 'Non-Capital' ? 'selected' : '' }}>Non-Capital (60d Limit)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="court_name">Trial Court Station <span style="color: red;">*</span></label>
                            <input type="text" name="court_name" id="court_name" class="form-control" value="{{ old('court_name', $courtCase->court_name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="presiding_officer">Presiding Judge / Magistrate</label>
                            <input type="text" name="presiding_officer" id="presiding_officer" class="form-control" value="{{ old('presiding_officer', $courtCase->presiding_officer) }}">
                        </div>

                        <div class="form-group">
                            <label for="case_status">Case Status <span style="color: red;">*</span></label>
                            <select name="case_status" id="case_status" class="form-control" required>
                                <option value="Pre-Trial Remand" {{ old('case_status', $courtCase->case_status) === 'Pre-Trial Remand' ? 'selected' : '' }}>Pre-Trial Remand</option>
                                <option value="Hearing in Progress" {{ old('case_status', $courtCase->case_status) === 'Hearing in Progress' ? 'selected' : '' }}>Hearing in Progress</option>
                                <option value="Plea Taking & Mention" {{ old('case_status', $courtCase->case_status) === 'Plea Taking & Mention' ? 'selected' : '' }}>Plea Taking & Mention</option>
                                <option value="Bail Application Pending" {{ old('case_status', $courtCase->case_status) === 'Bail Application Pending' ? 'selected' : '' }}>Bail Application Pending</option>
                                <option value="Committed to High Court" {{ old('case_status', $courtCase->case_status) === 'Committed to High Court' ? 'selected' : '' }}>Committed to High Court</option>
                                <option value="Judgment Pending" {{ old('case_status', $courtCase->case_status) === 'Judgment Pending' ? 'selected' : '' }}>Judgment Pending</option>
                                <option value="Concluded" {{ old('case_status', $courtCase->case_status) === 'Concluded' ? 'selected' : '' }}>Concluded</option>
                                <option value="Dismissed" {{ old('case_status', $courtCase->case_status) === 'Dismissed' ? 'selected' : '' }}>Dismissed</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="charge_title">Primary Charge Title <span style="color: red;">*</span></label>
                        <input type="text" name="charge_title" id="charge_title" class="form-control" value="{{ old('charge_title', $courtCase->charge_title) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="charge_particulars">Charge Particulars</label>
                        <textarea name="charge_particulars" id="charge_particulars" class="form-control">{{ old('charge_particulars', $courtCase->charge_particulars) }}</textarea>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="prosecution_station">ODPP Prosecution Station</label>
                            <input type="text" name="prosecution_station" id="prosecution_station" class="form-control" value="{{ old('prosecution_station', $courtCase->prosecution_station) }}">
                        </div>

                        <div class="form-group">
                            <label for="prosecutor_name">Lead State Attorney</label>
                            <input type="text" name="prosecutor_name" id="prosecutor_name" class="form-control" value="{{ old('prosecutor_name', $courtCase->prosecutor_name) }}">
                        </div>

                        <div class="form-group">
                            <label for="defense_counsel">Defense Advocate</label>
                            <input type="text" name="defense_counsel" id="defense_counsel" class="form-control" value="{{ old('defense_counsel', $courtCase->defense_counsel) }}">
                        </div>

                        <div class="form-group" style="justify-content: center;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-top: 15px;">
                                <input type="checkbox" name="has_legal_aid" value="1" {{ old('has_legal_aid', $courtCase->has_legal_aid) ? 'checked' : '' }}>
                                <span style="font-weight: 600;">State-Funded / Pro Bono Legal Aid Assigned</span>
                            </label>
                        </div>
                    </div>

                    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px;">
                        <a href="{{ route('cases.show', $courtCase) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
