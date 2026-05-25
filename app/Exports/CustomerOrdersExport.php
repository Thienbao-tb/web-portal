<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class CustomerOrdersExport implements FromCollection, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $data;
    protected $headerRows = 8; // Số dòng header (title + customer + date + warehouse + paymentStatus + totals + blank + table header)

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
        $rows->push(['BÁO CÁO BÁN HÀNG CỦA KHÁCH HÀNG', '', '', '', '', '', '', '', '', '']);

        // Dòng 2: Khách hàng
        $customerName = $this->data['customer']->name ?? 'N/A';
        $rows->push(['Khách hàng: ' . $customerName, '', '', '', '', '', '', '', '', '']);

        // Dòng 3: Thời gian thống kê
        $timeRange = 'Toàn bộ';
        if (!empty($this->data['startDate']) && !empty($this->data['endDate'])) {
            $timeRange = \Carbon\Carbon::parse($this->data['startDate'])->format('d/m/Y') . ' - ' .
                \Carbon\Carbon::parse($this->data['endDate'])->format('d/m/Y');
        } elseif (!empty($this->data['startDate'])) {
            $timeRange = 'Từ ' . \Carbon\Carbon::parse($this->data['startDate'])->format('d/m/Y');
        } elseif (!empty($this->data['endDate'])) {
            $timeRange = 'Đến ' . \Carbon\Carbon::parse($this->data['endDate'])->format('d/m/Y');
        }
        $rows->push(['Thời gian thống kê: ' . $timeRange, '', '', '', '', '', '', '', '', '']);

        // Dòng 4: Chi nhánh
        $warehouseName = !empty($this->data['warehouseName']) ? $this->data['warehouseName'] : 'Tất cả';
        $rows->push(['Chi nhánh: ' . $warehouseName, '', '', '', '', '', '', '', '', '']);

        // Dòng 5: Trạng thái thanh toán
        $paymentStatusText = 'Tất cả';
        if (!empty($this->data['paymentStatus'])) {
            $paymentStatusText = $this->data['paymentStatus'] === 'paid' ? 'Đã thanh toán' : 'Còn nợ';
        }
        $rows->push(['Trạng thái thanh toán: ' . $paymentStatusText, '', '', '', '', '', '', '', '', '']);

        // Dòng 6: Tổng số liệu
        $totals = $this->data['totals'];
        $rows->push([
            'Tổng đơn hàng: ' . $totals['totalOrders'] . ' | ' .
                'Tổng tiền: ' . number_format($totals['totalAmount'], 0, ',', '.') . ' VNĐ | ' .
                'Đã thanh toán: ' . number_format($totals['totalPaid'], 0, ',', '.') . ' VNĐ | ' .
                'Còn nợ: ' . number_format($totals['totalDebt'], 0, ',', '.') . ' VNĐ',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            ''
        ]);

        // Dòng 7: Blank
        $rows->push(['', '', '', '', '', '', '', '', '', '']);

        // Dòng 8: Header bảng
        $rows->push([
            'Ngày',
            'Mã đơn hàng',
            'Kho',
            'ĐVGH',
            'Người bán hàng',
            'Sản phẩm (SL)',
            'Tổng cộng',
            'Đã thanh toán',
            'Dư nợ',
            'Trạng thái TT'
        ]);

        foreach ($this->data['orders'] as $order) {
            // Tạo chuỗi sản phẩm
            $products = collect($order['items'])->map(function ($item) {
                $unitCode = !empty($item['product_unit_code'])
                    ? "({$item['quantity']} * " . number_format($item['unit_price'], 0, ',', '.') . ")"
                    : "(" . (int)$item['quantity'] . ")";

                return $item['product_name'] . " {$unitCode}";
            })->join("\n");

            $paymentStatus = $order['payment_status'] === 'paid'
                ? 'Đã thanh toán'
                : 'Chưa thanh toán';

            $rows->push([
                \Carbon\Carbon::parse($order['order_date'])->format('d/m/Y H:i:s'),
                $order['reference_no'],
                $order['warehouse_name'],
                $order['sale_status'] ?? '-',
                $order['created_by'],
                $products,
                (int)$order['grand_total'] === 0 ? '0' : (int)$order['grand_total'],
                (int)$order['paid'] === 0 ? '0' : (int)$order['paid'],
                (int)$order['debt'] === 0 ? '0' : (int)$order['debt'],
                $paymentStatus
            ]);
        }

        // Dòng tổng
        if (count($this->data['orders']) > 0) {
            $totalGrand = collect($this->data['orders'])->sum('grand_total');
            $totalPaid = collect($this->data['orders'])->sum('paid');
            $totalDebt = collect($this->data['orders'])->sum('debt');

            $rows->push([
                '',
                '',
                '',
                '',
                '',
                'TỔNG',
                (int)$totalGrand === 0 ? '0' : (int)$totalGrand,
                (int)$totalPaid === 0 ? '0' : (int)$totalPaid,
                (int)$totalDebt === 0 ? '0' : (int)$totalDebt,
                ''
            ]);
        }

        return $rows;
    }

    /**
     * Apply styles
     */
    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        $dataStartRow = $this->headerRows + 1; // Dòng bắt đầu dữ liệu
        $tableHeaderRow = $this->headerRows; // Dòng 9: header bảng

        // Style tiêu đề chính (dòng 1)
        $sheet->getStyle('A1')->applyFromArray([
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

        // Style thông tin header (dòng 2-6)
        $sheet->getStyle('A2:A6')->applyFromArray([
            'font' => [
                'size' => 11,
            ],
        ]);

        // Style header bảng (dòng 9)
        $sheet->getStyle("A{$tableHeaderRow}:J{$tableHeaderRow}")->applyFromArray([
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
            ]
        ]);

        // Border cho bảng dữ liệu
        $sheet->getStyle("A{$tableHeaderRow}:J{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'dee2e6']
                ]
            ]
        ]);

        // Stripe cho dữ liệu
        for ($i = $dataStartRow; $i < $lastRow; $i++) {
            if (($i - $dataStartRow) % 2 == 1) {
                $sheet->getStyle("A{$i}:J{$i}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'fafbfc']
                    ]
                ]);
            }
        }

        // Dòng tổng
        $sheet->getStyle("A{$lastRow}:J{$lastRow}")->applyFromArray([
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

        // Căn phải cho số tiền
        $sheet->getStyle("G{$dataStartRow}:I{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Căn giữa cho trạng thái
        $sheet->getStyle("J{$dataStartRow}:J{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Wrap text cho sản phẩm
        $sheet->getStyle("F{$dataStartRow}:F{$lastRow}")->getAlignment()
            ->setWrapText(true);

        // Định dạng số cho cột tiền
        $sheet->getStyle("G{$dataStartRow}:I{$lastRow}")
            ->getNumberFormat()
            ->setFormatCode('#,##0');

        return [];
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
                $sheet->mergeCells('A1:J1');
                $sheet->mergeCells('A2:J2');
                $sheet->mergeCells('A3:J3');
                $sheet->mergeCells('A4:J4');
                $sheet->mergeCells('A5:J5');
                $sheet->mergeCells('A6:J6');
            },
        ];
    }

    /**
     * Column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 18,  // Ngày
            'B' => 16,  // Mã đơn
            'C' => 20,  // Kho
            'D' => 12,  // ĐVGH
            'E' => 18,  // Người bán
            'F' => 50,  // Sản phẩm
            'G' => 16,  // Tổng cộng
            'H' => 16,  // Đã TT
            'I' => 16,  // Dư nợ
            'J' => 16,  // Trạng thái
        ];
    }

    /**
     * Sheet title
     */
    public function title(): string
    {
        return 'Đơn hàng';
    }
}
