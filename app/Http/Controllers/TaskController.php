<?php

namespace App\Http\Controllers;

use App\Models\CongViec;
use App\Models\HoatDong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function show($id)
    {
        $task = CongViec::with([
            'duAn', 
            'nguoiThucHien', 
            'nhan', 
            'tepDinhKem.nguoiTaiLen',
            'tinNhan.nguoiGui'
        ])->findOrFail($id);

        return view('tasks.show', compact('task'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->la_admin) {
            abort(403, 'Chỉ quản trị viên mới được tạo công việc.');
        }
        $validated = $request->validate([
            'id_du_an' => 'required|exists:du_an,id',
            'ten_cong_viec' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'id_nguoi_thuc_hien' => 'nullable|exists:nguoi_dung,id',
            'ngay_het_han' => 'nullable|date',
            'trang_thai' => 'required|in:Cần làm,Đang làm,Hoàn thành',
        ]);

        $task = CongViec::create($validated);

        HoatDong::create([
            'id_nguoi_dung' => Auth::id(),
            'hanh_dong' => 'tạo công việc',
            'doi_tuong_id' => $task->id,
            'doi_tuong_type' => CongViec::class,
            'chi_tiet' => json_encode(['ten_cong_viec' => $task->ten_cong_viec]),
        ]);

        return redirect()->route('projects.show', $task->id_du_an);
    }

    public function update(Request $request, $id)
    {
        $task = CongViec::findOrFail($id);
        if (!Auth::user()->la_admin) {
            abort(403, 'Bạn không có quyền xóa công việc này.');
        }
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'ten_cong_viec' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'id_nguoi_thuc_hien' => 'nullable|exists:nguoi_dung,id',
            'ngay_het_han' => 'nullable|date',
            'trang_thai' => 'required|in:Cần làm,Đang làm,Hoàn thành',
        ]);

        $oldStatus = $task->trang_thai;
        $task->update($validated);

        if ($oldStatus !== $task->trang_thai) {
            HoatDong::create([
                'id_nguoi_dung' => Auth::id(),
                'hanh_dong' => 'cập nhật trạng thái',
                'doi_tuong_id' => $task->id,
                'doi_tuong_type' => CongViec::class,
                'chi_tiet' => json_encode([
                    'trang_thai_cu' => $oldStatus,
                    'trang_thai_moi' => $task->trang_thai,
                ]),
            ]);
        }

        if ($request->has('tags')) {
            $task->nhan()->sync($request->tags);
        }

        return back()->with('success', 'Cập nhật thành công');
    }

    public function destroy($id)
    {
        $task = CongViec::findOrFail($id);
        if (!Auth::user()->la_admin) {
            abort(403, 'Bạn không có quyền xóa công việc này.');
        }
        Gate::authorize('delete', $task);

        $projectId = $task->id_du_an;
        $task->delete();

        return redirect()->route('projects.show', $projectId);
    }
}