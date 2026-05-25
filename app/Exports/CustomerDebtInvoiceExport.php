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

class CustomerDebtInvoiceExport implements FromCollection, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $data;
    protected $headerRows = 7; // Số dòng header (title + customer + date + warehouse + totals + blank + table header)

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
        $rows->push(['HÓA ĐƠN CÔNG NỢ', '', '', '', '', '', '']);

        // Dòng 2: Khách hàng
        $customerName = $this->data['customer']->name ?? 'N/A';
        $rows->push(['Khách hàng: ' . $customerName, '', '', '', '', '', '']);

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
        $rows->push(['Thời gian thống kê: ' . $timeRange, '', '', '', '', '', '']);

        // Dòng 4: Chi nhánh
        $warehouseName = !empty($this->data['warehouseName']) ? $this->data['warehouseName'] : 'Tất cả';
        $rows->push(['Chi nhánh: ' . $warehouseName, '', '', '', '', '', '']);

        // Dòng 5: Tổng số liệu
        $totals = $this->data['totals'];
        $rows->push([
            'Tổng tiền mua: ' . number_format($totals['totalAmount'], 0, ',', '.') . ' VNĐ | ' .
                'Tổng thanh toán: ' . number_format($totals['totalPaid'], 0, ',', '.') . ' VNĐ | ' .
                'Tổng nợ: ' . number_format($totals['totalDebt'], 0, ',', '.') . ' VNĐ',
            '',
            '',
            '',
            '',
            '',
            ''
        ]);

        // Dòng 6: Blank
        $rows->push(['', '', '', '', '', '', '']);

        // Dòng 7: Header bảng
        $rows->push(['Ngày', 'Kho', 'Tên sản phẩm', 'ĐVT', 'Số lượng', 'Giá bán', 'Thành tiền']);

        $totalQuantity = 0;
        $grandTotal = 0;

        foreach ($this->data['invoices'] as $invoice) {
            foreach ($invoice['items'] as $item) {
                $lineTotal = (int)$item['quantity'] * (float)$item['unit_price'];

                $rows->push([
                    \Carbon\Carbon::parse($invoice['order_date'])->format('d/m/Y'),
                    $invoice['warehouse_name'] ?? 'N/A',
                    $item['product_name'],
                    $item['product_unit_code'] ?? '-',
                    (int)$item['quantity'] === 0 ? '0' : (int)$item['quantity'],
                    (int)$item['unit_price'] === 0 ? '0' : (int)$item['unit_price'],
                    (int)$lineTotal === 0 ? '0' : (int)$lineTotal,
                ]);

                $totalQuantity += $item['quantity'];
                $grandTotal += $lineTotal;
            }
        }

        // Dòng tổng
        if (count($this->data['invoices']) > 0) {
            $rows->push([
                '',
                '',
                '',
                'TỔNG CỘNG',
                $totalQuantity === 0 ? '0' : $totalQuantity,
                '',
                $grandTotal === 0 ? '0' : $grandTotal,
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
        $tableHeaderRow = $this->headerRows; // Dòng 8: header bảng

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

        // Style thông tin header (dòng 2-5)
        $sheet->getStyle('A2:A5')->applyFromArray([
            'font' => [
                'size' => 11,
            ],
        ]);

        // Style header bảng (dòng 8)
        $sheet->getStyle("A{$tableHeaderRow}:G{$tableHeaderRow}")->applyFromArray([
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
        $sheet->getStyle("A{$tableHeaderRow}:G{$lastRow}")->applyFromArray([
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
                $sheet->getStyle("A{$i}:G{$i}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'fafbfc']
                    ]
                ]);
            }
        }

        // Dòng tổng
        $sheet->getStyle("A{$lastRow}:G{$lastRow}")->applyFromArray([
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

        // Căn giữa cột ĐVT và Số lượng
        $sheet->getStyle("D{$tableHeaderRow}:E{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Căn phải cột giá và thành tiền
        $sheet->getStyle("F{$dataStartRow}:G{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Định dạng số cho cột giá bán và thành tiền
        $sheet->getStyle("F{$dataStartRow}:G{$lastRow}")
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
                $sheet->mergeCells('A1:G1');
                $sheet->mergeCells('A2:G2');
                $sheet->mergeCells('A3:G3');
                $sheet->mergeCells('A4:G4');
                $sheet->mergeCells('A5:G5');
            },
        ];
    }

    /**
     * Column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 15,  // Ngày
            'B' => 25,  // Kho
            'C' => 35,  // Tên SP
            'D' => 12,  // ĐVT
            'E' => 12,  // Số lượng
            'F' => 18,  // Giá bán
            'G' => 18,  // Thành tiền
        ];
    }

    /**
     * Sheet title
     */
    public function title(): string
    {
        return 'Hóa đơn';
    }
}
