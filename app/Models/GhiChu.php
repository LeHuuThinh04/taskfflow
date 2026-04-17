<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GhiChu extends Model
{
    protected $table = 'ghi_chu';

    protected $fillable = [
        'id_nguoi_dung',
        'tieu_de',
        'noi_dung',
        'id_du_an_lien_ket',
        'id_cong_viec_lien_ket',
    ];

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'id_nguoi_dung');
    }

    public function duAn()
    {
        return $this->belongsTo(DuAn::class, 'id_du_an_lien_ket');
    }

    public function congViec()
    {
        return $this->belongsTo(CongViec::class, 'id_cong_viec_lien_ket');
    }

    public function tepDinhKem()
    {
        return $this->morphMany(TepDinhKem::class, 'tep_dinh_kem_cho');
    }
}