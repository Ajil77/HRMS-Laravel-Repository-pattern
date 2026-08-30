<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationRefresh extends Component
{
    public $notifications;

    public function mount()
    {
        $this->loadNotification();
    }

    public function loadNotification()
    {
        if (Auth::check()) {
            $this->notifications = Auth::user()
                ->unreadNotifications()
                ->latest()
                ->take(5)
                ->get();
        } else {
            $this->notifications = collect();
        }
    }

    public function render()
    {
        return view('components.notification-refresh');
    }
}
