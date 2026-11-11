<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CourtAppearance;
use App\Models\CourtCase;
use App\Models\Detainee;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CourtAppearanceController extends Controller
{
    public function index(Request $request): View
    {
        $query = CourtAppearance::with(['courtCase', 'detainee.station']);

        // Date filter
        $filter = $request->input('date_filter', 'upcoming');

        if ($filter === 'today') {
            $query->whereDate('appearance_date', Carbon::today());
        } elseif ($filter === 'upcoming') {
            $query->whereDate('appearance_date', '>=', Carbon::today())
                  ->where('appearance_status', 'Scheduled');
        } elseif ($filter === 'past') {
            $query->whereDate('appearance_date', '<', Carbon::today());
        } elseif ($filter === 'adjourned') {
            $query->where('appearance_status', 'Adjourned');
        }

        if ($status = $request->input('status')) {
            $query->where('appearance_status', $status);
        }

        if ($court = $request->input('court')) {
            $query->whereHas('courtCase', function ($q) use ($court) {
                $q->where('court_name', 'like', "%{$court}%");
            });
        }

        $appearances = $query->orderBy('appearance_date')
            ->orderBy('appearance_time')
            ->paginate(15)
            ->withQueryString();

        $todayCount = CourtAppearance::whereDate('appearance_date', Carbon::today())->count();
        $upcomingCount = CourtAppearance::whereDate('appearance_date', '>=', Carbon::today())
            ->where('appearance_status', 'Scheduled')->count();
        $adjournedCount = CourtAppearance::where('appearance_status', 'Adjourned')->count();

        return view('appearances.index', compact('appearances', 'todayCount', 'upcomingCount', 'adjournedCount'));
    }

    public function create(Request $request): View
    {
        $selectedDetaineeId = $request->input('detainee_id');
        $selectedCaseId = $request->input('case_id');

        $detainees = Detainee::whereIn('custody_status', ['Remand', 'Convicted'])->get();
        $cases = CourtCase::whereNotIn('case_status', ['Concluded', 'Dismissed'])->get();

        return view('appearances.create', compact('detainees', 'cases', 'selectedDetaineeId', 'selectedCaseId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'court_case_id' => ['required', 'exists:court_cases,id'],
            'detainee_id' => ['required', 'exists:detainees,id'],
            'appearance_date' => ['required', 'date'],
            'appearance_time' => ['nullable', 'date_format:H:i'],
            'hearing_type' => ['required', 'string', 'max:100'],
            'courtroom' => ['nullable', 'string', 'max:100'],
            'escort_officer_name' => ['nullable', 'string', 'max:150'],
            'production_notes' => ['nullable', 'string'],
        ]);

        $validated['appearance_status'] = 'Scheduled';
        $validated['created_by'] = Auth::id();

        $appearance = CourtAppearance::create($validated);
        $detainee = Detainee::find($validated['detainee_id']);
        $case = CourtCase::find($validated['court_case_id']);

        // Create notification for Court Liaison & Escort Officers
        Notification::create([
            'target_role' => 'court_liaison',
            'title' => "New Court Appearance Scheduled: {$detainee->prison_number}",
            'message' => "Detainee {$detainee->full_name} scheduled for {$case->court_name} on " . Carbon::parse($validated['appearance_date'])->format('d M Y') . " at " . ($validated['appearance_time'] ?? '09:00 AM') . ".",
            'category' => 'court_reminder',
            'priority' => 'warning',
            'link_url' => route('appearances.index'),
            'is_read' => false,
        ]);

        AuditLog::log(
            'SCHEDULE_APPEARANCE',
            'Appearances',
            $appearance->id,
            "Scheduled appearance for detainee {$detainee->full_name} in case {$case->case_number} on {$validated['appearance_date']}"
        );

        return redirect()->route('appearances.index')
            ->with('success', "Court appearance scheduled for {$detainee->full_name} on " . Carbon::parse($validated['appearance_date'])->format('d M Y') . ".");
    }

    public function updateOutcome(Request $request, CourtAppearance $appearance): RedirectResponse
    {
        $validated = $request->validate([
            'appearance_status' => ['required', 'in:Produced in Court,Not Produced - Transport Lack,Not Produced - Sick,Not Produced - Court Not Sitting,Adjourned'],
            'adjournment_reason' => ['nullable', 'string'],
            'next_appearance_date' => ['nullable', 'date'],
            'outcome_notes' => ['nullable', 'string'],
        ]);

        $appearance->update($validated);

        // If next appearance date given, create subsequent record
        if (!empty($validated['next_appearance_date'])) {
            CourtAppearance::create([
                'court_case_id' => $appearance->court_case_id,
                'detainee_id' => $appearance->detainee_id,
                'appearance_date' => $validated['next_appearance_date'],
                'hearing_type' => 'Adjourned Mention / Hearing',
                'appearance_status' => 'Scheduled',
                'courtroom' => $appearance->courtroom,
                'escort_officer_name' => $appearance->escort_officer_name,
                'production_notes' => 'Generated automatically from adjournment of ' . $appearance->appearance_date->format('d M Y'),
                'created_by' => Auth::id(),
            ]);
        }

        AuditLog::log(
            'UPDATE_OUTCOME',
            'Appearances',
            $appearance->id,
            "Recorded outcome '{$validated['appearance_status']}' for appearance ID {$appearance->id}"
        );

        return back()->with('success', 'Court appearance outcome logged and docket updated.');
    }

    public function printProductionSheet(Request $request): View
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $court = $request->input('court');

        $query = CourtAppearance::with(['detainee.station', 'courtCase'])
            ->whereDate('appearance_date', $date);

        if ($court) {
            $query->whereHas('courtCase', function ($q) use ($court) {
                $q->where('court_name', 'like', "%{$court}%");
            });
        }

        $appearances = $query->orderBy('appearance_time')->get();

        return view('appearances.production_sheet', compact('appearances', 'date', 'court'));
    }
}
