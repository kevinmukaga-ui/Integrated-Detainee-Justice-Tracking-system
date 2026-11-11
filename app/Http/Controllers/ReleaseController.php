<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CourtCase;
use App\Models\Detainee;
use App\Models\Notification;
use App\Models\Release;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReleaseController extends Controller
{
    public function index(Request $request): View
    {
        $query = Release::with(['detainee.station', 'courtCase', 'creator']);

        if ($type = $request->input('release_type')) {
            $query->where('release_type', $type);
        }

        $releases = $query->orderBy('release_date', 'desc')->paginate(15);
        $detainees = Detainee::whereIn('custody_status', ['Remand', 'Convicted'])->get();
        $cases = CourtCase::all();

        return view('releases.index', compact('releases', 'detainees', 'cases'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'detainee_id' => ['required', 'exists:detainees,id'],
            'court_case_id' => ['nullable', 'exists:court_cases,id'],
            'release_date' => ['required', 'date'],
            'release_type' => ['required', 'string', 'max:100'],
            'release_warrant_number' => ['required', 'string', 'max:100'],
            'issuing_court' => ['required', 'string', 'max:150'],
            'verified_by_officer' => ['required', 'string', 'max:150'],
            'discharge_notes' => ['nullable', 'string'],
        ]);

        $validated['created_by'] = Auth::id();

        $release = Release::create($validated);

        // Update detainee custody status to 'Discharged'
        $detainee = Detainee::find($validated['detainee_id']);
        $detainee->custody_status = 'Discharged';
        $detainee->cell_block = 'Discharged / Released';
        $detainee->save();

        Notification::create([
            'target_role' => 'admin',
            'title' => "Discharge Warrant Executed: {$detainee->prison_number}",
            'message' => "Detainee {$detainee->full_name} has been formally discharged upon warrant {$validated['release_warrant_number']} ({$validated['release_type']}).",
            'category' => 'release',
            'priority' => 'critical',
            'link_url' => route('releases.index'),
            'is_read' => false,
        ]);

        AuditLog::log(
            'DISCHARGE_RELEASE',
            'Releases',
            $release->id,
            "Executed release of {$detainee->full_name} ({$detainee->prison_number}) via warrant {$validated['release_warrant_number']}"
        );

        return redirect()->route('releases.index')
            ->with('success', "Discharge warrant executed. {$detainee->full_name} has been marked as Discharged.");
    }
}
