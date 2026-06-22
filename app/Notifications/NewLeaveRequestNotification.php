<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLeaveRequestNotification extends Notification
{
    use Queueable;

    protected $employeeName;
    protected $leaveType;
    protected $requestId;

    public function __construct($employeeName, $leaveType, $requestId)
    {
        $this->employeeName = $employeeName;
        $this->leaveType = $leaveType;
        $this->requestId = $requestId;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pengajuan ' . ucfirst($this->leaveType) . ' Baru',
            'message' => $this->employeeName . ' telah mengajukan ' . $this->leaveType . '. Memerlukan verifikasi Anda.',
            'url' => '/hrd/verifikasi-pengajuan',
            'icon' => 'file-text',
            'type' => 'leave_request'
        ];
    }
}
