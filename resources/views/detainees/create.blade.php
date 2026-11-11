@extends('layouts.app')

@section('title', 'New Detainee Admission')
@section('header_title', 'Detainee Admission & Booking')
@section('header_subtitle', 'Enter custodial bio-data and register admission into Luzira Prison Complex')

@section('content')

    <div style="max-width: 900px; margin: 0 auto;">
        <div class="card">
            <div class="card-header">
                <h3>Detainee Admission Form (Uganda Prisons Service Standard Form)</h3>
                <a href="{{ route('detainees.index') }}" class="btn btn-secondary btn-sm">&larr; Back to Register</a>
            </div>

            <div class="card-body">
                <form action="{{ route('detainees.store') }}" method="POST">
                    @csrf

                    <h4 style="font-size: 14px; font-weight: 700; color: #0284c7; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px; border-bottom: 2px solid #e0f2fe; padding-bottom: 6px;">
                        1. Personal Bio-Data & Identification
                    </h4>

                    <div class="form-grid">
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

                        <div class="form-group">
                            <label for="nationality">Nationality</label>
                            <input type="text" name="nationality" id="nationality" class="form-control" value="{{ old('nationality', 'Ugandan') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="district_of_origin">District of Origin</label>
                            <input type="text" name="district_of_origin" id="district_of_origin" class="form-control" value="{{ old('district_of_origin') }}" placeholder="e.g. Wakiso, Mbarara, Gulu">
                        </div>

                        <div class="form-group">
                            <label for="next_of_kin_name">Next of Kin Full Name</label>
                            <input type="text" name="next_of_kin_name" id="next_of_kin_name" class="form-control" value="{{ old('next_of_kin_name') }}" placeholder="e.g. Annet Nanyanzi (Sister)">
                        </div>

                        <div class="form-group">
                            <label for="next_of_kin_phone">Next of Kin Phone Number</label>
                            <input type="text" name="next_of_kin_phone" id="next_of_kin_phone" class="form-control" value="{{ old('next_of_kin_phone') }}" placeholder="e.g. 0772983741">
                        </div>
                    </div>

                    <h4 style="font-size: 14px; font-weight: 700; color: #0284c7; text-transform: uppercase; letter-spacing: 0.5px; margin: 24px 0 16px; border-bottom: 2px solid #e0f2fe; padding-bottom: 6px;">
                        2. Prison Custody & Station Placement
                    </h4>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="prison_number">Assigned Prison Number <span style="color: red;">*</span></label>
                            <input type="text" name="prison_number" id="prison_number" class="form-control" value="{{ old('prison_number', 'LUP/' . rand(1000, 9999) . '/' . date('y')) }}" required>
                            <small style="color: #64748b; font-size: 11.5px;">Auto-formatted or enter official paper register index.</small>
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

                        <div class="form-group">
                            <label for="custody_status">Custody Category <span style="color: red;">*</span></label>
                            <select name="custody_status" id="custody_status" class="form-control" required>
                                <option value="Remand" {{ old('custody_status') == 'Remand' ? 'selected' : '' }}>Remand (Pre-Trial Detainee)</option>
                                <option value="Convicted" {{ old('custody_status') == 'Convicted' ? 'selected' : '' }}>Convicted Prisoner</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="remand_start_date">Remand Start Date (If on remand)</label>
                            <input type="date" name="remand_start_date" id="remand_start_date" class="form-control" value="{{ old('remand_start_date', date('Y-m-d')) }}">
                            <small style="color: #64748b; font-size: 11.5px;">Constitutional Article 23(6) clock begins on this date.</small>
                        </div>

                        <div class="form-group">
                            <label for="cell_block">Cell Block / Ward Allocation</label>
                            <input type="text" name="cell_block" id="cell_block" class="form-control" value="{{ old('cell_block') }}" placeholder="e.g. Ward A-2, Capital Remand Block">
                        </div>

                        <div class="form-group">
                            <label for="special_category">Special Classification</label>
                            <input type="text" name="special_category" id="special_category" class="form-control" value="{{ old('special_category', 'Ordinary') }}" placeholder="Ordinary, Vulnerable, High Profile">
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 10px;">
                        <label for="health_notes">Health & Medical Assessment Notes</label>
                        <textarea name="health_notes" id="health_notes" class="form-control" placeholder="Note allergies, chronic conditions, or emergency medication needs...">{{ old('health_notes') }}</textarea>
                    </div>

                    <h4 style="font-size: 14px; font-weight: 700; color: #0284c7; text-transform: uppercase; letter-spacing: 0.5px; margin: 24px 0 16px; border-bottom: 2px solid #e0f2fe; padding-bottom: 6px;">
                        3. Initial Court Case & Remand Warrant (Optional)
                    </h4>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="court_case_id">Attach Active Court Case</label>
                            <select name="court_case_id" id="court_case_id" class="form-control">
                                <option value="">-- Link to existing case later or select now --</option>
                                @foreach($cases as $case)
                                    <option value="{{ $case->id }}" {{ old('court_case_id') == $case->id ? 'selected' : '' }}>
                                        {{ $case->case_number }} - {{ $case->charge_title }} ({{ $case->court_name }})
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

                    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px;">
                        <a href="{{ route('detainees.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">
                            Complete Detainee Admission & Open Docket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
