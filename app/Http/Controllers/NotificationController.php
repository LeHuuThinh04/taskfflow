<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Đánh dấu 1 thông báo là đã đọc và chuyển hướng
    public function markAsReadAndRedirect($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        
        // Đánh dấu đã đọc
        $notification->markAsRead();

        // Lấy thông tin dự án từ dữ liệu thông báo
        $projectId = $notification->data['project_id'] ?? null;

        // Chuyển hướng đến trang chi tiết dự án
        if ($projectId) {
            return redirect()->route('projects.show', $projectId);
        }

        return back();
    }

    // Đánh dấu tất cả là đã đọc
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back();
    }
}