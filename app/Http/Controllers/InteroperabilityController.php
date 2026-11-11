<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CourtAppearance;
use App\Models\CourtCase;
use App\Models\Detainee;
use App\Models\InteropLog;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InteroperabilityController extends Controller
{
    public function index(): View
    {
        $logs = InteropLog::with('user')->orderBy('created_at', 'desc')->take(20)->get();

        $pmisSyncCount = InteropLog::where('external_system', 'PMIS')->count();
        $eccmisSyncCount = InteropLog::where('external_system', 'ECCMIS')->count();
        $procamisSyncCount = InteropLog::where('external_system', 'PROCAMIS')->count();

        return view('interop.index', compact('logs', 'pmisSyncCount', 'eccmisSyncCount', 'procamisSyncCount'));
    }

    public function syncEccmis(Request $request): RedirectResponse
    {
        // Simulates pulling hearing cause list and bail orders from Judiciary ECCMIS
        $courtCases = CourtCase::whereNotIn('case_status', ['Concluded', 'Dismissed'])->get();

        $scheduledCount = 0;
        foreach ($courtCases->take(3) as $case) {
            $detainee = $case->detainees->first();
            if ($detainee) {
                CourtAppearance::create([
                    'court_case_id' => $case->id,
                    'detainee_id' => $detainee->id,
                    'appearance_date' => Carbon::now()->addDays(rand(2, 10))->toDateString(),
                    'appearance_time' => '09:00:00',
                    'hearing_type' => 'ECCMIS Synchronized Hearing',
                    'appearance_status' => 'Scheduled',
                    'courtroom' => $case->court_name . ' - Courtroom 1',
                    'escort_officer_name' => 'To be assigned by Escort Unit',
                    'production_notes' => 'Imported via Electronic Court Case Management Information System (ECCMIS) API bridge.',
                    'created_by' => Auth::id(),
                ]);
                $scheduledCount++;
            }
        }

        InteropLog::create([
            'external_system' => 'ECCMIS',
            'direction' => 'INCOMING',
            'event_type' => 'CAUSE_LIST_SYNC',
            'reference_number' => 'ECCMIS-SYNC-' . date('Ymd-His'),
            'payload' => json_encode(['synced_hearings' => $scheduledCount, 'source' => 'Judiciary e-Courts Gateway']),
            'status' => 'SUCCESS',
            'response_message' => "Successfully imported {$scheduledCount} court hearings from Judiciary ECCMIS.",
            'user_id' => Auth::id(),
        ]);

        AuditLog::log(
            'INTEROP_SYNC',
            'Interoperability',
            null,
            "Synchronized {$scheduledCount} hearing dates from Judiciary ECCMIS"
        );

        return back()->with('success', "ECCMIS Sync completed: {$scheduledCount} scheduled hearings pulled from the Judiciary cause list.");
    }

    public function syncProcamis(Request $request): RedirectResponse
    {
        // Simulates pulling charge confirmations and State Attorney assignments from ODPP PROCAMIS
        InteropLog::create([
            'external_system' => 'PROCAMIS',
            'direction' => 'INCOMING',
            'event_type' => 'PROSECUTION_DATA_SYNC',
            'reference_number' => 'PROCAMIS-REF-' . date('Ymd-His'),
            'payload' => json_encode(['station' => 'ODPP Kampala Regional', 'records_verified' => 8, 'status' => 'DISCLOSURE_READY']),
            'status' => 'SUCCESS',
            'response_message' => 'Prosecution case files and disclosure statuses synchronized from ODPP PROCAMIS.',
            'user_id' => Auth::id(),
        ]);

        AuditLog::log(
            'INTEROP_SYNC',
            'Interoperability',
            null,
            'Synchronized prosecution file updates and attorney rosters from ODPP PROCAMIS'
        );

        return back()->with('success', 'PROCAMIS Sync completed: Case disclosures and prosecution statuses verified.');
    }

    public function syncPmis(Request $request): RedirectResponse
    {
        // Simulates pushing prison custody attendance records back to UPS PMIS Headquarters
        $detaineeCount = Detainee::whereIn('custody_status', ['Remand', 'Convicted'])->count();

        InteropLog::create([
            'external_system' => 'PMIS',
            'direction' => 'OUTGOING',
            'event_type' => 'CUSTODY_ROLL_PUSH',
            'reference_number' => 'PMIS-PUSH-' . date('Ymd-His'),
            'payload' => json_encode(['facility_complex' => 'Luzira Complex (Upper, Murchison Bay, Women)', 'active_headcount' => $detaineeCount]),
            'status' => 'SUCCESS',
            'response_message' => "Detainee custody muster roll ({$detaineeCount} active inmates) reported to Prisons Headquarters PMIS.",
            'user_id' => Auth::id(),
        ]);

        AuditLog::log(
            'INTEROP_SYNC',
            'Interoperability',
            null,
            "Pushed custody roll ({$detaineeCount} detainees) to UPS Headquarters PMIS"
        );

        return back()->with('success', "PMIS Sync completed: Custody muster roll pushed to Prisons Headquarters server.");
    }
}
