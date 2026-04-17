<?php

namespace App\Http\Controllers;

use App\Models\TinNhanCongViec;
use App\Models\CongViec;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_cong_viec' => 'required|exists:cong_viec,id',
            'noi_dung' => 'required|string',
        ]);

        $task = CongViec::findOrFail($validated['id_cong_viec']);
        Gate::authorize('view', $task);

        TinNhanCongViec::create([
            'id_cong_viec' => $validated['id_cong_viec'],
            'id_nguoi_gui' => Auth::id(),
            'noi_dung' => $validated['noi_dung'],
        ]);

        return back()->with('active_tab', 'chat');
    }
}