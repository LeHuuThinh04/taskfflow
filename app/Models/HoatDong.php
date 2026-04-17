<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoatDong extends Model
{
    protected $table = 'nhat_ky_hoat_dong';

    protected $fillable = [
        'id_nguoi_dung',
        'hanh_dong',
        'doi_tuong_id',
        'doi_tuong_type',
        'chi_tiet',
    ];

    protected $casts = [
        'chi_tiet' => 'array',
    ];

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'id_nguoi_dung');
    }

    public function doiTuong()
    {
        return $this->morphTo('doi_tuong');
    }
}