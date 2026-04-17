<?php

namespace App\Http\Controllers;

use App\Models\CongViec;
use App\Models\NguoiDung;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class MyTasksController extends Controller
{
    public function index()
    {            
        $user = Auth::user();

        $today = Carbon::today();
        $allTasks = CongViec::where('id_nguoi_thuc_hien', $user->id)
            ->with(['duAn', 'nhan'])
            ->get();

        $overdueTasks = $allTasks->filter(function ($task) use ($today) {
            return $task->ngay_het_han && 
                   $task->ngay_het_han->lt($today) && 
                   $task->trang_thai !== 'Hoàn thành';
        });

        $todayTasks = $allTasks->filter(function ($task) use ($today) {
            return $task->ngay_het_han && 
                   $task->ngay_het_han->eq($today) && 
                   $task->trang_thai !== 'Hoàn thành';
        });

        $upcomingTasks = $allTasks->filter(function ($task) use ($today) {
            return $task->ngay_het_han && 
                   $task->ngay_het_han->gt($today) && 
                   $task->trang_thai !== 'Hoàn thành';
        })->sortBy('ngay_het_han');

        $isDemoMode = !Auth::check();

        return view('my-tasks', compact('overdueTasks', 'todayTasks', 'upcomingTasks', 'isDemoMode'));
    }
}