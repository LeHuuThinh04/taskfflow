<?php

namespace App\Http\Controllers;

use App\Models\GhiChu;
use App\Models\DuAn;
use App\Models\CongViec;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\NguoiDung;

class NoteController extends Controller
{
    public function index()
    {
        
        $user = Auth::user();

        $notes = GhiChu::where('id_nguoi_dung', $user->id)
            ->with(['duAn', 'congViec', 'tepDinhKem'])
            ->latest()
            ->get();

        $projects = $user->duAnThamGia;
        $tasks = CongViec::where('id_nguoi_thuc_hien', $user->id)->get();

        $isDemoMode = !Auth::check();

        // Đã thêm 'user' vào compact để sửa lỗi undefined variable
        return view('notes.index', compact('notes', 'projects', 'tasks', 'isDemoMode', 'user'));
    }

    // --- ĐÂY LÀ HÀM BẠN ĐANG THIẾU ---
    public function store(Request $request)
    {
        // 1. Validate dữ liệu gửi lên
        $validated = $request->validate([
            'tieu_de' => 'required|string|max:255',
            'noi_dung' => 'nullable|string',
            'id_du_an_lien_ket' => 'nullable|exists:du_an,id',
            'id_cong_viec_lien_ket' => 'nullable|exists:cong_viec,id',
        ]);

        // 2. Gán ID người tạo là người đang đăng nhập
        $validated['id_nguoi_dung'] = Auth::id();

        // 3. Tạo ghi chú mới
        GhiChu::create($validated);

        // 4. Quay lại trang cũ và thông báo thành công
        return back()->with('success', 'Ghi chú đã được tạo thành công');
    }
    // ---------------------------------

    public function update(Request $request, $id)
    {
        $note = GhiChu::findOrFail($id);
        
        if ($note->id_nguoi_dung !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'tieu_de' => 'required|string|max:255',
            'noi_dung' => 'nullable|string',
            'id_du_an_lien_ket' => 'nullable|exists:du_an,id',
            'id_cong_viec_lien_ket' => 'nullable|exists:cong_viec,id',
        ]);

        $note->update($validated);

        return back()->with('success', 'Ghi chú đã được cập nhật');
    }

    public function destroy($id)
    {
        $note = GhiChu::findOrFail($id);
        
        if ($note->id_nguoi_dung !== Auth::id()) {
            abort(403);
        }

        $note->delete();

        return back()->with('success', 'Ghi chú đã được xóa');
    }
}