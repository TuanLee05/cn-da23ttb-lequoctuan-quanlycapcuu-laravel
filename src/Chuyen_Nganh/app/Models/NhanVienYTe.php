<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhanVienYTe extends Model
{
    protected $table = 'NHAN_VIEN_Y_TE';

    protected $primaryKey = 'ma_nv_y_te';

    public $timestamps = false;

    protected $fillable = [
        'ma_tai_khoan',
        'ho_ten',
        'ngay_sinh',
        'gioi_tinh',
        'so_dien_thoai',
        'dia_chi',
        'chuyen_mon',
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