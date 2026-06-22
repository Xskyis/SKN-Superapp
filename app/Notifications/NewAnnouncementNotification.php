<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewAnnouncementNotification extends Notification
{
    use Queueable;

    protected $announcementTitle;
    protected $announcementId;

    public function __construct($announcementTitle, $announcementId)
    {
        $this->announcementTitle = $announcementTitle;
        $this->announcementId = $announcementId;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pengumuman Baru',
            'message' => $this->announcementTitle,
            'url' => '/employee/dashboard', // Pegawai sees announcements on dashboard
            'icon' => 'megaphone',
            'type' => 'announcement'
        ];
    }
}
