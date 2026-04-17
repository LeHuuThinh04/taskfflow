<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nhan extends Model
{
    protected $table = 'nhan';

    protected $fillable = [
        'ten_nhan',
        'mau_sac',
    ];

    public function congViec()
    {
        return $this->morphedByMany(CongViec::class, 'doi_tuong_gan_nhan', 'chi_tiet_gan_nhan', 'id_nhan', 'doi_tuong_gan_nhan_id')
                    ->withTimestamps();
    }
}