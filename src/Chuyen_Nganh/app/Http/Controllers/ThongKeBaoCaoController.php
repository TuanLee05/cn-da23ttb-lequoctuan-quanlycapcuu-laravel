<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Barryvdh\DomPDF\Facade\Pdf;

class ThongKeBaoCaoController extends Controller
{
    // Kiểm tra quyền quản trị viên
    private function kiemTraQuyen()
    {
        $taiKhoan = Auth::user();

        abort_unless(
            $taiKhoan
            && $taiKhoan->vai_tro === 'QUAN_TRI_VIEN'
            && $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG',
            403
        );
    }

    // Kiểm tra bộ lọc thời gian
    private function validatorBoLoc(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'tu_ngay' => 'nullable|date_format:Y-m-d',
            'den_ngay' => 'nullable|date_format:Y-m-d',
        ]);

        $validator->after(function ($validator) use ($request) {

            if (
                !$validator->errors()->has('tu_ngay')
                && !$validator->errors()->has('den_ngay')
                && $request->filled('tu_ngay')
                && $request->filled('den_ngay')
                && $request->input('tu_ngay') > $request->input('den_ngay')
            ) {
                $validator->errors()->add(
                    'den_ngay',
                    'Đến ngày phải lớn hơn hoặc bằng từ ngày.'
                );
            }

        });

        return $validator;
    }

    // Hiển thị trang thống kê
    public function index(Request $request)
    {
        $this->kiemTraQuyen();

        $validator = $this->validatorBoLoc($request);

        if ($validator->fails()) {
            return redirect()
                ->route('thong-ke-bao-cao.index')
                ->withErrors($validator);
        }

        $duLieu = $this->duLieuBaoCao(
            $validator->validated()
        );

        return view('thong_ke_bao_cao.index', $duLieu);
    }

    // Tổng hợp dữ liệu thống kê
    private function duLieuBaoCao(array $boLoc): array
    {
        // 1. Bộ lọc thời gian
        $tuNgay = $boLoc['tu_ngay'] ?? null;
        $denNgay = $boLoc['den_ngay'] ?? null;

        // 2. Truy vấn cơ sở
        $query = DB::table('YEU_CAU_CAP_CUU as yc')
            ->leftJoin(
                'CHUYEN_CAP_CUU as cc',
                'yc.ma_yeu_cau',
                '=',
                'cc.ma_yeu_cau'
            );

        if ($tuNgay) {
            $query->whereDate(
                'yc.thoi_gian_tiep_nhan',
                '>=',
                $tuNgay
            );
        }

        if ($denNgay) {
            $query->whereDate(
                'yc.thoi_gian_tiep_nhan',
                '<=',
                $denNgay
            );
        }

        // 3. Thống kê tổng quan
        $tongQuan = (clone $query)
            ->selectRaw("
                COUNT(yc.ma_yeu_cau) AS tong_yeu_cau,

                COUNT(cc.ma_chuyen) AS tong_chuyen,

                COUNT(CASE
                    WHEN yc.trang_thai_yeu_cau = 'HOAN_THANH'
                    THEN 1
                END) AS yeu_cau_hoan_thanh,

                COUNT(CASE
                    WHEN yc.trang_thai_yeu_cau = 'DA_HUY'
                    THEN 1
                END) AS yeu_cau_da_huy,

                COUNT(CASE
                    WHEN cc.trang_thai_chuyen = 'HOAN_THANH'
                    THEN 1
                END) AS chuyen_hoan_thanh,

                COUNT(CASE
                    WHEN cc.trang_thai_chuyen = 'DA_HUY'
                    THEN 1
                END) AS chuyen_da_huy
            ")
            ->first();

        // 4. Tỷ lệ hoàn thành yêu cầu
        $tyLeHoanThanh = $tongQuan->tong_yeu_cau > 0
            ? round(
                $tongQuan->yeu_cau_hoan_thanh
                / $tongQuan->tong_yeu_cau * 100,
                2
            )
            : null;

        // 5. Thống kê yêu cầu theo trạng thái
        $tenTrangThaiYeuCau = [
            'CHO_PHAN_CONG' => 'Chờ phân công',
            'DA_PHAN_CONG' => 'Đã phân công',
            'DANG_THUC_HIEN' => 'Đang thực hiện',
            'HOAN_THANH' => 'Hoàn thành',
            'DA_HUY' => 'Đã hủy'
        ];

        $thongKeYeuCau = (clone $query)
            ->selectRaw(
                'yc.trang_thai_yeu_cau, COUNT(*) AS so_luong'
            )
            ->groupBy('yc.trang_thai_yeu_cau')
            ->pluck('so_luong', 'trang_thai_yeu_cau');

        $duLieuTrangThai = [];

        foreach ($tenTrangThaiYeuCau as $ma => $ten) {
            $duLieuTrangThai[] = (int) (
                $thongKeYeuCau[$ma] ?? 0
            );
        }

        // 6. Thống kê chuyến theo trạng thái
        $tenTrangThaiChuyen = [
            'CHO_PHAN_CONG' => 'Chờ phân công',
            'DA_PHAN_CONG' => 'Đã phân công',
            'DANG_DI_CHUYEN' => 'Đang di chuyển',
            'DA_DEN_NOI' => 'Đã đến nơi',
            'DANG_VAN_CHUYEN' => 'Đang vận chuyển',
            'HOAN_THANH' => 'Hoàn thành',
            'DA_HUY' => 'Đã hủy'
        ];

        $thongKeChuyen = (clone $query)
            ->whereNotNull('cc.ma_chuyen')
            ->selectRaw(
                'cc.trang_thai_chuyen, COUNT(*) AS so_luong'
            )
            ->groupBy('cc.trang_thai_chuyen')
            ->pluck('so_luong', 'trang_thai_chuyen');

        // 7. Thống kê yêu cầu theo mức độ ưu tiên
        $tenUuTien = [
            'THAP' => 'Thấp',
            'TRUNG_BINH' => 'Trung bình',
            'CAO' => 'Cao',
            'KHAN_CAP' => 'Khẩn cấp'
        ];

        $thongKeUuTien = (clone $query)
            ->selectRaw(
                'yc.muc_do_uu_tien, COUNT(*) AS so_luong'
            )
            ->groupBy('yc.muc_do_uu_tien')
            ->pluck('so_luong', 'muc_do_uu_tien');

        $duLieuUuTien = [];

        foreach ($tenUuTien as $ma => $ten) {
            $duLieuUuTien[] = (int) (
                $thongKeUuTien[$ma] ?? 0
            );
        }

        // 8. Thống kê theo tháng tiếp nhận
        $thongKeThang = (clone $query)
            ->selectRaw("
                DATE_FORMAT(
                    yc.thoi_gian_tiep_nhan,
                    '%Y-%m'
                ) AS thang,

                COUNT(*) AS tong_yeu_cau,

                COUNT(CASE
                    WHEN yc.trang_thai_yeu_cau = 'HOAN_THANH'
                    THEN 1
                END) AS hoan_thanh,

                COUNT(CASE
                    WHEN yc.trang_thai_yeu_cau = 'DA_HUY'
                    THEN 1
                END) AS da_huy
            ")
            ->groupBy('thang')
            ->orderBy('thang')
            ->get();

        // 9. Tìm thời điểm phân công đầu tiên
        $phanCongDau = DB::table('PHAN_CONG')
            ->selectRaw("
                ma_chuyen,
                MIN(thoi_gian_phan_cong) AS lan_dau
            ")
            ->groupBy('ma_chuyen');

        // 10. Thời gian phân công trung bình
        $thoiGianPhanCong = (clone $query)
            ->joinSub(
                $phanCongDau,
                'pc_dau',
                function ($join) {
                    $join->on(
                        'cc.ma_chuyen',
                        '=',
                        'pc_dau.ma_chuyen'
                    );
                }
            )
            ->whereColumn(
                'pc_dau.lan_dau',
                '>=',
                'yc.thoi_gian_tiep_nhan'
            )
            ->selectRaw("
                AVG(TIMESTAMPDIFF(
                    SECOND,
                    yc.thoi_gian_tiep_nhan,
                    pc_dau.lan_dau
                )) / 60 AS trung_binh,

                COUNT(*) AS so_mau
            ")
            ->first();

        // 11. Thời gian thực hiện chuyến trung bình
        $thoiGianThucHien = (clone $query)
            ->where('cc.trang_thai_chuyen', 'HOAN_THANH')
            ->whereNotNull('cc.thoi_gian_bat_dau')
            ->whereNotNull('cc.thoi_gian_hoan_thanh')
            ->whereColumn(
                'cc.thoi_gian_hoan_thanh',
                '>=',
                'cc.thoi_gian_bat_dau'
            )
            ->selectRaw("
                AVG(TIMESTAMPDIFF(
                    SECOND,
                    cc.thoi_gian_bat_dau,
                    cc.thoi_gian_hoan_thanh
                )) / 60 AS trung_binh,

                COUNT(*) AS so_mau
            ")
            ->first();

        // 12. Thống kê nguồn lực được phân công
        $thongKeXe = $this->thongKeNguonLuc(
            $query,
            'XE_CAP_CUU',
            'ma_xe',
            'bien_so_xe'
        );

        $thongKeTaiXe = $this->thongKeNguonLuc(
            $query,
            'TAI_XE',
            'ma_tai_xe',
            'ho_ten'
        );

        $thongKeYTe = $this->thongKeNguonLuc(
            $query,
            'NHAN_VIEN_Y_TE',
            'ma_nv_y_te',
            'ho_ten'
        );

        // 13. Trả về toàn bộ dữ liệu báo cáo
        return compact(
            'tuNgay',
            'denNgay',
            'tongQuan',
            'tyLeHoanThanh',
            'tenTrangThaiYeuCau',
            'thongKeYeuCau',
            'duLieuTrangThai',
            'tenTrangThaiChuyen',
            'thongKeChuyen',
            'tenUuTien',
            'thongKeUuTien',
            'duLieuUuTien',
            'thongKeThang',
            'thoiGianPhanCong',
            'thoiGianThucHien',
            'thongKeXe',
            'thongKeTaiXe',
            'thongKeYTe'
        );
    }

    // Thống kê số chuyến và lượt phân công theo nguồn lực
    private function thongKeNguonLuc(
        $query,
        string $bang,
        string $khoa,
        string $cotTen
    ) {
        return (clone $query)
            ->join(
                'PHAN_CONG as pc',
                'cc.ma_chuyen',
                '=',
                'pc.ma_chuyen'
            )
            ->join(
                $bang . ' as nl',
                'pc.' . $khoa,
                '=',
                'nl.' . $khoa
            )
            ->select(
                'nl.' . $khoa . ' as ma_nguon_luc',
                'nl.' . $cotTen . ' as ten_nguon_luc'
            )
            ->selectRaw("
                COUNT(DISTINCT pc.ma_chuyen) AS so_chuyen,
                COUNT(pc.ma_phan_cong) AS so_luot_phan_cong
            ")
            ->groupBy(
                'nl.' . $khoa,
                'nl.' . $cotTen
            )
            ->orderByDesc('so_chuyen')
            ->orderByDesc('so_luot_phan_cong')
            ->orderBy('nl.' . $khoa)
            ->get();
    }
    // Chuẩn bị dữ liệu các bảng báo cáo
    private function bangBaoCao(array $d): array
    {
        $tong = $d['tongQuan'];

        $lamTron = function ($giaTri) {
            return $giaTri === null
                ? 'Chưa có dữ liệu'
                : round((float) $giaTri, 2);
        };

        $cacBang = [
            [
                'sheet' => 'Tong quan',
                'tieu_de' => 'Thống kê tổng quan',
                'cot' => ['Chỉ số', 'Giá trị'],
                'dong' => [
                    ['Tổng yêu cầu cấp cứu', (int) $tong->tong_yeu_cau],
                    ['Tổng chuyến cấp cứu', (int) $tong->tong_chuyen],
                    ['Yêu cầu hoàn thành', (int) $tong->yeu_cau_hoan_thanh],
                    ['Yêu cầu đã hủy', (int) $tong->yeu_cau_da_huy],
                    ['Chuyến hoàn thành', (int) $tong->chuyen_hoan_thanh],
                    ['Chuyến đã hủy', (int) $tong->chuyen_da_huy],

                    [
                        'Tỷ lệ hoàn thành (%)',
                        $lamTron($d['tyLeHoanThanh'])
                    ],
                    [
                        'Thời gian phân công trung bình (phút)',
                        $lamTron($d['thoiGianPhanCong']->trung_binh)
                    ],
                    [
                        'Số mẫu tính thời gian phân công',
                        (int) $d['thoiGianPhanCong']->so_mau
                    ],
                    [
                        'Thời gian thực hiện trung bình (phút)',
                        $lamTron($d['thoiGianThucHien']->trung_binh)
                    ],
                    [
                        'Số mẫu tính thời gian thực hiện',
                        (int) $d['thoiGianThucHien']->so_mau
                    ]
                ]
            ]
        ];

        // Thống kê trạng thái và mức độ ưu tiên
        $nhomThongKe = [
            [
                'Trang thai yeu cau',
                'Thống kê trạng thái yêu cầu',
                $d['tenTrangThaiYeuCau'],
                $d['thongKeYeuCau']
            ],
            [
                'Trang thai chuyen',
                'Thống kê trạng thái chuyến',
                $d['tenTrangThaiChuyen'],
                $d['thongKeChuyen']
            ],
            [
                'Muc do uu tien',
                'Thống kê mức độ ưu tiên',
                $d['tenUuTien'],
                $d['thongKeUuTien']
            ]
        ];

        foreach ($nhomThongKe as [$sheet, $tieuDe, $ten, $soLieu]) {

            $dong = [];

            foreach ($ten as $ma => $nhan) {
                $dong[] = [
                    $nhan,
                    (int) ($soLieu[$ma] ?? 0)
                ];
            }

            $cacBang[] = [
                'sheet' => $sheet,
                'tieu_de' => $tieuDe,
                'cot' => ['Nội dung', 'Số lượng'],
                'dong' => $dong
            ];
        }

        // Thống kê theo tháng
        $dongThang = [];

        foreach ($d['thongKeThang'] as $item) {
            $dongThang[] = [
                $item->thang,
                (int) $item->tong_yeu_cau,
                (int) $item->hoan_thanh,
                (int) $item->da_huy
            ];
        }

        $cacBang[] = [
            'sheet' => 'Theo thang',
            'tieu_de' => 'Thống kê theo tháng tiếp nhận',
            'cot' => [
                'Tháng',
                'Tổng yêu cầu',
                'Hoàn thành',
                'Đã hủy'
            ],
            'dong' => $dongThang
        ];

        // Thống kê nguồn lực
        $nhomNguonLuc = [
            ['Xe cap cuu', 'Xe cấp cứu', 'Biển số xe', $d['thongKeXe']],
            ['Tai xe', 'Tài xế', 'Họ và tên', $d['thongKeTaiXe']],
            ['Nhan vien y te', 'Nhân viên y tế', 'Họ và tên', $d['thongKeYTe']]
        ];

        foreach (
            $nhomNguonLuc as [$sheet, $tieuDe, $tenCot, $danhSach]
        ) {
            $dong = [];

            foreach ($danhSach as $item) {
                $dong[] = [
                    $item->ten_nguon_luc,
                    (int) $item->so_chuyen,
                    (int) $item->so_luot_phan_cong
                ];
            }

            $cacBang[] = [
                'sheet' => $sheet,
                'tieu_de' => 'Thống kê ' . $tieuDe,
                'cot' => [
                    $tenCot,
                    'Số chuyến',
                    'Số lượt phân công'
                ],
                'dong' => $dong
            ];
        }

        return $cacBang;
    }


    // Xuất Excel
    public function xuatExcel(Request $request)
    {
        return $this->xuatBaoCao($request, 'excel');
    }


    // Xuất PDF
    public function xuatPdf(Request $request)
    {
        return $this->xuatBaoCao($request, 'pdf');
    }


    // Xử lý xuất báo cáo
    private function xuatBaoCao(Request $request, string $dinhDang)
    {
        $this->kiemTraQuyen();

        $validator = $this->validatorBoLoc($request);

        if ($validator->fails()) {
            return redirect()
                ->route('thong-ke-bao-cao.index')
                ->withErrors($validator);
        }

        // Sử dụng chung dữ liệu thống kê
        $duLieu = $this->duLieuBaoCao(
            $validator->validated()
        );

        $cacBang = $this->bangBaoCao($duLieu);

        $tuNgay = $duLieu['tuNgay']
            ? \Carbon\Carbon::parse($duLieu['tuNgay'])->format('d/m/Y')
            : 'Không giới hạn';

        $denNgay = $duLieu['denNgay']
            ? \Carbon\Carbon::parse($duLieu['denNgay'])->format('d/m/Y')
            : 'Không giới hạn';

        $phamVi = 'Từ ngày: ' . $tuNgay
            . ' | Đến ngày: ' . $denNgay;

        $thoiGian = now('Asia/Ho_Chi_Minh');

        $thoiGianXuat = $thoiGian->format('d/m/Y H:i:s');

        $tenFile = 'Bao_cao_cap_cuu_'
            . $thoiGian->format('Ymd_His');

        // Xử lý PDF
        if ($dinhDang === 'pdf') {

            return Pdf::loadView(
                'thong_ke_bao_cao.pdf',
                compact('cacBang', 'phamVi', 'thoiGianXuat')
            )
            ->setPaper('a4', 'portrait')
            ->download($tenFile . '.pdf');
        }

        // Xử lý Excel
        $spreadsheet = new Spreadsheet();

        $spreadsheet->getProperties()
            ->setCreator('Emergency System')
            ->setTitle('Báo cáo điều phối cấp cứu');

        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(11);

        foreach ($cacBang as $index => $bang) {

            $sheet = $index === 0
                ? $spreadsheet->getActiveSheet()
                : $spreadsheet->createSheet();

            $sheet->setTitle($bang['sheet']);

            $cotCuoi = Coordinate::stringFromColumnIndex(
                count($bang['cot'])
            );

            // Tiêu đề báo cáo
            $sheet->mergeCells('A1:' . $cotCuoi . '1');

            $sheet->setCellValue(
                'A1',
                mb_strtoupper($bang['tieu_de'], 'UTF-8')
            );

            $sheet->getStyle('A1')->getFont()
                ->setBold(true)
                ->setSize(16)
                ->getColor()->setRGB('17365D');

            $sheet->getRowDimension(1)->setRowHeight(30);

            // Phạm vi thống kê
            $sheet->mergeCells('A2:' . $cotCuoi . '2');
            $sheet->setCellValue('A2', $phamVi);

            $sheet->mergeCells('A3:' . $cotCuoi . '3');

            $sheet->setCellValue(
                'A3',
                'Thời gian xuất: ' . $thoiGianXuat
            );

            // Tiêu đề cột
            $sheet->fromArray($bang['cot'], null, 'A4');

            $vungTieuDe = 'A4:' . $cotCuoi . '4';

            $sheet->getStyle($vungTieuDe)
                ->getFont()
                ->setBold(true)
                ->getColor()->setRGB('FFFFFF');

            $sheet->getStyle($vungTieuDe)
                ->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('17365D');

            $sheet->getRowDimension(4)->setRowHeight(25);

            // Ghi dữ liệu
            $soDong = 5;

            foreach ($bang['dong'] as $dong) {

                foreach ($dong as $i => $giaTri) {

                    $diaChi = Coordinate::stringFromColumnIndex(
                        $i + 1
                    ) . $soDong;

                    if (is_int($giaTri) || is_float($giaTri)) {

                        $sheet->setCellValueExplicit(
                            $diaChi,
                            $giaTri,
                            DataType::TYPE_NUMERIC
                        );

                    } else {

                        $sheet->setCellValueExplicit(
                            $diaChi,
                            (string) ($giaTri ?? ''),
                            DataType::TYPE_STRING
                        );
                    }
                }

                $soDong++;
            }

            if (empty($bang['dong'])) {
                $sheet->setCellValue('A5', 'Không có dữ liệu');
            }

            // Điều chỉnh độ rộng cột
            for ($i = 1; $i <= count($bang['cot']); $i++) {

                $cot = Coordinate::stringFromColumnIndex($i);

                $sheet->getColumnDimension($cot)
                    ->setAutoSize(true);
            }

            $sheet->freezePane('A5');
        }

        $spreadsheet->setActiveSheetIndex(0);

        // Tải file Excel
        return response()->streamDownload(
            function () use ($spreadsheet) {

                try {
                    $writer = new Xlsx($spreadsheet);
                    $writer->save('php://output');
                } finally {
                    $spreadsheet->disconnectWorksheets();
                }

            },
            $tenFile . '.xlsx',
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

                'Cache-Control' => 'no-store, private'
            ]
        );
    }



}