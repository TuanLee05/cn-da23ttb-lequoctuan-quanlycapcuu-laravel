<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kiem tra de khong ghi de bang hoac cot da co.
        foreach (['PHAN_CONG', 'TAI_KHOAN'] as $table) {
            if (!Schema::hasTable($table)) {
                throw new \RuntimeException("Khong tim thay bang {$table}. Hay kiem tra CSDL hien tai.");
            }
        }

        if (Schema::hasTable('THONG_BAO')) {
            throw new \RuntimeException('Bang THONG_BAO da ton tai. Can doi chieu cau truc truoc khi nang cap.');
        }

        $columns = [
            'thoi_gian_xac_nhan_tai_xe',
            'thoi_gian_xac_nhan_y_te',
            'thoi_gian_tai_xe_bao_hoan_thanh',
        ];

        foreach ($columns as $column) {
            if (Schema::hasColumn('PHAN_CONG', $column)) {
                throw new \RuntimeException("Cot {$column} da ton tai. Dung migration de tranh ghi de.");
            }
        }

        // Khoa chinh cua ban SQL cu la INT UNSIGNED, khong phai BIGINT.
        foreach ([
            ['TAI_KHOAN', 'ma_tai_khoan'],
            ['PHAN_CONG', 'ma_phan_cong'],
        ] as [$table, $column]) {
            $info = DB::selectOne(
                'SELECT COLUMN_TYPE AS column_type
                 FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE()
                   AND LOWER(TABLE_NAME) = LOWER(?)
                   AND COLUMN_NAME = ?',
                [$table, $column]
            );

            if (!$info || !preg_match('/^int(?:\(\d+\))? unsigned$/i', $info->column_type)) {
                throw new \RuntimeException("Kieu du lieu {$table}.{$column} khac INT UNSIGNED. Can doi chieu CSDL truoc.");
            }
        }

        // Moi thong bao gan voi mot luot phan cong va mot tai khoan nhan.
        // Ma chuyen duoc truy xuat tu PHAN_CONG.ma_chuyen.
        Schema::create('THONG_BAO', function (Blueprint $table) {
            $table->increments('ma_thong_bao');
            $table->unsignedInteger('ma_tai_khoan');
            $table->unsignedInteger('ma_phan_cong');
            $table->string('loai_thong_bao', 50);
            $table->string('tieu_de', 255);
            $table->text('noi_dung');
            $table->dateTime('thoi_gian_tao')->useCurrent();
            $table->dateTime('thoi_gian_doc')->nullable();

            $table->foreign('ma_tai_khoan', 'fk_tb_tai_khoan')
                ->references('ma_tai_khoan')->on('TAI_KHOAN')
                ->restrictOnDelete();

            $table->foreign('ma_phan_cong', 'fk_tb_phan_cong')
                ->references('ma_phan_cong')->on('PHAN_CONG')
                ->restrictOnDelete();

            $table->index(
                ['ma_tai_khoan', 'thoi_gian_doc', 'thoi_gian_tao'],
                'idx_tb_tai_khoan_doc'
            );
        });

        // NULL = chua xac nhan. Thoi gian co gia tri = da xac nhan.
        Schema::table('PHAN_CONG', function (Blueprint $table) {
            $table->dateTime('thoi_gian_xac_nhan_tai_xe')->nullable();
            $table->dateTime('thoi_gian_xac_nhan_y_te')->nullable();
            $table->dateTime('thoi_gian_tai_xe_bao_hoan_thanh')->nullable();
        });
    }

    public function down(): void
    {
        // Canh bao: rollback se xoa thong bao va moc xac nhan da luu.
        Schema::dropIfExists('THONG_BAO');

        Schema::table('PHAN_CONG', function (Blueprint $table) {
            $table->dropColumn([
                'thoi_gian_xac_nhan_tai_xe',
                'thoi_gian_xac_nhan_y_te',
                'thoi_gian_tai_xe_bao_hoan_thanh',
            ]);
        });
    }
};
