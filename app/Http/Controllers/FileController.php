<?php

namespace App\Http\Controllers;

use App\Models\TepDinhKem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class FileController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|max:10240',
            'tep_dinh_kem_cho_type' => 'required|string',
            'tep_dinh_kem_cho_id' => 'required|integer',
        ]);

        $file = $request->file('file');
        $path = $file->store('attachments', 'public');

        TepDinhKem::create([
            'id_nguoi_tai_len' => Auth::id(),
            'ten_goc' => $file->getClientOriginalName(),
            'duong_dan_luu_tru' => $path,
            'kieu_tep' => $file->getMimeType(),
            'kich_thuoc' => $file->getSize(),
            'tep_dinh_kem_cho_type' => $validated['tep_dinh_kem_cho_type'],
            'tep_dinh_kem_cho_id' => $validated['tep_dinh_kem_cho_id'],
        ]);

        return back()->with('success', 'File đã được tải lên');
    }

    public function destroy($id)
    {
        $file = TepDinhKem::findOrFail($id);

        if ($file->id_nguoi_tai_len !== Auth::id()) {
            abort(403);
        }

        Storage::disk('public')->delete($file->duong_dan_luu_tru);
        $file->delete();

        return back()->with('success', 'File đã được xóa');
    }

    public function download($id)
    {
        $file = TepDinhKem::findOrFail($id);
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        return $disk->download($file->duong_dan_luu_tru, $file->ten_goc);
    }
}