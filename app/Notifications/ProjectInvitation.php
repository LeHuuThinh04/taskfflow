<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\DuAn; 
use App\Models\NguoiDung; 

class ProjectInvitation extends Notification
{
    use Queueable;

    protected $project;

    public function __construct(DuAn $project)
    {
        $this->project = $project;
    }

    // Thiết lập kênh gửi (Web Notification và Email)
    public function via(object $notifiable): array
    {
        // Kiểm tra xem user có trường email không
        if ($notifiable instanceof NguoiDung) {
            return ['database', 'mail']; 
        }
        return ['database'];
    }

    // Nội dung Email
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Bạn đã được mời vào dự án: ' . $this->project->ten_du_an)
            ->greeting('Xin chào ' . $notifiable->ten . ',')
            ->line('Bạn đã được mời làm thành viên trong dự án: ' . $this->project->ten_du_an . '.')
            ->action('Xem dự án', url(route('projects.show', $this->project->id)))
            ->line('Cảm ơn bạn đã sử dụng TaskFlow!');
    }

    // Nội dung Web Notification (lưu vào database)
    public function toDatabase(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'project_name' => $this->project->ten_du_an,
            'message' => 'Bạn được mời vào dự án ' . $this->project->ten_du_an,
        ];
    }
}