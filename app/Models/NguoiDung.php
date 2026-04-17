<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class NguoiDung extends Authenticatable
{
    use Notifiable;

    protected $table = 'nguoi_dung';

    protected $fillable = [
        'ten',
        'email',
        'mat_khau',
        'duong_dan_avatar',
        'la_admin',
    ];

    protected $hidden = [
        'mat_khau',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'mat_khau' => 'hashed',     
        'la_admin' => 'boolean',    
    ];

    public function getAuthPassword()
    {
        return $this->mat_khau;
    }

    // Relationships
    public function duAnSoHuu()
    {
        return $this->hasMany(DuAn::class, 'id_chu_so_huu');
    }

    public function duAnThamGia()
    {
        return $this->belongsToMany(DuAn::class, 'thanh_vien_du_an', 'id_nguoi_dung', 'id_du_an')
                    ->withTimestamps();
    }

    public function congViec()
    {
        return $this->hasMany(CongViec::class, 'id_nguoi_thuc_hien');
    }

    public function ghiChu()
    {
        return $this->hasMany(GhiChu::class, 'id_nguoi_dung');
    }

    public function tinNhan()
    {
        return $this->hasMany(TinNhanCongViec::class, 'id_nguoi_gui');
    }

    public function hoatDong()
    {
        return $this->hasMany(HoatDong::class, 'id_nguoi_dung');
    }

    public function tepDinhKem()
    {
        return $this->hasMany(TepDinhKem::class, 'id_nguoi_tai_len');
    }
    public function isAdmin(): bool
    {
        return (bool) $this->la_admin;
    }

    public function getAuthPasswordName()
    {
        return 'mat_khau';
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['mat_khau'] = $value;
    }
}