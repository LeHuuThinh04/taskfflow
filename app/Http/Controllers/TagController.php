<?php

namespace App\Http\Controllers;

use App\Models\Nhan;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten_nhan' => 'required|string|max:255',
            'mau_sac' => 'required|string|regex:/^#[a-fA-F0-9]{6}$/',
        ]);

        Nhan::create($validated);

        return back()->with('success', 'Nhãn đã được tạo')->with('active_tab', 'settings');
    }

    public function destroy($id)
    {
        $tag = Nhan::findOrFail($id);
        $tag->delete();

        return back()->with('success', 'Nhãn đã được xóa')->with('active_tab', 'settings');
    }
}
