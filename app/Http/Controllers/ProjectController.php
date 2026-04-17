<?php

namespace App\Http\Controllers;

use App\Models\DuAn;
use App\Models\CongViec;
use App\Models\Nhan;
use App\Models\HoatDong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use App\Models\NguoiDung;
use App\Notifications\ProjectInvitation;

class ProjectController extends Controller
{
    public function show($id)
    {
        $project = DuAn::with([
            'chuSoHuu', 
            'thanhVien', 
            'congViec.nguoiThucHien',
            'congViec.nhan',
            'congViec.tepDinhKem'
        ])->findOrFail($id);

        $activities = HoatDong::where(function($query) use ($id, $project) {
                $query->where('doi_tuong_type', DuAn::class)
                      ->where('doi_tuong_id', $id);
            })
            ->orWhere(function($query) use ($project) {
                $query->whereIn('doi_tuong_id', $project->congViec->pluck('id'))
                      ->where('doi_tuong_type', CongViec::class);
            })
            ->with('nguoiDung')
            ->latest()
            ->take(50)
            ->get();

        $allTags = Nhan::all();

        $tasksByStatus = [
            'Cần làm' => $project->congViec->where('trang_thai', 'Cần làm'),
            'Đang làm' => $project->congViec->where('trang_thai', 'Đang làm'),
            'Hoàn thành' => $project->congViec->where('trang_thai', 'Hoàn thành'),
        ];

        $isDemoMode = !Auth::check();

        return view('projects.show', compact('project', 'activities', 'allTags', 'tasksByStatus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten_du_an' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
        ]);

        $project = DuAn::create([
            'ten_du_an' => $validated['ten_du_an'],
            'mo_ta' => $validated['mo_ta'],
            'id_chu_so_huu' => Auth::id(),
        ]);

        $project->thanhVien()->attach(Auth::id());

        HoatDong::create([
            'id_nguoi_dung' => Auth::id(),
            'hanh_dong' => 'tạo dự án',
            'doi_tuong_id' => $project->id,
            'doi_tuong_type' => DuAn::class,
        ]);

        return redirect()->route('projects.show', $project->id);
    }

    public function destroy($id)
    {
        $project = DuAn::findOrFail($id);
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()->route('dashboard')->with('success', 'Dự án đã được xóa');
    }

    public function addMember(Request $request, $id)
    {
        $project = DuAn::findOrFail($id);
        // BẠN NÊN THÊM GATE/POLICY CHECK Ở ĐÂY: Gate::authorize('update', $project);

        $validated = $request->validate([
            'member_email' => 'required|email|exists:nguoi_dung,email',
        ]);

        $member = NguoiDung::where('email', $validated['member_email'])->first();

        // 1. Gắn thành viên vào dự án (nếu chưa có)
        $project->thanhVien()->syncWithoutDetaching([$member->id]);

        // 2. Gửi thông báo
        $member->notify(new ProjectInvitation($project));

        return back()->with('success', 'Đã mời thành viên ' . $member->ten . ' vào dự án.');
    }
}