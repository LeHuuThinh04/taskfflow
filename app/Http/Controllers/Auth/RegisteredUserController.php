<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\NguoiDung; // THÊM DÒNG NÀY
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
        'ten' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:nguoi_dung'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    $user = NguoiDung::create([
        'ten' => $request->ten,
        'email' => $request->email,
        'mat_khau' => Hash::make($request->password),
    ]);

    event(new Registered($user));

    // XÓA: Auth::login($user); // Không tự động đăng nhập nữa

    // THAY ĐỔI: Chuyển hướng người dùng về trang Login với thông báo thành công
    return redirect()->route('login')->with('status', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }
}