@extends('admin.master_layout')
@section('title', 'Notifications')

@section('content')

<div class="page-content">
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Notification List</li>
        </ol>
    </nav>

    <div class="container">
    <h4 class="mb-4">📩 Notifikasi</h4>

    @if ($notifications->count() > 0)
        <div class="list-group">
            @foreach ($notifications as $notification)
                <a href="{{ $notification->data['url'] ?? '#' }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center 
                          {{ $notification->read_at ? '' : 'list-group-item-primary' }}">
                    
                    <div>
                        <strong>{{ $notification->data['title'] ?? 'Notifikasi' }}</strong><br>
                        <small>{{ $notification->data['message'] ?? '' }}</small>
                    </div>

                    <span class="text-muted small">
                        {{ $notification->created_at->diffForHumans() }}
                    </span>
                </a>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $notifications->links() }}
        </div>
    @else
        <div class="alert alert-info">
            Belum ada notifikasi.
        </div>
    @endif
</div>
</div>

@endsection