<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaiXe extends Model
{
    protected $table = 'TAI_XE';

    protected $primaryKey = 'ma_tai_xe';

    public $timestamps = false;

    protected $fillable = [
        'ma_tai_khoan',
        'ho_ten',
        'ngay_sinh',
        'gioi_tinh',
        'so_dien_thoai',
        'dia_chi',
        'so_gplx',
        'hang_gplx',
        'trang_thai_lam_viec',
    ];

    // Liên kết với bảng tài khoản
    public function taiKhoan()
    {
        return $this->belongsTo(
            TaiKhoan::class,
            'ma_tai_khoan',
            'ma_tai_khoan'
        );
    }
}