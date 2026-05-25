<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class CustomerReportByDayExport implements FromCollection, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $data;
    protected $headerRows = 10; // Số dòng header (tiêu đề, thông tin khách hàng, thống kê...)

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Return collection data
     */
    public function collection()
    {
        $rows = collect();

        // Dòng 1: Tiêu đề
        $rows->push(['BÁO CÁO MUA HÀNG - THANH TOÁN THEO NGÀY', '', '', '', '', '']);

        // Dòng 2: Khách hàng
        $customerName = $this->data['customer']->name ?? 'N/A';
        $rows->push(["Khách hàng: {$customerName}", '', '', '', '', '']);

        // Dòng 3: Ngày xuất
        $exportDate = now()->format('d/m/Y H:i:s');
        $rows->push(["Ngày xuất: {$exportDate} | Người xuất: Admin", '', '', '', '', '']);

        // Dòng 4: Thời gian thống kê
        $startDate = $this->data['startDate'] ?? null;
        $endDate = $this->data['endDate'] ?? null;
        $timeRange = 'Tất cả';
        if ($startDate && $endDate) {
            $timeRange = "Từ ngày " . \Carbon\Carbon::parse($startDate)->format('d/m/Y') . " đến ngày " . \Carbon\Carbon::parse($endDate)->format('d/m/Y');
        } elseif ($startDate) {
            $timeRange = "Từ ngày " . \Carbon\Carbon::parse($startDate)->format('d/m/Y');
        } elseif ($endDate) {
            $timeRange = "Đến ngày " . \Carbon\Carbon::parse($endDate)->format('d/m/Y');
        }
        $rows->push(["Thời gian thống kê: {$timeRange}", '', '', '', '', '']);

        // Dòng 5: Trạng thái thanh toán
        $paymentStatus = $this->data['paymentStatus'] ?? null;
        $statusText = 'Tất cả';
        if ($paymentStatus === 'paid') {
            $statusText = 'Đã thanh toán';
        } elseif ($paymentStatus === 'unpaid') {
            $statusText = 'Còn nợ';
        }
        $rows->push(["Trạng thái thanh toán: {$statusText}", '', '', '', '', '']);

        // Dòng 6: Chi nhánh
        $warehouseName = $this->data['warehouseName'] ?? null;
        $warehouseText = $warehouseName ?? 'Tất cả';
        $rows->push(["Chi nhánh: {$warehouseText}", '', '', '', '', '']);

        // Dòng 7: Trống
        $rows->push(['', '', '', '', '', '']);

        // Dòng 8: Tổng hợp
        $totals = $this->data['totals'];
        $rows->push([
            "Tổng tiền mua: " . number_format($totals['totalAmount'], 0, ',', '.') . " VNĐ",
            "Tổng thanh toán: " . number_format($totals['totalPaid'], 0, ',', '.') . " VNĐ",
            "Tổng nợ: " . number_format($totals['totalDebt'], 0, ',', '.') . " VNĐ",
            "Tổng đơn hàng: " . $totals['totalOrders'],
            '',
            ''
        ]);

        // Dòng 9: Trống
        $rows->push(['', '', '', '', '', '']);

        // Dòng 10: Header bảng
        $rows->push(['Ngày', 'Kho', 'Sản phẩm', 'Mua hàng', 'Thanh toán', 'Còn nợ']);

        // Data rows
        foreach ($this->data['orders'] as $group) {
            // Tạo chuỗi sản phẩm
            $products = collect($group['items'])->map(function ($item) {
                $unitCode = !empty($item['product_unit_code']) ? "({$item['product_unit_code']})" : '';
                $qty = (int)$item['quantity'];
                $price = number_format($item['unit_price'], 0, ',', '.');
                return "{$item['product_name']} {$unitCode} {$qty}*{$price}";
            })->join("\n");

            $rows->push([
                \Carbon\Carbon::parse($group['ngay'])->format('d/m/Y'),
                $group['warehouse_name'],
                $products,
                (int)$group['tien_mua'] === 0 ? '0' : $group['tien_mua'],
                (int)$group['da_thanh_toan'] === 0 ? '0' : $group['da_thanh_toan'],
                (int)$group['chua_thanh_toan'] === 0 ? '0' : $group['chua_thanh_toan'],
            ]);
        }

        // Thêm dòng tổng
        if (count($this->data['orders']) > 0) {
            $rows->push([
                '',
                '',
                'TỔNG',
                (int)$totals['totalAmount'] === 0 ? '0' : $totals['totalAmount'],
                (int)$totals['totalPaid'] === 0 ? '0' : $totals['totalPaid'],
                (int)$totals['totalDebt'] === 0 ? '0' : $totals['totalDebt'],
            ]);
        }

        return $rows;
    }

    /**
     * Register events
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Merge cells cho tiêu đề
                $sheet->mergeCells('A1:F1');
                $sheet->mergeCells('A2:F2');
                $sheet->mergeCells('A3:F3');
                $sheet->mergeCells('A4:F4');
                $sheet->mergeCells('A5:F5');
                $sheet->mergeCells('A6:F6');
            }
        ];
    }

    /**
     * Apply styles
     */
    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        $dataStartRow = $this->headerRows + 1; // Dòng bắt đầu data

        // Style cho tiêu đề chính (dòng 1)
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '3498db']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);

        // Style cho thông tin khách hàng (dòng 2-6)
        $sheet->getStyle('A2:F6')->applyFromArray([
            'font' => [
                'size' => 11,
                'color' => ['rgb' => '666666']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);

        // Style cho thông tin tổng hợp (dòng 8)
        $sheet->getStyle('A8:F8')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
                'color' => ['rgb' => '333333']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'f8f9fa']
            ]
        ]);

        // Style cho header bảng (dòng 10)
        $sheet->getStyle('A10:F10')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '495057']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'e9ecef']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'dee2e6']
                ]
            ]
        ]);
        $sheet->getRowDimension(10)->setRowHeight(25);

        // Border cho bảng dữ liệu
        if ($lastRow >= $dataStartRow) {
            $sheet->getStyle("A{$dataStartRow}:F{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'dee2e6']
                    ]
                ]
            ]);

            // Stripe màu cho dòng chẵn
            for ($i = $dataStartRow; $i < $lastRow; $i++) {
                if (($i - $dataStartRow) % 2 == 1) {
                    $sheet->getStyle("A{$i}:F{$i}")->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'fafbfc']
                        ]
                    ]);
                }
            }

            // Style cho dòng tổng (dòng cuối)
            $sheet->getStyle("A{$lastRow}:F{$lastRow}")->applyFromArray([
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'e3f2fd']
                ],
                'borders' => [
                    'top' => [
                        'borderStyle' => Border::BORDER_MEDIUM,
                        'color' => ['rgb' => '2196f3']
                    ]
                ]
            ]);

            // Căn phải cho cột số tiền
            $sheet->getStyle("D{$dataStartRow}:F{$lastRow}")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            // Format số với dấu phân cách hàng nghìn
            $sheet->getStyle("D{$dataStartRow}:F{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('#,##0');

            // Wrap text cho cột sản phẩm
            $sheet->getStyle("C{$dataStartRow}:C{$lastRow}")->getAlignment()
                ->setWrapText(true);
        }

        return [];
    }

    /**
     * Define column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 15,  // Ngày
            'B' => 25,  // Kho
            'C' => 50,  // Sản phẩm
            'D' => 18,  // Mua hàng
            'E' => 18,  // Thanh toán
            'F' => 18,  // Còn nợ
        ];
    }

    /**
     * Sheet title
     */
    public function title(): string
    {
        return 'Theo ngày';
    }
}
