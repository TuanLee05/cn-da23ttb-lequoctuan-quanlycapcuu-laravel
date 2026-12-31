<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class XeCapCuu extends Model
{
    protected $table = 'XE_CAP_CUU';

    protected $primaryKey = 'ma_xe';

    public $timestamps = false;

    protected $fillable = [
        'bien_so_xe',
        'loai_xe',
        'hang_xe',
        'nam_san_xuat',
        'tinh_trang_ky_thuat',
        'trang_thai_xe',
        'mo_ta',
    ];
}