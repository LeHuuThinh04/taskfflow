<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CongViec extends Model
{
    protected $table = 'cong_viec';

    protected $fillable = [
        'id_du_an',
        'id_nguoi_thuc_hien',
        'ten_cong_viec',
        'mo_ta',
        'trang_thai',
        'ngay_het_han',
    ];

    protected $casts = [
        'ngay_het_han' => 'date',
    ];

    public function duAn()
    {
        return $this->belongsTo(DuAn::class, 'id_du_an');
    }

    public function nguoiThucHien()
    {
        return $this->belongsTo(NguoiDung::class, 'id_nguoi_thuc_hien');
    }

    public function nhan()
    {
        return $this->morphToMany(Nhan::class, 'doi_tuong_gan_nhan', 'chi_tiet_gan_nhan', 'doi_tuong_gan_nhan_id', 'id_nhan')
                    ->withTimestamps();
    }

    public function tinNhan()
    {
        return $this->hasMany(TinNhanCongViec::class, 'id_cong_viec');
    }

    public function tepDinhKem()
    {
        return $this->morphMany(TepDinhKem::class, 'tep_dinh_kem_cho');
    }

    public function hoatDong()
    {
        return $this->morphMany(HoatDong::class, 'doi_tuong');
    }

    public function ghiChu()
    {
        return $this->hasMany(GhiChu::class, 'id_cong_viec_lien_ket');
    }

    public function isOverdue()
    {
        return $this->ngay_het_han && 
               $this->ngay_het_han->isPast() && 
               $this->trang_thai !== 'Hoàn thành';
    }

    public function isDueToday()
    {
        return $this->ngay_het_han && 
               $this->ngay_het_han->isToday() && 
               $this->trang_thai !== 'Hoàn thành';
    }

    public function isDueSoon()
    {
        return $this->ngay_het_han && 
               $this->ngay_het_han->isFuture() && 
               $this->ngay_het_han->diffInDays(Carbon::today()) <= 3 &&
               $this->trang_thai !== 'Hoàn thành';
    }
}