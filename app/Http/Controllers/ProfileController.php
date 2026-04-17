<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        // 1. Xử lý Upload Avatar
        if ($request->hasFile('duong_dan_avatar')) {
            // Validate ảnh
            $request->validate([
                'duong_dan_avatar' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
            ]);

            // Xóa ảnh cũ nếu không phải link avatar mặc định (ui-avatars)
            if ($user->duong_dan_avatar && !str_contains($user->duong_dan_avatar, 'ui-avatars.com')) {
                // Logic xóa file cũ trong storage (nếu cần)
                // Storage::disk('public')->delete($user->duong_dan_avatar); 
            }

            // Lưu ảnh mới vào folder 'avatars' trong storage/app/public
            $path = $request->file('duong_dan_avatar')->store('avatars', 'public');
            
            // Cập nhật đường dẫn vào model (thêm /storage/ để truy cập được từ web)
            $user->duong_dan_avatar = '/storage/' . $path;
        }

        // 2. Cập nhật thông tin khác
        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
}
