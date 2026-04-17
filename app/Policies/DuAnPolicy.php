<?php

namespace App\Policies;

use App\Models\DuAn;
use App\Models\NguoiDung;

class DuAnPolicy
{
    public function view(NguoiDung $user, DuAn $duAn)
    {
        return $duAn->id_chu_so_huu === $user->id || 
               $duAn->thanhVien->contains($user->id);
    }

    public function update(NguoiDung $user, DuAn $duAn)
    {
        return $duAn->id_chu_so_huu === $user->id;
    }

    public function delete(NguoiDung $user, DuAn $duAn)
    {
        return $duAn->id_chu_so_huu === $user->id;
    }
}