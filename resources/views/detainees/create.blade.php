@extends('layouts.app')

@section('title', 'New Detainee Admission')
@section('header_title', 'Detainee Admission & Booking')
@section('header_subtitle', 'Enter custodial bio-data and register admission into Luzira Prison Complex')

@section('content')

    <div class="form-container">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Detainee Admission Form (Uganda Prisons Service Standard Form)</h3>
                    <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                        Enter custodial bio-data and register admission into Luzira Prison Complex
                    </div>
                </div>
                <a href="{{ route('detainees.index') }}" class="btn btn-secondary btn-sm">&larr; Back to Register</a>
            </div>

            <div class="card-body">
                <form action="{{ route('detainees.store') }}" method="POST">
                    @csrf

                    <!-- 1. Bio-Data -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <span>1. Personal Bio-Data & Identification</span>
                        </div>
                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="first_name">First Name <span style="color: red;">*</span></label>
                                <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}" required placeholder="e.g. Ronald">
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name (Surname) <span style="color: red;">*</span></label>
                                <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name') }}" required placeholder="e.g. Ssemwogerere">
                            </div>
                            <div class="form-group">
                                <label for="other_names">Other Names</label>
                                <input type="text" name="other_names" id="other_names" class="form-control" value="{{ old('other_names') }}" placeholder="e.g. Brian">
                            </div>
                        </div>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="gender">Gender <span style="color: red;">*</span></label>
                                <select name="gender" id="gender" class="form-control" required>
                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth</label>
                                <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                            </div>
                            <div class="form-group">
                                <label for="national_id_nin">National ID / NIN</label>
                                <input type="text" name="national_id_nin" id="national_id_nin" class="form-control" value="{{ old('national_id_nin') }}" placeholder="e.g. CM920191028KLM">
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label for="nationality">Nationality <span style="color: red;">*</span></label>
                                <input type="text" name="nationality" id="nationality" class="form-control" value="{{ old('nationality', 'Ugandan') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="district_of_origin">District of Origin</label>
                                <input type="text" name="district_of_origin" id="district_of_origin" class="form-control" value="{{ old('district_of_origin') }}" placeholder="e.g. Wakiso, Mbarara, Gulu">
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label for="next_of_kin_name">Next of Kin Full Name</label>
                                <input type="text" name="next_of_kin_name" id="next_of_kin_name" class="form-control" value="{{ old('next_of_kin_name') }}" placeholder="e.g. Annet Nanyanzi (Sister)">
                            </div>
                            <div class="form-group">
                                <label for="next_of_kin_phone">Next of Kin Phone Number</label>
                                <input type="text" name="next_of_kin_phone" id="next_of_kin_phone" class="form-control" value="{{ old('next_of_kin_phone') }}" placeholder="e.g. 0772983741">
                            </div>
                        </div>
                    </div>

                    <!-- 2. Prison Custody -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <span>2. Prison Custody & Station Placement</span>
                        </div>
                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="prison_number">Assigned Prison Number <span style="color: red;">*</span></label>
                                <input type="text" name="prison_number" id="prison_number" class="form-control" value="{{ old('prison_number', 'LUP/' . rand(1000, 9999) . '/' . date('y')) }}" required style="font-family: monospace; font-weight: 700; color: #4a0e4e;">
                            </div>
                            <div class="form-group">
                                <label for="station_id">Luzira Facility Station <span style="color: red;">*</span></label>
                                <select name="station_id" id="station_id" class="form-control" required>
                                    @foreach($stations as $st)
                                        <option value="{{ $st->id }}" {{ old('station_id') == $st->id ? 'selected' : '' }}>
                                            {{ $st->name }} ({{ $st->code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="admission_date">Admission Date <span style="color: red;">*</span></label>
                                <input type="date" name="admission_date" id="admission_date" class="form-control" value="{{ old('admission_date', date('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="custody_status">Custody Category <span style="color: red;">*</span></label>
                                <select name="custody_status" id="custody_status" class="form-control" required>
                                    <option value="Remand" {{ old('custody_status') == 'Remand' ? 'selected' : '' }}>Remand (Pre-Trial Detainee)</option>
                                    <option value="Convicted" {{ old('custody_status') == 'Convicted' ? 'selected' : '' }}>Convicted Prisoner</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="remand_start_date">Remand Start Date</label>
                                <input type="date" name="remand_start_date" id="remand_start_date" class="form-control" value="{{ old('remand_start_date', date('Y-m-d')) }}">
                            </div>
                            <div class="form-group">
                                <label for="cell_block">Cell Block / Ward</label>
                                <input type="text" name="cell_block" id="cell_block" class="form-control" value="{{ old('cell_block') }}" placeholder="e.g. Ward A-2">
                            </div>
                        </div>

                        <div class="form-row-1" style="margin-top: 10px;">
                            <div class="form-group">
                                <label for="health_notes">Health & Medical Assessment Notes</label>
                                <textarea name="health_notes" id="health_notes" class="form-control" placeholder="Note allergies, chronic conditions, or emergency medication needs...">{{ old('health_notes') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Initial Court Case Link (Optional) -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <span>3. Initial Court Case & Remand Warrant (Optional)</span>
                        </div>
                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="court_case_id">Attach Active Court Case</label>
                                <select name="court_case_id" id="court_case_id" class="form-control">
                                    <option value="">-- Link later or select now --</option>
                                    @foreach($cases as $case)
                                        <option value="{{ $case->id }}" {{ old('court_case_id') == $case->id ? 'selected' : '' }}>
                                            {{ $case->case_number }} - {{ $case->charge_title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="plea">Initial Plea</label>
                                <select name="plea" id="plea" class="form-control">
                                    <option value="Not Taken">Not Taken (Pending Plea)</option>
                                    <option value="Not Guilty">Not Guilty</option>
                                    <option value="Guilty">Guilty</option>
                                    <option value="Reserved">Reserved</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="remand_warrant_number">Court Remand Warrant Number</label>
                                <input type="text" name="remand_warrant_number" id="remand_warrant_number" class="form-control" value="{{ old('remand_warrant_number') }}" placeholder="e.g. WAR-BGR-2026-901">
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('detainees.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" style="padding: 9px 24px;">
                            Complete Detainee Admission & Open Docket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
