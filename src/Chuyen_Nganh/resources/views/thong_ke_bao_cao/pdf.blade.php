<!DOCTYPE html>
<html lang="vi">
<head>

    <meta charset="UTF-8">

    <title>Báo cáo điều phối cấp cứu</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
            color: #222;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #17365D;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 19px;
            color: #17365D;
        }

        h2 {
            font-size: 13px;
            color: #17365D;
            margin-top: 20px;
            page-break-after: avoid;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th {
            background-color: #17365D;
            color: white;
            padding: 8px;
            border: 1px solid #bbb;
            text-align: left;
        }

        td {
            padding: 7px;
            border: 1px solid #ccc;
        }

        tr {
            page-break-inside: avoid;
        }

        thead {
            display: table-header-group;
        }

        tbody tr:nth-child(even) {
            background: #F2F5F9;
        }

        .number {
            text-align: right;
        }

        .note {
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 10px;
        }

        .signature {
            text-align: right;
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .footer {
            position: fixed;
            bottom: -15px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #777;
        }
    </style>

</head>

<body>

    <div class="header">

        <strong>
            HỆ THỐNG QUẢN LÝ ĐIỀU PHỐI CẤP CỨU
        </strong>

        <h1>
            BÁO CÁO THỐNG KÊ ĐIỀU PHỐI CẤP CỨU
        </h1>

        <div>{{ $phamVi }}</div>

        <div>
            Thời gian xuất báo cáo: {{ $thoiGianXuat }}
        </div>

    </div>

    @foreach ($cacBang as $bang)

        <h2>
            {{ $loop->iteration }}.
            {{ $bang['tieu_de'] }}
        </h2>

        <table>

            <thead>
                <tr>

                    @foreach ($bang['cot'] as $cot)
                        <th>{{ $cot }}</th>
                    @endforeach

                </tr>
            </thead>

            <tbody>

                @forelse ($bang['dong'] as $dong)

                    <tr>

                        @foreach ($dong as $giaTri)

                            <td class="{{ is_numeric($giaTri) ? 'number' : '' }}">

                                @if (is_float($giaTri))
                                    {{ number_format($giaTri, 2, ',', '.') }}
                                @else
                                    {{ $giaTri }}
                                @endif

                            </td>

                        @endforeach

                    </tr>

                @empty

                    <tr>
                        <td colspan="{{ count($bang['cot']) }}"
                            style="text-align: center;">

                            Không có dữ liệu

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    @endforeach

    <div class="note">

        <strong>Ghi chú:</strong>

        <p>
            Số liệu được tổng hợp theo ngày tiếp nhận yêu cầu
            và trạng thái tại thời điểm xuất báo cáo.
        </p>

        <p>
            Thời gian phân công được tính từ lúc tiếp nhận
            đến lần phân công đầu tiên.
        </p>

        <p>
            Thời gian thực hiện được tính từ lúc bắt đầu
            đến lúc hoàn thành chuyến.
        </p>

        <p>
            Số chuyến được tính không trùng mã chuyến.
            Số lượt phân công bao gồm cả lượt thay thế
            và lượt đã hủy.
        </p>

    </div>

    <div class="signature">

        <strong>NGƯỜI LẬP BÁO CÁO</strong>

        <div>
            <i>(Ký và ghi rõ họ tên)</i>
        </div>

        <div style="height: 60px;"></div>

    </div>

    <div class="footer">
        Emergency System | Báo cáo điều phối cấp cứu
    </div>

</body>
</html>