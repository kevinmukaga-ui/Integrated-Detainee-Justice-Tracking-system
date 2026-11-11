@extends('layouts.app')

@section('title', 'Discharge & Releases')
@section('header_title', 'Detainee Discharge & Release Warrants')
@section('header_subtitle', 'Authorized releases based on court bail orders, acquittals, and sentence completions')

@section('content')

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; gap: 10px; align-items: center;">
            <span class="badge badge-neutral" style="font-size: 12.5px; padding: 5px 12px; font-weight: 600;">
                Total Executed Discharges: <strong style="color: #4a0e4e; margin-left: 4px;">{{ $releases->total() }}</strong>
            </span>
        </div>

        <button onclick="openModal('modalNewRelease')" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px;">
            <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Issue Discharge Warrant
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
                        <th style="width: 28%;">Discharge Date & Detainee</th>
                        <th style="width: 24%;">Facility & Court Authority</th>
                        <th style="width: 22%;">Release Type & Warrant</th>
                        <th style="width: 16%;">Verification Officer</th>
                        <th style="width: 10%; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($releases as $rel)
                        <tr>
                            <td>
                                <strong style="font-size: 13.5px; color: #0f172a;">{{ $rel->detainee->full_name }}</strong>
                                <div style="font-size: 11px; color: #4a0e4e; font-family: monospace; font-weight: 700;">{{ $rel->detainee->prison_number }}</div>
                                <div style="font-size: 10.5px; color: #64748b; margin-top: 2px;">Released: {{ $rel->release_date->format('d M Y') }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b; font-size: 12.5px;">{{ $rel->detainee->station->name }}</div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">Court: {{ $rel->issuing_court }}</div>
                            </td>
                            <td>
                                <div>
                                    <span class="badge badge-success">{{ $rel->release_type }}</span>
                                </div>
                                <div style="font-family: monospace; font-size: 11.5px; font-weight: 700; color: #4a0e4e; margin-top: 3px;">
                                    Warrant: {{ $rel->release_warrant_number }}
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 12px; font-weight: 600; color: #334155;">{{ $rel->verified_by_officer }}</div>
                                <div style="font-size: 10.5px; color: #94a3b8; margin-top: 1px;">Senior Verification</div>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('detainees.show', $rel->detainee) }}" class="btn btn-secondary btn-sm" title="View Inmate Docket">
                                    Docket
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b; padding: 32px;">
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
        <div class="modal-box modal-lg">
            <div class="modal-header">
                <h3>Execute Discharge / Release Warrant</h3>
                <button onclick="closeModal('modalNewRelease')" class="modal-close">&times;</button>
            </div>
            <form action="{{ route('releases.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-row-2">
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
                    </div>

                    <div class="form-row-2" style="margin-top: 12px;">
                        <div class="form-group">
                            <label for="release_warrant_number">Court Release Warrant Number <span style="color: red;">*</span></label>
                            <input type="text" name="release_warrant_number" id="release_warrant_number" class="form-control" required placeholder="e.g. REL-BGR-2026-942">
                        </div>

                        <div class="form-group">
                            <label for="issuing_court">Issuing Court Authority <span style="color: red;">*</span></label>
                            <input type="text" name="issuing_court" id="issuing_court" class="form-control" required value="Buganda Road Chief Magistrate's Court">
                        </div>
                    </div>

                    <div class="form-row-2" style="margin-top: 12px;">
                        <div class="form-group">
                            <label for="release_date">Discharge Date <span style="color: red;">*</span></label>
                            <input type="date" name="release_date" id="release_date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="form-group">
                            <label for="verified_by_officer">Verifying Officer <span style="color: red;">*</span></label>
                            <input type="text" name="verified_by_officer" id="verified_by_officer" class="form-control" required value="{{ auth()->user()->name }}">
                        </div>
                    </div>

                    <div class="form-row-1" style="margin-top: 12px;">
                        <div class="form-group">
                            <label for="discharge_notes">Discharge Remarks & Handover Notes</label>
                            <textarea name="discharge_notes" id="discharge_notes" class="form-control" placeholder="Property returned, bail conditions verified with court registry..."></textarea>
                        </div>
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
