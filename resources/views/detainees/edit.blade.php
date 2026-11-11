@extends('layouts.app')

@section('title', 'Edit Detainee: ' . $detainee->prison_number)
@section('header_title', 'Edit Detainee Particulars')
@section('header_subtitle', 'Updating bio-data and records for ' . $detainee->full_name . ' (' . $detainee->prison_number . ')')

@section('content')

    <div class="form-container">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Edit Custodial Information</h3>
                    <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                        Detainee: <strong>{{ $detainee->full_name }}</strong> • Prison No: <strong style="font-family: monospace; color: #0284c7;">{{ $detainee->prison_number }}</strong>
                    </div>
                </div>
                <a href="{{ route('detainees.show', $detainee) }}" class="btn btn-secondary btn-sm">&larr; Back to Docket</a>
            </div>

            <div class="card-body">
                <form action="{{ route('detainees.update', $detainee) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- 1. Personal Bio-Data -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <span>1. Personal Bio-Data</span>
                        </div>
                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="first_name">First Name <span style="color: red;">*</span></label>
                                <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name', $detainee->first_name) }}" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name (Surname) <span style="color: red;">*</span></label>
                                <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name', $detainee->last_name) }}" required>
                            </div>
                            <div class="form-group">
                                <label for="other_names">Other Names</label>
                                <input type="text" name="other_names" id="other_names" class="form-control" value="{{ old('other_names', $detainee->other_names) }}">
                            </div>
                        </div>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="gender">Gender <span style="color: red;">*</span></label>
                                <select name="gender" id="gender" class="form-control" required>
                                    <option value="Male" {{ old('gender', $detainee->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $detainee->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth</label>
                                <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" value="{{ old('date_of_birth', $detainee->date_of_birth?->format('Y-m-d')) }}">
                            </div>
                            <div class="form-group">
                                <label for="national_id_nin">National ID / NIN</label>
                                <input type="text" name="national_id_nin" id="national_id_nin" class="form-control" value="{{ old('national_id_nin', $detainee->national_id_nin) }}">
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label for="nationality">Nationality <span style="color: red;">*</span></label>
                                <input type="text" name="nationality" id="nationality" class="form-control" value="{{ old('nationality', $detainee->nationality) }}" required>
                            </div>
                            <div class="form-group">
                                <label for="district_of_origin">District of Origin</label>
                                <input type="text" name="district_of_origin" id="district_of_origin" class="form-control" value="{{ old('district_of_origin', $detainee->district_of_origin) }}">
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label for="next_of_kin_name">Next of Kin Full Name</label>
                                <input type="text" name="next_of_kin_name" id="next_of_kin_name" class="form-control" value="{{ old('next_of_kin_name', $detainee->next_of_kin_name) }}">
                            </div>
                            <div class="form-group">
                                <label for="next_of_kin_phone">Next of Kin Phone Number</label>
                                <input type="text" name="next_of_kin_phone" id="next_of_kin_phone" class="form-control" value="{{ old('next_of_kin_phone', $detainee->next_of_kin_phone) }}">
                            </div>
                        </div>
                    </div>

                    <!-- 2. Custody & Facility Allocation -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <span>2. Custody & Facility Allocation</span>
                        </div>
                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="cell_block">Cell Block / Ward</label>
                                <input type="text" name="cell_block" id="cell_block" class="form-control" value="{{ old('cell_block', $detainee->cell_block) }}">
                            </div>
                            <div class="form-group">
                                <label for="custody_status">Custody Category <span style="color: red;">*</span></label>
                                <select name="custody_status" id="custody_status" class="form-control" required>
                                    <option value="Remand" {{ old('custody_status', $detainee->custody_status) == 'Remand' ? 'selected' : '' }}>Remand (Pre-Trial Detainee)</option>
                                    <option value="Convicted" {{ old('custody_status', $detainee->custody_status) == 'Convicted' ? 'selected' : '' }}>Convicted Prisoner</option>
                                    <option value="Transferred" {{ old('custody_status', $detainee->custody_status) == 'Transferred' ? 'selected' : '' }}>Transferred</option>
                                    <option value="Discharged" {{ old('custody_status', $detainee->custody_status) == 'Discharged' ? 'selected' : '' }}>Discharged / Released</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="special_category">Special Classification</label>
                                <input type="text" name="special_category" id="special_category" class="form-control" value="{{ old('special_category', $detainee->special_category) }}">
                            </div>
                        </div>

                        <div class="form-row-1" style="margin-top: 10px;">
                            <div class="form-group">
                                <label for="health_notes">Health & Medical Assessment Notes</label>
                                <textarea name="health_notes" id="health_notes" class="form-control" placeholder="Medical condition, special diet, injuries, or vulnerability notes...">{{ old('health_notes', $detainee->health_notes) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('detainees.show', $detainee) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" style="padding: 9px 24px;">
                            Save Changes & Update Audit Log
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
