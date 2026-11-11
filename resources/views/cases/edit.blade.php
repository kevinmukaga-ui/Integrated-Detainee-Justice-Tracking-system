@extends('layouts.app')

@section('title', 'Edit Case: ' . $courtCase->case_number)
@section('header_title', 'Edit Court Case Particulars')
@section('header_subtitle', 'Updating case ' . $courtCase->case_number)

@section('content')

    <div class="form-container">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Edit Court Case Particulars</h3>
                    <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                        Case No: <strong style="font-family: monospace; color: #4a0e4e;">{{ $courtCase->case_number }}</strong>
                        • Offense: <strong>{{ $courtCase->charge_title }}</strong>
                    </div>
                </div>
                <a href="{{ route('cases.show', $courtCase) }}" class="btn btn-secondary btn-sm">&larr; Back to Case</a>
            </div>

            <div class="card-body">
                <form action="{{ route('cases.update', $courtCase) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- 1. Case & Police Reference -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <span>1. Official Identifiers</span>
                        </div>
                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Official Case Number</label>
                                <input type="text" class="form-control" value="{{ $courtCase->case_number }}" disabled style="background: #f8fafc; font-weight: 700; color: #4a0e4e; font-family: monospace;">
                            </div>
                            <div class="form-group">
                                <label for="police_file_number">Police File Number (CRB)</label>
                                <input type="text" name="police_file_number" id="police_file_number" class="form-control" value="{{ old('police_file_number', $courtCase->police_file_number) }}" placeholder="e.g. CRB 188/2026 Central Police Station">
                            </div>
                        </div>
                    </div>

                    <!-- 2. Jurisdiction & Status -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <span>2. Court Venue & Offense Category</span>
                        </div>
                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="offense_category">Classification (Art. 23) <span style="color: red;">*</span></label>
                                <select name="offense_category" id="offense_category" class="form-control" required>
                                    <option value="Capital" {{ old('offense_category', $courtCase->offense_category) === 'Capital' ? 'selected' : '' }}>Capital (180d Limit)</option>
                                    <option value="Non-Capital" {{ old('offense_category', $courtCase->offense_category) === 'Non-Capital' ? 'selected' : '' }}>Non-Capital (60d Limit)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="court_name">Trial Court Station <span style="color: red;">*</span></label>
                                <input type="text" name="court_name" id="court_name" class="form-control" value="{{ old('court_name', $courtCase->court_name) }}" required placeholder="e.g. Buganda Road Chief Magistrate's Court">
                            </div>
                            <div class="form-group">
                                <label for="presiding_officer">Presiding Judge / Magistrate</label>
                                <input type="text" name="presiding_officer" id="presiding_officer" class="form-control" value="{{ old('presiding_officer', $courtCase->presiding_officer) }}" placeholder="e.g. Her Worship Sarah Namusoke">
                            </div>
                        </div>
                    </div>

                    <!-- 3. Charge Particulars & Status -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <span>3. Charge Particulars & Procedural Status</span>
                        </div>
                        <div class="form-row-2">
                            <div class="form-group">
                                <label for="charge_title">Primary Charge Title <span style="color: red;">*</span></label>
                                <input type="text" name="charge_title" id="charge_title" class="form-control" value="{{ old('charge_title', $courtCase->charge_title) }}" required placeholder="e.g. Aggravated Robbery c/s 285 & 286(2)">
                            </div>
                            <div class="form-group">
                                <label for="case_status">Current Case Status <span style="color: red;">*</span></label>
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
                        <div class="form-row-1" style="margin-top: 10px;">
                            <div class="form-group">
                                <label for="charge_particulars">Charge Particulars / Statement of Offense</label>
                                <textarea name="charge_particulars" id="charge_particulars" class="form-control" placeholder="Detailed statement of offense particulars as per the formal indictment...">{{ old('charge_particulars', $courtCase->charge_particulars) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Legal Representation -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <span>4. Prosecution & Legal Representation</span>
                        </div>
                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="prosecution_station">ODPP Prosecution Station</label>
                                <input type="text" name="prosecution_station" id="prosecution_station" class="form-control" value="{{ old('prosecution_station', $courtCase->prosecution_station) }}" placeholder="e.g. ODPP Buganda Road Resident State Attorney">
                            </div>
                            <div class="form-group">
                                <label for="prosecutor_name">Lead State Attorney</label>
                                <input type="text" name="prosecutor_name" id="prosecutor_name" class="form-control" value="{{ old('prosecutor_name', $courtCase->prosecutor_name) }}" placeholder="e.g. Senior State Attorney Joseph Kigozi">
                            </div>
                            <div class="form-group">
                                <label for="defense_counsel">Defense Counsel / Advocate</label>
                                <input type="text" name="defense_counsel" id="defense_counsel" class="form-control" value="{{ old('defense_counsel', $courtCase->defense_counsel) }}" placeholder="e.g. Counsel Donald Namakula">
                            </div>
                        </div>
                        <div style="margin-top: 10px;">
                            <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="has_legal_aid" value="1" {{ old('has_legal_aid', $courtCase->has_legal_aid) ? 'checked' : '' }} style="width: 16px; height: 16px; accent-color: var(--primary);">
                                <span style="font-size: 13px; font-weight: 600; color: #1e293b;">State-Funded / Pro Bono Legal Aid Assigned (Article 28(3)(e))</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('cases.show', $courtCase) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" style="padding: 9px 22px;">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
