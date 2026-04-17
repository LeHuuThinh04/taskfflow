<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\NguoiDung;
use App\Models\DuAn;
use App\Models\CongViec;
use App\Models\Nhan;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo Demo User
        $demoUser = NguoiDung::firstOrCreate(
            ['email' => 'demo@taskflow.app'],
            [
                'ten' => 'Demo User',
                'mat_khau' => Hash::make('demo123456'),
                'duong_dan_avatar' => 'https://ui-avatars.com/api/?name=Demo+User&background=6366f1&color=fff',
            ]
        );

        // Tạo Demo Project
        $project = DuAn::firstOrCreate(
            ['ten_du_an' => 'Demo Project'],
            [
                'mo_ta' => 'Dự án mẫu để demo TaskFlow',
                'id_chu_so_huu' => $demoUser->id,
            ]
        );

        // Thêm demo user vào project
        $project->thanhVien()->syncWithoutDetaching([$demoUser->id]);

        // Tạo Tags
        $tag1 = Nhan::firstOrCreate(['ten_nhan' => 'Demo'], ['mau_sac' => '#3b82f6']);

        // Tạo Task mẫu
        $task = CongViec::firstOrCreate(
            ['ten_cong_viec' => 'Task mẫu'],
            [
                'id_du_an' => $project->id,
                'id_nguoi_thuc_hien' => $demoUser->id,
                'mo_ta' => 'Đây là task mẫu',
                'trang_thai' => 'Cần làm',
                'ngay_het_han' => Carbon::now()->addDays(3),
            ]
        );

        $task->nhan()->syncWithoutDetaching([$tag1->id]);

        echo "✅ Demo user created: demo@taskflow.app\n";
    }
}