@extends('layouts.app')

@section('title', 'Edit Detainee: ' . $detainee->prison_number)
@section('header_title', 'Edit Detainee Particulars')
@section('header_subtitle', 'Updating bio-data and records for ' . $detainee->full_name . ' (' . $detainee->prison_number . ')')

@section('content')

    <div style="max-width: 900px; margin: 0 auto;">
        <div class="card">
            <div class="card-header">
                <h3>Edit Custodial Information</h3>
                <a href="{{ route('detainees.show', $detainee) }}" class="btn btn-secondary btn-sm">&larr; Back to Docket</a>
            </div>

            <div class="card-body">
                <form action="{{ route('detainees.update', $detainee) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h4 style="font-size: 14px; font-weight: 700; color: #0284c7; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px; border-bottom: 2px solid #e0f2fe; padding-bottom: 6px;">
                        1. Personal Bio-Data
                    </h4>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="first_name">First Name <span style="color: red;">*</span></label>
                            <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name', $detainee->first_name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="last_name">Last Name <span style="color: red;">*</span></label>
                            <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name', $detainee->last_name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="other_names">Other Names</label>
                            <input type="text" name="other_names" id="other_names" class="form-control" value="{{ old('other_names', $detainee->other_names) }}">
                        </div>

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

                        <div class="form-group">
                            <label for="nationality">Nationality</label>
                            <input type="text" name="nationality" id="nationality" class="form-control" value="{{ old('nationality', $detainee->nationality) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="district_of_origin">District of Origin</label>
                            <input type="text" name="district_of_origin" id="district_of_origin" class="form-control" value="{{ old('district_of_origin', $detainee->district_of_origin) }}">
                        </div>

                        <div class="form-group">
                            <label for="next_of_kin_name">Next of Kin Full Name</label>
                            <input type="text" name="next_of_kin_name" id="next_of_kin_name" class="form-control" value="{{ old('next_of_kin_name', $detainee->next_of_kin_name) }}">
                        </div>

                        <div class="form-group">
                            <label for="next_of_kin_phone">Next of Kin Phone Number</label>
                            <input type="text" name="next_of_kin_phone" id="next_of_kin_phone" class="form-control" value="{{ old('next_of_kin_phone', $detainee->next_of_kin_phone) }}">
                        </div>
                    </div>

                    <h4 style="font-size: 14px; font-weight: 700; color: #0284c7; text-transform: uppercase; letter-spacing: 0.5px; margin: 24px 0 16px; border-bottom: 2px solid #e0f2fe; padding-bottom: 6px;">
                        2. Custody & Facility Allocation
                    </h4>

                    <div class="form-grid">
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

                    <div class="form-group">
                        <label for="health_notes">Health & Medical Assessment Notes</label>
                        <textarea name="health_notes" id="health_notes" class="form-control">{{ old('health_notes', $detainee->health_notes) }}</textarea>
                    </div>

                    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px;">
                        <a href="{{ route('detainees.show', $detainee) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">
                            Save Changes & Update Audit Log
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
