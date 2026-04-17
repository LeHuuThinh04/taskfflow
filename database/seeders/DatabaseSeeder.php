<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\NguoiDung;
use App\Models\DuAn;
use App\Models\CongViec;
use App\Models\Nhan;
use App\Models\GhiChu;
use App\Models\HoatDong;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. TẠO HOẶC CẬP NHẬT ADMIN USER
        $adminUser = NguoiDung::updateOrCreate(
            ['email' => 'admin@taskflow.app'],
            [
                'ten' => 'Admin User',
                'mat_khau' => Hash::make('password'), 
                'la_admin' => true,
                'duong_dan_avatar' => 'https://ui-avatars.com/api/?name=Admin+User&background=4f46e5&color=fff',
            ]
        );

        // 2. TẠO HOẶC CẬP NHẬT DEMO USER (User thường)
        $demoUser = NguoiDung::updateOrCreate(
            ['email' => 'demo@taskflow.app'],
            [
                'ten' => 'Demo User',
                'mat_khau' => Hash::make('demo123456'),
                'la_admin' => false,
                'duong_dan_avatar' => 'https://ui-avatars.com/api/?name=Demo+User&background=6366f1&color=fff',
            ]
        );

        // 3. TẠO 2 NGƯỜI DÙNG MẪU KHÁC (User thường)
        $user2 = NguoiDung::firstOrCreate(
            ['email' => 'sarah@taskflow.app'],
            [
                'ten' => 'Sarah Johnson',
                'mat_khau' => Hash::make('password'),
                'la_admin' => false,
                'duong_dan_avatar' => 'https://ui-avatars.com/api/?name=Sarah+Johnson&background=ec4899&color=fff',
            ]
        );

        $user3 = NguoiDung::firstOrCreate(
            ['email' => 'mike@taskflow.app'],
            [
                'ten' => 'Mike Chen',
                'mat_khau' => Hash::make('password'),
                'la_admin' => false,
                'duong_dan_avatar' => 'https://ui-avatars.com/api/?name=Mike+Chen&background=10b981&color=fff',
            ]
        );

        // Tạo Tags
        $tags = [
            Nhan::firstOrCreate(['ten_nhan' => 'Khẩn cấp'], ['mau_sac' => '#ef4444']),
            Nhan::firstOrCreate(['ten_nhan' => 'Bug'], ['mau_sac' => '#f97316']),
            Nhan::firstOrCreate(['ten_nhan' => 'Tính năng mới'], ['mau_sac' => '#10b981']),
            Nhan::firstOrCreate(['ten_nhan' => 'UI/UX'], ['mau_sac' => '#8b5cf6']),
        ];

        // Tạo Demo Project 1
        $project1 = DuAn::firstOrCreate(
            ['ten_du_an' => 'Website E-Commerce'],
            [
                'mo_ta' => 'Xây dựng nền tảng thương mại điện tử hoàn chỉnh với giỏ hàng, thanh toán và quản lý đơn hàng.',
                'id_chu_so_huu' => $demoUser->id,
            ]
        );

        $project1->thanhVien()->syncWithoutDetaching([$demoUser->id, $user2->id, $user3->id]);

        // Tasks cho Project 1
        $task1 = CongViec::firstOrCreate(
            ['ten_cong_viec' => 'Thiết kế giao diện trang chủ'],
            [
                'id_du_an' => $project1->id,
                'id_nguoi_thuc_hien' => $user2->id,
                'mo_ta' => 'Tạo mockup và prototype cho trang chủ với Figma',
                'trang_thai' => 'Hoàn thành',
                'ngay_het_han' => Carbon::now()->subDays(3),
            ]
        );
        $task1->nhan()->syncWithoutDetaching([$tags[3]->id]);

        $task2 = CongViec::firstOrCreate(
            ['ten_cong_viec' => 'Phát triển API sản phẩm'],
            [
                'id_du_an' => $project1->id,
                'id_nguoi_thuc_hien' => $user3->id,
                'mo_ta' => 'Xây dựng RESTful API cho quản lý sản phẩm',
                'trang_thai' => 'Đang làm',
                'ngay_het_han' => Carbon::now()->addDays(2),
            ]
        );
        $task2->nhan()->syncWithoutDetaching([$tags[2]->id]);

        $task3 = CongViec::firstOrCreate(
            ['ten_cong_viec' => 'Sửa lỗi giỏ hàng'],
            [
                'id_du_an' => $project1->id,
                'id_nguoi_thuc_hien' => $user2->id,
                'mo_ta' => 'Giỏ hàng không cập nhật số lượng khi thêm sản phẩm trùng',
                'trang_thai' => 'Cần làm',
                'ngay_het_han' => Carbon::now()->subDays(1), // Trễ hạn
            ]
        );
        $task3->nhan()->syncWithoutDetaching([$tags[0]->id, $tags[1]->id]);

        // Tạo Demo Project 2
        $project2 = DuAn::firstOrCreate(
            ['ten_du_an' => 'Mobile App iOS'],
            [
                'mo_ta' => 'Ứng dụng di động quản lý tài chính cá nhân với AI recommendations.',
                'id_chu_so_huu' => $demoUser->id,
            ]
        );

        $project2->thanhVien()->syncWithoutDetaching([$demoUser->id, $user3->id]);

        $task4 = CongViec::firstOrCreate(
            ['ten_cong_viec' => 'Tích hợp Face ID'],
            [
                'id_du_an' => $project2->id,
                'id_nguoi_thuc_hien' => $user3->id,
                'mo_ta' => 'Implement Face ID authentication cho app',
                'trang_thai' => 'Đang làm',
                'ngay_het_han' => Carbon::now()->addDays(5),
            ]
        );
        $task4->nhan()->syncWithoutDetaching([$tags[2]->id]);

        // Tạo Activity Logs
        HoatDong::firstOrCreate([
            'id_nguoi_dung' => $demoUser->id,
            'hanh_dong' => 'tạo dự án',
            'doi_tuong_id' => $project1->id,
            'doi_tuong_type' => DuAn::class,
        ]);

        HoatDong::firstOrCreate([
            'id_nguoi_dung' => $user2->id,
            'hanh_dong' => 'hoàn thành công việc',
            'doi_tuong_id' => $task1->id,
            'doi_tuong_type' => CongViec::class,
        ]);

        // Tạo Demo Notes
        GhiChu::firstOrCreate(
            ['tieu_de' => 'Ý tưởng: Dark Mode'],
            [
                'id_nguoi_dung' => $demoUser->id,
                'noi_dung' => 'Thêm tính năng dark mode cho toàn bộ ứng dụng. Người dùng có thể toggle trong settings.',
                'id_du_an_lien_ket' => $project1->id,
            ]
        );

        GhiChu::firstOrCreate(
            ['tieu_de' => 'Meeting Notes - Sprint Planning'],
            [
                'id_nguoi_dung' => $demoUser->id,
                'noi_dung' => "- Sprint duration: 2 weeks\n- Focus: User authentication\n- Team capacity: 40 hours",
                'id_du_an_lien_ket' => $project2->id,
            ]
        );
    }
}
