@extends('layouts.app')

@section('title', 'Discharge & Releases')
@section('header_title', 'Detainee Discharge & Release Warrants')
@section('header_subtitle', 'Authorized releases based on court bail orders, acquittals, and sentence completions')

@section('content')

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; gap: 10px; align-items: center;">
            <span class="badge badge-success" style="font-size: 13px; padding: 6px 12px;">
                Total Executed Discharges: {{ $releases->total() }}
            </span>
        </div>

        <button onclick="openModal('modalNewRelease')" class="btn btn-warning">
            + Issue Discharge Warrant
        </button>
    </div>

    <!-- Releases Table Card -->
    <div class="card">
        <div class="card-header">
            <h3>Discharged Detainees Registry</h3>
            <span class="badge badge-neutral">Showing Page {{ $releases->currentPage() }} of {{ $releases->lastPage() }}</span>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Release Date</th>
                        <th>Detainee Particulars</th>
                        <th>Facility Station</th>
                        <th>Release Type</th>
                        <th>Warrant Number</th>
                        <th>Issuing Court</th>
                        <th>Verified Officer</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($releases as $rel)
                        <tr>
                            <td style="white-space: nowrap; font-size: 13px; color: #475569;">
                                {{ $rel->release_date->format('d M Y') }}
                            </td>
                            <td>
                                <strong>{{ $rel->detainee->full_name }}</strong>
                                <div style="font-size: 11px; color: #0284c7; font-family: monospace;">{{ $rel->detainee->prison_number }}</div>
                            </td>
                            <td><span class="badge badge-neutral">{{ $rel->detainee->station->name }}</span></td>
                            <td>
                                <span class="badge badge-success">{{ $rel->release_type }}</span>
                            </td>
                            <td style="font-family: monospace; font-size: 12.5px; font-weight: 700;">
                                {{ $rel->release_warrant_number }}
                            </td>
                            <td style="font-size: 12.5px;">{{ $rel->issuing_court }}</td>
                            <td style="font-size: 12px;">{{ $rel->verified_by_officer }}</td>
                            <td>
                                <a href="{{ route('detainees.show', $rel->detainee) }}" class="btn btn-secondary btn-sm">
                                    View Docket
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: #64748b; padding: 32px;">
                                No release records recorded.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding: 16px 20px; border-top: 1px solid #e2e8f0;">
            {{ $releases->links() }}
        </div>
    </div>

    <!-- MODAL: Issue Discharge Warrant -->
    <div class="modal-overlay" id="modalNewRelease">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Execute Discharge / Release Warrant</h3>
                <button onclick="closeModal('modalNewRelease')" class="modal-close">&times;</button>
            </div>
            <form action="{{ route('releases.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="detainee_id">Select Detainee in Custody <span style="color: red;">*</span></label>
                        <select name="detainee_id" id="detainee_id" class="form-control" required>
                            <option value="">-- Choose active detainee --</option>
                            @foreach($detainees as $d)
                                <option value="{{ $d->id }}">
                                    {{ $d->full_name }} ({{ $d->prison_number }}) - At {{ $d->station->code }} [{{ $d->custody_status }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="release_type">Discharge Order Type <span style="color: red;">*</span></label>
                        <select name="release_type" id="release_type" class="form-control" required>
                            <option value="Bail Granted (Article 23(6) Compliance)">Bail Granted (Article 23(6) Compliance)</option>
                            <option value="Acquitted by Court">Acquitted by Court</option>
                            <option value="Charges Dismissed / Nolle Prosequi">Charges Dismissed / Nolle Prosequi</option>
                            <option value="Sentence Served Fully">Sentence Served Fully</option>
                            <option value="Presidential Pardon / Prerogative of Mercy">Presidential Pardon / Prerogative of Mercy</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="release_warrant_number">Court Release Warrant Number <span style="color: red;">*</span></label>
                        <input type="text" name="release_warrant_number" id="release_warrant_number" class="form-control" required placeholder="e.g. REL-BGR-2026-942">
                    </div>

                    <div class="form-group">
                        <label for="issuing_court">Issuing Court Authority <span style="color: red;">*</span></label>
                        <input type="text" name="issuing_court" id="issuing_court" class="form-control" required value="Buganda Road Chief Magistrate's Court">
                    </div>

                    <div class="form-group">
                        <label for="release_date">Discharge Date <span style="color: red;">*</span></label>
                        <input type="date" name="release_date" id="release_date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="form-group">
                        <label for="verified_by_officer">Verifying Officer <span style="color: red;">*</span></label>
                        <input type="text" name="verified_by_officer" id="verified_by_officer" class="form-control" required value="{{ auth()->user()->name }}">
                    </div>

                    <div class="form-group">
                        <label for="discharge_notes">Discharge Remarks & Handover Notes</label>
                        <textarea name="discharge_notes" id="discharge_notes" class="form-control" placeholder="Property returned, bail conditions verified with court registry..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal('modalNewRelease')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-danger">Execute Discharge & Update Muster Roll</button>
                </div>
            </form>
        </div>
    </div>

@endsection
