<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CourtCase;
use App\Models\Detainee;
use App\Models\Notification;
use App\Models\Station;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DetaineeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Detainee::with(['station', 'courtCases']);

        // Search filter
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('prison_number', 'like', "%{$search}%")
                  ->orWhere('national_id_nin', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('other_names', 'like', "%{$search}%");
            });
        }

        // Station filter
        if ($stationId = $request->input('station_id')) {
            $query->where('station_id', $stationId);
        }

        // Custody status filter
        if ($status = $request->input('custody_status')) {
            $query->where('custody_status', $status);
        }

        // Gender filter
        if ($gender = $request->input('gender')) {
            $query->where('gender', $gender);
        }

        $detainees = $query->orderBy('admission_date', 'desc')->paginate(15)->withQueryString();

        // If remand alert filter is applied
        if ($alertFilter = $request->input('remand_alert')) {
            // Can be filtered at collection level or with query conditions
        }

        $stations = Station::all();

        return view('detainees.index', compact('detainees', 'stations'));
    }

    public function create(): View
    {
        $stations = Station::all();
        $cases = CourtCase::whereNotIn('case_status', ['Concluded', 'Dismissed'])->get();

        return view('detainees.create', compact('stations', 'cases'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'prison_number' => ['required', 'string', 'max:50', 'unique:detainees,prison_number'],
            'national_id_nin' => ['nullable', 'string', 'max:30'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'other_names' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:Male,Female'],
            'date_of_birth' => ['nullable', 'date'],
            'nationality' => ['required', 'string', 'max:50'],
            'district_of_origin' => ['nullable', 'string', 'max:100'],
            'next_of_kin_name' => ['nullable', 'string', 'max:150'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:30'],
            'admission_date' => ['required', 'date'],
            'station_id' => ['required', 'exists:stations,id'],
            'cell_block' => ['nullable', 'string', 'max:50'],
            'custody_status' => ['required', 'in:Remand,Convicted,Transferred,Discharged'],
            'remand_start_date' => ['nullable', 'date'],
            'special_category' => ['nullable', 'string', 'max:100'],
            'health_notes' => ['nullable', 'string'],
            'court_case_id' => ['nullable', 'exists:court_cases,id'],
            'plea' => ['nullable', 'string', 'max:50'],
            'remand_warrant_number' => ['nullable', 'string', 'max:100'],
        ]);

        if ($validated['custody_status'] === 'Remand' && empty($validated['remand_start_date'])) {
            $validated['remand_start_date'] = $validated['admission_date'];
        }

        $validated['created_by'] = Auth::id();
        $validated['biometric_reference'] = 'PMIS-BIO-' . strtoupper(substr(uniqid(), -6));

        $detainee = Detainee::create($validated);

        // Attach court case if provided
        if (!empty($validated['court_case_id'])) {
            $detainee->courtCases()->attach($validated['court_case_id'], [
                'plea' => $validated['plea'] ?? 'Not Taken',
                'remand_warrant_number' => $validated['remand_warrant_number'] ?? null,
                'remand_date' => $validated['remand_start_date'] ?? $validated['admission_date'],
            ]);
        }

        AuditLog::log(
            'CREATE',
            'Detainees',
            $detainee->id,
            "Admitted detainee {$detainee->full_name} ({$detainee->prison_number}) to {$detainee->station->name}",
            null,
            $detainee->toArray()
        );

        return redirect()->route('detainees.show', $detainee)
            ->with('success', "Detainee {$detainee->full_name} admitted successfully with Prison No. {$detainee->prison_number}.");
    }

    public function show(Detainee $detainee): View
    {
        $detainee->load([
            'station',
            'courtCases',
            'courtAppearances.courtCase',
            'transfers.fromStation',
            'transfers.toStation',
            'releaseRecord.courtCase',
            'creator'
        ]);

        $availableCases = CourtCase::whereNotIn('case_status', ['Concluded', 'Dismissed'])
            ->whereNotIn('id', $detainee->courtCases->pluck('id'))
            ->get();

        $stations = Station::where('id', '!=', $detainee->station_id)->get();

        return view('detainees.show', compact('detainee', 'availableCases', 'stations'));
    }

    public function edit(Detainee $detainee): View
    {
        $stations = Station::all();

        return view('detainees.edit', compact('detainee', 'stations'));
    }

    public function update(Request $request, Detainee $detainee): RedirectResponse
    {
        $validated = $request->validate([
            'national_id_nin' => ['nullable', 'string', 'max:30'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'other_names' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:Male,Female'],
            'date_of_birth' => ['nullable', 'date'],
            'nationality' => ['required', 'string', 'max:50'],
            'district_of_origin' => ['nullable', 'string', 'max:100'],
            'next_of_kin_name' => ['nullable', 'string', 'max:150'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:30'],
            'cell_block' => ['nullable', 'string', 'max:50'],
            'custody_status' => ['required', 'in:Remand,Convicted,Transferred,Discharged'],
            'special_category' => ['nullable', 'string', 'max:100'],
            'health_notes' => ['nullable', 'string'],
        ]);

        $oldValues = $detainee->toArray();
        $detainee->update($validated);

        AuditLog::log(
            'UPDATE',
            'Detainees',
            $detainee->id,
            "Updated particulars for detainee {$detainee->full_name} ({$detainee->prison_number})",
            $oldValues,
            $detainee->toArray()
        );

        return redirect()->route('detainees.show', $detainee)
            ->with('success', 'Detainee records updated successfully.');
    }

    public function attachCase(Request $request, Detainee $detainee): RedirectResponse
    {
        $validated = $request->validate([
            'court_case_id' => ['required', 'exists:court_cases,id'],
            'plea' => ['required', 'string', 'max:50'],
            'remand_warrant_number' => ['nullable', 'string', 'max:100'],
            'remand_date' => ['required', 'date'],
        ]);

        $detainee->courtCases()->syncWithoutDetaching([
            $validated['court_case_id'] => [
                'plea' => $validated['plea'],
                'remand_warrant_number' => $validated['remand_warrant_number'] ?? null,
                'remand_date' => $validated['remand_date'],
            ]
        ]);

        AuditLog::log(
            'ATTACH_CASE',
            'Detainees',
            $detainee->id,
            "Linked court case ID {$validated['court_case_id']} to detainee {$detainee->full_name}"
        );

        return back()->with('success', 'Court case successfully linked to detainee docket.');
    }
}
