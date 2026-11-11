<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CourtCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CourtCaseController extends Controller
{
    public function index(Request $request): View
    {
        $query = CourtCase::with(['detainees', 'courtAppearances']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('case_number', 'like', "%{$search}%")
                  ->orWhere('police_file_number', 'like', "%{$search}%")
                  ->orWhere('charge_title', 'like', "%{$search}%")
                  ->orWhere('court_name', 'like', "%{$search}%");
            });
        }

        if ($offenseCategory = $request->input('offense_category')) {
            $query->where('offense_category', $offenseCategory);
        }

        if ($status = $request->input('case_status')) {
            $query->where('case_status', $status);
        }

        $cases = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('cases.index', compact('cases'));
    }

    public function create(): View
    {
        return view('cases.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'case_number' => ['required', 'string', 'max:60', 'unique:court_cases,case_number'],
            'police_file_number' => ['nullable', 'string', 'max:60'],
            'court_name' => ['required', 'string', 'max:150'],
            'presiding_officer' => ['nullable', 'string', 'max:150'],
            'offense_category' => ['required', 'in:Capital,Non-Capital'],
            'charge_title' => ['required', 'string', 'max:255'],
            'charge_particulars' => ['nullable', 'string'],
            'prosecution_station' => ['nullable', 'string', 'max:150'],
            'prosecutor_name' => ['nullable', 'string', 'max:150'],
            'defense_counsel' => ['nullable', 'string', 'max:150'],
            'has_legal_aid' => ['nullable', 'boolean'],
            'filing_date' => ['nullable', 'date'],
            'case_status' => ['required', 'string', 'max:100'],
        ]);

        $validated['has_legal_aid'] = $request->boolean('has_legal_aid');
        $validated['created_by'] = Auth::id();

        $courtCase = CourtCase::create($validated);

        AuditLog::log(
            'CREATE',
            'Cases',
            $courtCase->id,
            "Created court case {$courtCase->case_number} ({$courtCase->charge_title})",
            null,
            $courtCase->toArray()
        );

        return redirect()->route('cases.show', $courtCase)
            ->with('success', "Court case {$courtCase->case_number} registered successfully.");
    }

    public function show(CourtCase $courtCase): View
    {
        $courtCase->load(['detainees.station', 'courtAppearances.detainee', 'creator']);

        return view('cases.show', compact('courtCase'));
    }

    public function edit(CourtCase $courtCase): View
    {
        return view('cases.edit', compact('courtCase'));
    }

    public function update(Request $request, CourtCase $courtCase): RedirectResponse
    {
        $validated = $request->validate([
            'police_file_number' => ['nullable', 'string', 'max:60'],
            'court_name' => ['required', 'string', 'max:150'],
            'presiding_officer' => ['nullable', 'string', 'max:150'],
            'offense_category' => ['required', 'in:Capital,Non-Capital'],
            'charge_title' => ['required', 'string', 'max:255'],
            'charge_particulars' => ['nullable', 'string'],
            'prosecution_station' => ['nullable', 'string', 'max:150'],
            'prosecutor_name' => ['nullable', 'string', 'max:150'],
            'defense_counsel' => ['nullable', 'string', 'max:150'],
            'has_legal_aid' => ['nullable', 'boolean'],
            'case_status' => ['required', 'string', 'max:100'],
        ]);

        $validated['has_legal_aid'] = $request->boolean('has_legal_aid');
        $oldValues = $courtCase->toArray();
        $courtCase->update($validated);

        AuditLog::log(
            'UPDATE',
            'Cases',
            $courtCase->id,
            "Updated particulars of case {$courtCase->case_number}",
            $oldValues,
            $courtCase->toArray()
        );

        return redirect()->route('cases.show', $courtCase)
            ->with('success', 'Case particulars updated successfully.');
    }
}
