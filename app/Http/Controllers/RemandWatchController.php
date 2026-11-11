<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Detainee;
use App\Models\Notification;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RemandWatchController extends Controller
{
    public function index(Request $request): View
    {
        $stationId = $request->input('station_id');
        $filterSeverity = $request->input('severity'); // overdue, critical, warning, normal

        $query = Detainee::with(['station', 'courtCases'])
            ->where('custody_status', 'Remand');

        if ($stationId) {
            $query->where('station_id', $stationId);
        }

        $allRemandees = $query->orderBy('remand_start_date', 'asc')->get();

        // Categorize according to Article 23(6) of Uganda Constitution
        $overdueList = collect();
        $criticalList = collect();
        $warningList = collect();
        $normalList = collect();

        foreach ($allRemandees as $detainee) {
            $alert = $detainee->remand_alert_level;
            match ($alert['level']) {
                'overdue' => $overdueList->push($detainee),
                'critical' => $criticalList->push($detainee),
                'warning' => $warningList->push($detainee),
                default => $normalList->push($detainee),
            };
        }

        $stations = Station::all();

        return view('remand_watch.index', compact(
            'allRemandees',
            'overdueList',
            'criticalList',
            'warningList',
            'normalList',
            'stations',
            'filterSeverity'
        ));
    }

    public function triggerAlerts(Request $request): RedirectResponse
    {
        $overdueDetainees = Detainee::with(['courtCases', 'station'])
            ->where('custody_status', 'Remand')
            ->get()
            ->filter(fn($d) => $d->remand_alert_level['level'] === 'overdue');

        $count = 0;
        foreach ($overdueDetainees as $detainee) {
            $days = $detainee->days_on_remand;
            $case = $detainee->courtCases->first();
            $caseNo = $case?->case_number ?? 'Pending Case';

            Notification::create([
                'target_role' => 'state_attorney',
                'title' => "Constitutional Remand Overdue: {$detainee->prison_number}",
                'message' => "Detainee {$detainee->full_name} has exceeded statutory remand limit ({$days} days in custody). Case: {$caseNo}.",
                'category' => 'remand_alert',
                'priority' => 'critical',
                'link_url' => route('detainees.show', $detainee),
                'is_read' => false,
            ]);

            Notification::create([
                'target_role' => 'legal_aid',
                'title' => "Legal Aid Intervention Alert: {$detainee->prison_number}",
                'message' => "Detainee {$detainee->full_name} is eligible for mandatory bail review under Article 23(6). Remand days: {$days}.",
                'category' => 'remand_alert',
                'priority' => 'critical',
                'link_url' => route('detainees.show', $detainee),
                'is_read' => false,
            ]);

            $count++;
        }

        AuditLog::log(
            'REMAND_DISPATCH',
            'RemandWatch',
            null,
            "Dispatched constitutional remand alerts for {$count} overdue detainees to ODPP and Legal Aid"
        );

        return back()->with('success', "Dispatched {$count} constitutional remand alert notices to ODPP State Attorneys and Legal Aid advocates.");
    }
}
