<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Detainee;
use App\Models\Notification;
use App\Models\Station;
use App\Models\Transfer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TransferController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transfer::with(['detainee', 'fromStation', 'toStation', 'creator']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $transfers = $query->orderBy('transfer_date', 'desc')->paginate(15);
        $stations = Station::all();
        $detainees = Detainee::whereIn('custody_status', ['Remand', 'Convicted'])->get();

        return view('transfers.index', compact('transfers', 'stations', 'detainees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'detainee_id' => ['required', 'exists:detainees,id'],
            'from_station_id' => ['required', 'exists:stations,id'],
            'to_station_id' => ['required', 'exists:stations,id', 'different:from_station_id'],
            'transfer_date' => ['required', 'date'],
            'transfer_reason' => ['required', 'string', 'max:255'],
            'authorized_by' => ['required', 'string', 'max:150'],
            'escort_officer_name' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['status'] = 'Pending Approval';
        $validated['created_by'] = Auth::id();

        $transfer = Transfer::create($validated);
        $detainee = Detainee::find($validated['detainee_id']);
        $toStation = Station::find($validated['to_station_id']);

        Notification::create([
            'target_role' => 'admin',
            'title' => "Inter-Station Transfer Requested: {$detainee->prison_number}",
            'message' => "Transfer requested for {$detainee->full_name} to {$toStation->name}. Reason: {$validated['transfer_reason']}.",
            'category' => 'transfer',
            'priority' => 'warning',
            'link_url' => route('transfers.index'),
            'is_read' => false,
        ]);

        AuditLog::log(
            'TRANSFER_REQUEST',
            'Transfers',
            $transfer->id,
            "Requested transfer of {$detainee->full_name} from station ID {$validated['from_station_id']} to station ID {$validated['to_station_id']}"
        );

        return redirect()->route('transfers.index')
            ->with('success', "Transfer request for {$detainee->full_name} recorded successfully.");
    }

    public function updateStatus(Request $request, Transfer $transfer): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Pending Approval,In Transit,Completed,Cancelled'],
        ]);

        $transfer->update(['status' => $validated['status']]);

        // If transfer is marked Completed, update detainee station
        if ($validated['status'] === 'Completed') {
            $detainee = $transfer->detainee;
            $detainee->station_id = $transfer->to_station_id;
            $detainee->save();
        }

        AuditLog::log(
            'TRANSFER_STATUS',
            'Transfers',
            $transfer->id,
            "Updated transfer status of {$transfer->detainee->full_name} to '{$validated['status']}'"
        );

        return back()->with('success', "Transfer status updated to '{$validated['status']}'.");
    }
}
