<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TinNhanCongViec extends Model
{
    protected $table = 'tin_nhan_cong_viec';

    protected $fillable = [
        'id_cong_viec',
        'id_nguoi_gui',
        'noi_dung',
    ];

    public function congViec()
    {
        return $this->belongsTo(CongViec::class, 'id_cong_viec');
    }

    public function nguoiGui()
    {
        return $this->belongsTo(NguoiDung::class, 'id_nguoi_gui');
    }
}