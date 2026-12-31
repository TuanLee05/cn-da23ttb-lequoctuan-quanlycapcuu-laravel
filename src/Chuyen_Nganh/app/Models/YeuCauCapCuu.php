<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YeuCauCapCuu extends Model
{
    // Tên bảng trong MySQL
    protected $table = 'YEU_CAU_CAP_CUU';

    // Khóa chính
    protected $primaryKey = 'ma_yeu_cau';

    public $timestamps = false;

    // Các thuộc tính được phép lưu
    protected $fillable = [
        'ma_nv_dieu_phoi',
        'nguoi_lien_he',
        'sdt_lien_he',
        'nguoi_can_ho_tro',
        'dia_diem_don',
        'tinh_trang_ban_dau',
        'muc_do_uu_tien',
        'thoi_gian_tiep_nhan',
        'trang_thai_yeu_cau',
        'ghi_chu'
    ];

    protected $casts = [
        'thoi_gian_tiep_nhan' => 'datetime'
    ];

    // Liên kết với nhân viên tiếp nhận yêu cầu
    public function nhanVienDieuPhoi()
    {
        return $this->belongsTo(
            NhanVienDieuPhoi::class,
            'ma_nv_dieu_phoi',
            'ma_nv_dieu_phoi'
        );
    }
}