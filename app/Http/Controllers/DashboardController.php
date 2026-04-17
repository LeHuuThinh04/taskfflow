<?php

namespace App\Http\Controllers;

use App\Models\CongViec;
use App\Models\NguoiDung;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user(); 
    
    $projects = $user->duAnThamGia() 
        ->with(['chuSoHuu', 'thanhVien', 'congViec'])
        ->get() // Lệnh get() này hợp lệ
        ->map(function ($project) {
            // Đảm bảo $user tồn tại trước khi gọi getTienDo (đã fix ở bước này)
            $project->tien_do = $project->getTienDo();
            $project->so_thanh_vien = $project->thanhVien()->count();
            return $project;
        });

    $today = Carbon::today();
    $userTasks = CongViec::where('id_nguoi_thuc_hien', $user->id)
        ->where('trang_thai', '!=', 'Hoàn thành')
        ->get();

    $overdueTasks = $userTasks->filter(function ($task) use ($today) {
        return $task->ngay_het_han && $task->ngay_het_han->lt($today);
    })->count();

    $upcomingTasks = $userTasks->filter(function ($task) use ($today) {
        return $task->ngay_het_han && 
               $task->ngay_het_han->gte($today) && 
               $task->ngay_het_han->lte($today->copy()->addDays(7));
    })->count();

    $totalActiveTasks = $userTasks->count();

    return view('dashboard', compact('projects', 'overdueTasks', 'upcomingTasks', 'totalActiveTasks', 'user'));
}
}