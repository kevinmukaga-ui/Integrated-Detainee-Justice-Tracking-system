<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CourtAppearance;
use App\Models\CourtCase;
use App\Models\Detainee;
use App\Models\Station;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $nextWeek = Carbon::today()->addDays(7);

        // Core Statistics
        $totalDetainees = Detainee::whereIn('custody_status', ['Remand', 'Convicted'])->count();
        $remandCount = Detainee::where('custody_status', 'Remand')->count();
        $convictedCount = Detainee::where('custody_status', 'Convicted')->count();
        $dischargedCount = Detainee::where('custody_status', 'Discharged')->count();

        $remandPercentage = $totalDetainees > 0 
            ? round(($remandCount / $totalDetainees) * 100, 1) 
            : 0;

        // Constitutional Remand Watch
        $activeRemandDetainees = Detainee::with(['station', 'courtCases'])
            ->where('custody_status', 'Remand')
            ->get();

        $overdueRemands = $activeRemandDetainees->filter(function ($detainee) {
            $alert = $detainee->remand_alert_level;
            return $alert['level'] === 'overdue' || $alert['level'] === 'critical';
        });

        // Upcoming Court Appearances in next 7 days
        $upcomingAppearances = CourtAppearance::with(['detainee', 'courtCase'])
            ->whereBetween('appearance_date', [$today->toDateString(), $nextWeek->toDateString()])
            ->where('appearance_status', 'Scheduled')
            ->orderBy('appearance_date')
            ->orderBy('appearance_time')
            ->take(6)
            ->get();

        // Stations Data & Occupancy Rates
        $stations = Station::withCount([
            'detainees as active_inmates' => function ($query) {
                $query->whereIn('custody_status', ['Remand', 'Convicted']);
            },
            'detainees as remand_inmates' => function ($query) {
                $query->where('custody_status', 'Remand');
            },
        ])->get();

        // Recent Audit Activities
        $recentAuditLogs = AuditLog::orderBy('created_at', 'desc')->take(8)->get();

        // Active Court Cases
        $activeCasesCount = CourtCase::whereNotIn('case_status', ['Concluded', 'Dismissed'])->count();

        return view('dashboard.index', compact(
            'totalDetainees',
            'remandCount',
            'convictedCount',
            'dischargedCount',
            'remandPercentage',
            'overdueRemands',
            'upcomingAppearances',
            'stations',
            'recentAuditLogs',
            'activeCasesCount'
        ));
    }
}
