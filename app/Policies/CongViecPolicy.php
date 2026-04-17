<?php

namespace App\Policies;

use App\Models\CongViec;
use App\Models\NguoiDung;

class CongViecPolicy
{
    public function view(NguoiDung $user, CongViec $congViec)
    {
        return $congViec->duAn->thanhVien->contains($user->id);
    }

    public function update(NguoiDung $user, CongViec $congViec)
    {
        return $congViec->id_nguoi_thuc_hien === $user->id ||
               $congViec->duAn->id_chu_so_huu === $user->id;
    }

    public function delete(NguoiDung $user, CongViec $congViec)
    {
        return $congViec->duAn->id_chu_so_huu === $user->id;
    }
}