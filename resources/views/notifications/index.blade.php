@extends('layouts.app')

@section('title', 'Notifications Center')
@section('header_title', 'System Notifications & Remand Alerts')
@section('header_subtitle', 'Automated reminders for court appearances, constitutional remand limits, and transfers')

@section('content')

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
        <span class="badge badge-neutral" style="font-size: 13px; padding: 6px 12px;">
            Total Notifications: {{ $notifications->total() }}
        </span>

        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">
                Mark All as Read
            </button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Notification Feed</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            @forelse($notifications as $n)
                <div style="padding: 18px 24px; border-bottom: 1px solid #e2e8f0; background: {{ $n->is_read ? '#ffffff' : '#f8fafc' }}; display: flex; align-items: flex-start; justify-content: space-between; gap: 16px;">
                    <div style="display: flex; gap: 14px; align-items: flex-start;">
                        <div class="stat-icon {{ $n->priority === 'critical' ? 'red' : ($n->priority === 'warning' ? 'amber' : 'blue') }}" style="width: 36px; height: 36px; border-radius: 50%;">
                            <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                                <strong style="font-size: 14.5px; color: #0f172a;">{{ $n->title }}</strong>
                                @if(!$n->is_read)
                                    <span class="badge badge-warning" style="font-size: 10px;">Unread</span>
                                @endif
                                <span class="badge badge-neutral" style="font-size: 10.5px;">{{ $n->category }}</span>
                            </div>
                            <p style="font-size: 13.5px; color: #475569; line-height: 1.4;">
                                {{ $n->message }}
                            </p>
                            <span style="font-size: 11.5px; color: #94a3b8; margin-top: 6px; display: inline-block;">
                                {{ $n->created_at->diffForHumans() }} ({{ $n->created_at->format('d M Y H:i') }})
                            </span>
                        </div>
                    </div>

                    <div style="white-space: nowrap;">
                        @if(!$n->is_read)
                            <form action="{{ route('notifications.read', $n) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-secondary btn-sm">
                                    {{ $n->link_url ? 'View & Acknowledge' : 'Mark as Read' }}
                                </button>
                            </form>
                        @elseif($n->link_url)
                            <a href="{{ $n->link_url }}" class="btn btn-secondary btn-sm">View Item</a>
                        @endif
                    </div>
                </div>
            @empty
                <div style="text-align: center; color: #64748b; padding: 40px;">
                    No notifications in your inbox.
                </div>
            @endforelse
        </div>
        <div style="padding: 16px 20px; border-top: 1px solid #e2e8f0;">
            {{ $notifications->links() }}
        </div>
    </div>

@endsection
