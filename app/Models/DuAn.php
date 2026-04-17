<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DuAn extends Model
{
    protected $table = 'du_an';

    protected $fillable = [
        'ten_du_an',
        'mo_ta',
        'id_chu_so_huu',
    ];

    public function chuSoHuu()
    {
        return $this->belongsTo(NguoiDung::class, 'id_chu_so_huu');
    }

    public function thanhVien()
    {
        return $this->belongsToMany(NguoiDung::class, 'thanh_vien_du_an', 'id_du_an', 'id_nguoi_dung')
                    ->withTimestamps();
    }

    public function congViec()
    {
        return $this->hasMany(CongViec::class, 'id_du_an');
    }

    public function ghiChu()
    {
        return $this->hasMany(GhiChu::class, 'id_du_an_lien_ket');
    }

    public function hoatDong()
    {
        return $this->morphMany(HoatDong::class, 'doi_tuong');
    }

    public function getTienDo()
    {
        $total = $this->congViec()->count();
        if ($total === 0) return 0;
        
        $completed = $this->congViec()->where('trang_thai', 'Hoàn thành')->count();
        return round(($completed / $total) * 100);
    }
}