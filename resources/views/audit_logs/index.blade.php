@extends('layouts.app')

@section('title', 'System Audit Trail')
@section('header_title', 'System Audit Trail & Security Logs')
@section('header_subtitle', 'Immutable compliance logging per Uganda Data Protection and Privacy Act, 2019')

@section('content')

    <!-- Search & Filter Bar -->
    <div class="filter-bar">
        <form action="{{ route('audit-logs.index') }}" method="GET" class="filter-inputs">
            <input type="text" name="search" class="form-control" style="width: 250px;" placeholder="Search user, description, action..." value="{{ request('search') }}">

            <select name="module" class="form-control" style="width: 170px;">
                <option value="">All Modules</option>
                <option value="Detainees" {{ request('module') === 'Detainees' ? 'selected' : '' }}>Detainees</option>
                <option value="Cases" {{ request('module') === 'Cases' ? 'selected' : '' }}>Court Cases</option>
                <option value="Appearances" {{ request('module') === 'Appearances' ? 'selected' : '' }}>Appearances</option>
                <option value="Transfers" {{ request('module') === 'Transfers' ? 'selected' : '' }}>Transfers</option>
                <option value="Releases" {{ request('module') === 'Releases' ? 'selected' : '' }}>Releases</option>
                <option value="Auth" {{ request('module') === 'Auth' ? 'selected' : '' }}>Authentication</option>
            </select>

            <select name="action" class="form-control" style="width: 150px;">
                <option value="">All Actions</option>
                <option value="LOGIN" {{ request('action') === 'LOGIN' ? 'selected' : '' }}>LOGIN</option>
                <option value="CREATE" {{ request('action') === 'CREATE' ? 'selected' : '' }}>CREATE</option>
                <option value="UPDATE" {{ request('action') === 'UPDATE' ? 'selected' : '' }}>UPDATE</option>
                <option value="DELETE" {{ request('action') === 'DELETE' ? 'selected' : '' }}>DELETE</option>
            </select>

            <button type="submit" class="btn btn-secondary">Filter</button>

            @if(request()->hasAny(['search', 'module', 'action']))
                <a href="{{ route('audit-logs.index') }}" class="btn btn-secondary" style="color: #64748b;">Reset</a>
            @endif
        </form>

        <span class="badge badge-neutral" style="font-size: 13px; padding: 6px 12px;">
            {{ $logs->total() }} Total Audit Events
        </span>
    </div>

    <!-- Audit Logs Table Card -->
    <div class="card">
        <div class="card-header">
            <h3>Audit Log Records</h3>
            <span class="badge badge-neutral">Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }}</span>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 18%;">Timestamp & IP</th>
                        <th style="width: 22%;">Actor & Role</th>
                        <th style="width: 18%;">Action & Module</th>
                        <th style="width: 42%;">Audit Event Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>
                                <div style="font-size: 12px; font-weight: 600; color: #334155;">{{ $log->created_at->format('d M Y, H:i:s') }}</div>
                                <div style="font-size: 10.5px; color: #94a3b8; font-family: monospace;">{{ $log->ip_address }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #0f172a; line-height: 1.2;">{{ $log->user_name }}</div>
                                <span class="badge badge-neutral" style="font-size: 10px; margin-top: 2px;">{{ $log->user_role }}</span>
                            </td>
                            <td>
                                <span class="badge badge-neutral" style="font-family: monospace; font-size: 11px;">{{ $log->action }}</span>
                                <div style="font-size: 11px; color: #4a0e4e; margin-top: 2px; font-weight: 600;">{{ $log->module }}</div>
                            </td>
                            <td style="font-size: 12.5px; color: #334155; line-height: 1.35;">
                                {{ $log->description }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #64748b; padding: 32px;">
                                No audit events recorded.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding: 16px 20px; border-top: 1px solid #e2e8f0;">
            {{ $logs->links() }}
        </div>
    </div>

@endsection
