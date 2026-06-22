<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestStatusNotification extends Notification
{
    use Queueable;

    protected $status;
    protected $leaveType;

    public function __construct($status, $leaveType)
    {
        $this->status = $status;
        $this->leaveType = $leaveType;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $statusText = $this->status === 'approved' ? 'Disetujui' : 'Ditolak';
        $icon = $this->status === 'approved' ? 'check-circle' : 'x-circle';
        
        return [
            'title' => 'Pengajuan ' . ucfirst($this->leaveType) . ' ' . $statusText,
            'message' => 'Pengajuan ' . $this->leaveType . ' Anda telah ' . strtolower($statusText) . ' oleh HRD.',
            'url' => '/employee/pengajuan',
            'icon' => $icon,
            'type' => 'leave_status'
        ];
    }
}
