<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TepDinhKem extends Model
{
    protected $table = 'tep_dinh_kem';

    protected $fillable = [
        'id_nguoi_tai_len',
        'ten_goc',
        'duong_dan_luu_tru',
        'kieu_tep',
        'kich_thuoc',
        'tep_dinh_kem_cho_id',
        'tep_dinh_kem_cho_type',
    ];

    public function nguoiTaiLen()
    {
        return $this->belongsTo(NguoiDung::class, 'id_nguoi_tai_len');
    }

    public function tepDinhKemCho()
    {
        return $this->morphTo('tep_dinh_kem_cho');
    }
}