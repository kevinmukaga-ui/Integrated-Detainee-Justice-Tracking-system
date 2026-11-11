@extends('layouts.app')

@section('title', 'Interoperability Hub')
@section('header_title', 'Interoperability & Data Exchange Bridge')
@section('header_subtitle', 'Simulated API Gateway linking Luzira Prison with Judiciary ECCMIS, ODPP PROCAMIS, and Prisons PMIS')

@section('content')

    <!-- Institutional Integration Topology Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 28px;">
        
        <!-- Judiciary ECCMIS Node -->
        <div class="card" style="margin-bottom: 0; border-top: 4px solid #4a0e4e;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div>
                        <h4 style="font-size: 16px; font-weight: 800; color: #0f172a;">Judiciary ECCMIS</h4>
                        <span style="font-size: 11.5px; color: #64748b;">Electronic Court Case Management</span>
                    </div>
                    <span class="badge badge-success">Online & Synced</span>
                </div>
                <p style="font-size: 12.5px; color: #475569; margin-bottom: 16px;">
                    Automates case lifecycles, cause lists, judicial assignments, and electronic bail orders across courts.
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #e2e8f0; padding-top: 12px;">
                    <span style="font-size: 12px; color: #64748b;">Total Syncs: <strong>{{ $eccmisSyncCount }}</strong></span>
                    <form action="{{ route('interop.sync-eccmis') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" style="color: #4a0e4e; font-weight: 600;">
                            ↻ Sync Cause List
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ODPP PROCAMIS Node -->
        <div class="card" style="margin-bottom: 0; border-top: 4px solid #d97706;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div>
                        <h4 style="font-size: 16px; font-weight: 800; color: #0f172a;">ODPP PROCAMIS</h4>
                        <span style="font-size: 11.5px; color: #64748b;">Prosecution Case Management</span>
                    </div>
                    <span class="badge badge-success">Online & Synced</span>
                </div>
                <p style="font-size: 12.5px; color: #475569; margin-bottom: 16px;">
                    Transfers charge particulars, evidence disclosures, and state attorney assignments to prison liaison.
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #e2e8f0; padding-top: 12px;">
                    <span style="font-size: 12px; color: #64748b;">Total Syncs: <strong>{{ $procamisSyncCount }}</strong></span>
                    <form action="{{ route('interop.sync-procamis') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" style="color: #d97706;">
                            ↻ Sync Disclosures
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- UPS PMIS Node -->
        <div class="card" style="margin-bottom: 0; border-top: 4px solid #059669;">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div>
                        <h4 style="font-size: 16px; font-weight: 800; color: #0f172a;">Prisons HQ (PMIS)</h4>
                        <span style="font-size: 11.5px; color: #64748b;">Prisoners Management System</span>
                    </div>
                    <span class="badge badge-success">Online & Synced</span>
                </div>
                <p style="font-size: 12.5px; color: #475569; margin-bottom: 16px;">
                    Headquarters central repository for biometrics, sentence administration, and daily muster rolls.
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #e2e8f0; padding-top: 12px;">
                    <span style="font-size: 12px; color: #64748b;">Total Syncs: <strong>{{ $pmisSyncCount }}</strong></span>
                    <form action="{{ route('interop.sync-pmis') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" style="color: #059669;">
                            ↑ Push Muster Roll
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <!-- Data Exchange Principles Architecture Banner -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #4a0e4e; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
        <h4 style="font-size: 14px; font-weight: 700; color: #4a0e4e; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
            "One Data, One Entry" Inter-Agency Architecture (Section 1.1 & 2.2.2)
        </h4>
        <p style="font-size: 13px; color: #475569; line-height: 1.5;">
            Following the e-justice integration models of Rwanda's IECMS and India's ICJS, information entered once by the Judiciary (case dates & warrants) or ODPP (charges) flows electronically into the Luzira Prison tracking docket without redundant manual paperwork. This eliminates transcription errors, reduces lost case files, and prevents overstay on remand.
        </p>
    </div>

    <!-- Interoperability Logs Table -->
    <div class="card">
        <div class="card-header">
            <h3>Inter-Agency Transaction & Synchronization Audit Log</h3>
            <span class="badge badge-neutral">Live API Gateway Activity</span>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>External System</th>
                        <th>Direction</th>
                        <th>Event Type</th>
                        <th>Reference Token</th>
                        <th>Response Status</th>
                        <th>Triggered By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td style="font-size: 12px; color: #64748b; white-space: nowrap;">
                                {{ $log->created_at->format('d M Y H:i:s') }}
                            </td>
                            <td>
                                <strong style="color: #0f172a;">{{ $log->external_system }}</strong>
                            </td>
                            <td>
                                @if($log->direction === 'INCOMING')
                                    <span class="badge badge-info">&darr; INCOMING</span>
                                @else
                                    <span class="badge badge-success">&uarr; OUTGOING</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-neutral" style="font-family: monospace;">{{ $log->event_type }}</span>
                            </td>
                            <td style="font-family: monospace; font-size: 11.5px; color: #4a0e4e; font-weight: 600;">
                                {{ $log->reference_number ?? 'AUTO-GEN' }}
                            </td>
                            <td style="font-size: 12.5px;">
                                <span class="badge badge-success">{{ $log->status }}</span>
                                <div style="font-size: 11px; color: #475569; margin-top: 2px;">{{ $log->response_message }}</div>
                            </td>
                            <td style="font-size: 12px;">{{ $log->user?->name ?? 'System Automated' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: #64748b; padding: 24px;">
                                No inter-system sync logs recorded yet. Use the buttons above to trigger an exchange.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
