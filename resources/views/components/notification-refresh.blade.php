<div class="noti-content" wire:poll.5s="loadNotification">
    <div class="d-flex flex-column">
        <div class="border-bottom mb-3 pb-3">   
            @forelse($notifications as $notification)
                <div class="d-flex mb-3 align-items-center"> 
                    <span class="avatar avatar-lg me-2 flex-shrink-0">
                        <img src="{{ asset('assets/img/logo.svg') }}" alt="Profile">
                    </span>
                
                    <div class="flex-grow-1 clickit" 
                        data-id="{{ $notification->id }}" 
                        data-redirect="{{ $notification->data['redirect_to'] ?? '#' }}">
                        <h6>{{ $notification->data['title'] ?? 'System Notification' }}</h6>
                        <p>{!! $notification->data['message'] ?? '' !!}</p> 
                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            @empty
                <p class="text-center py-3 text-muted">No notifications found.</p>     
            @endforelse    
        </div>
    </div>
</div>
