<?php

namespace Aura\Notifications\Livewire;

use Aura\Notifications\Services\NotificationService;
use Aura\Notifications\Services\SystemUpdateService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class NotificationsPanel extends Component
{
    use WithPagination;

    public bool $open = false;

    public string $activeTab = 'notifications'; // 'notifications' or 'updates'

    public string $filter = 'unread'; // 'unread', 'read', 'all'

    #[On('openSlideOver')]
    public function handleSlideOver($key): void
    {
        if ($key === 'notifications') {
            $this->open = true;
        }
    }

    #[On('toggleSlideOver')]
    public function handleToggleSlideOver($key): void
    {
        if ($key === 'notifications') {
            $this->open = ! $this->open;
        }
    }

    public function activate($params = []): void
    {
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->filter = 'unread';
        $this->resetPage();
    }

    public function switchFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->resetPage();
    }

    #[Computed]
    public function notifications()
    {
        if (! auth()->check()) {
            return collect();
        }

        $service = app(NotificationService::class);

        return $service->getUserNotifications(auth()->user(), $this->filter);
    }

    #[Computed]
    public function unreadCount(): int
    {
        if (! auth()->check()) {
            return 0;
        }

        return app(NotificationService::class)->getUnreadCount(auth()->user());
    }

    #[Computed]
    public function systemUpdates()
    {
        if (! auth()->check()) {
            return collect();
        }

        $service = app(SystemUpdateService::class);

        if ($this->filter === 'unread') {
            return $service->getUnreadUpdates(auth()->id());
        }

        return $service->getAllUpdates(auth()->id());
    }

    #[Computed]
    public function unreadUpdatesCount(): int
    {
        if (! auth()->check()) {
            return 0;
        }

        return app(SystemUpdateService::class)->getUnreadCount(auth()->id());
    }

    public function markNotificationAsRead(string $notificationId): void
    {
        if (! auth()->check()) {
            return;
        }

        $notification = auth()->user()->notifications()->find($notificationId);

        if ($notification) {
            $notification->markAsRead();
        }
    }

    public function markAllNotificationsAsRead(): void
    {
        if (! auth()->check()) {
            return;
        }

        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
    }

    public function markSystemUpdateAsRead(int $updateId): void
    {
        if (! auth()->check()) {
            return;
        }

        $service = app(SystemUpdateService::class);
        $update = \Aura\Notifications\Models\SystemUpdate::find($updateId);

        if ($update) {
            $service->markAsRead($update, auth()->id());
        }
    }

    #[On('notificationReceived')]
    public function refresh(): void
    {
        // Triggers re-render
    }

    public function render()
    {
        return view('aura-notifications::livewire.notifications-panel');
    }
}
