<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class TaiKhoan extends Authenticatable
{
    protected $table = 'TAI_KHOAN';

    protected $primaryKey = 'ma_tai_khoan';

    public $timestamps = false;

    protected $fillable = [
        'ten_dang_nhap',
        'mat_khau',
        'email',
        'vai_tro',
        'trang_thai_tai_khoan',
    ];

    protected $hidden = [
        'mat_khau',
    ];

    public function getAuthPasswordName()
    {
        return 'mat_khau';
    }
}