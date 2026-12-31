<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhanVienDieuPhoi extends Model
{
    protected $table = 'NHAN_VIEN_DIEU_PHOI';

    protected $primaryKey = 'ma_nv_dieu_phoi';

    public $timestamps = false;

    protected $fillable = [
        'ma_tai_khoan',
        'ho_ten',
        'ngay_sinh',
        'gioi_tinh',
        'so_dien_thoai',
        'dia_chi',
        'ca_truc',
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