<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class OrdersExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $orders;

    public function __construct($orders)
    {
        $this->orders = $orders;
    }

    /**
     * Return collection data
     */
    public function collection()
    {
        $rows = collect();
        $totalGrand = 0;
        $totalPaid = 0;

        foreach ($this->orders as $order) {
            // Định dạng trạng thái đơn hàng
            $saleStatus = match($order->sale_status) {
                'pending' => $order->source === 'customer' ? 'Đơn tạm' : 'Chờ xử lý',
                'processing' => $order->source === 'customer' ? 'Đơn mới' : 'Đang xử lý',
                'delivering' => 'Đang giao',
                'completed' => 'Hoàn thành',
                'delivery_failed' => 'Giao thất bại',
                'donhanghuy' => 'Đơn hủy',
                default => $order->sale_status ?? '-'
            };

            // Định dạng trạng thái thanh toán
            $paymentStatus = '-';
            if ($order->source === 'erp') {
                $paymentStatus = match($order->payment_status) {
                    'paid' => 'Đã thanh toán',
                    'partial' => 'Thanh toán 1 phần',
                    'unpaid' => 'Chưa thanh toán',
                    default => $order->payment_status ?? '-'
                };
            }

            $rows->push([
                $order->warehouse_name ?? 'N/A',
                \Carbon\Carbon::parse($order->date)->format('d/m/Y H:i:s'),
                $order->reference_no,
                $order->sales_name ?? 'N/A',
                $order->dieu_phoi_name ? $order->dieu_phoi_name : 'Chưa phân',
                $order->customer_name ?? 'N/A',
                $order->customer_address_old ?? '',
                $order->customer_address_new ?? '',
                $saleStatus,
                number_format($order->grand_total, 0, ',', '.'),
                $paymentStatus
            ]);

            $totalGrand += $order->grand_total ?? 0;
        }

        // Dòng tổng
        if ($rows->isNotEmpty()) {
            $rows->push([
                '',
                '',
                '',
                '',
                '',
                'TỔNG',
                '',
                '',
                '',
                number_format($totalGrand, 0, ',', '.'),
                ''
            ]);
        }

        return $rows;
    }

    /**
     * Define headings
     */
    public function headings(): array
    {
        return [
            'Kho',
            'Ngày',
            'Mã Đơn Hàng',
            'Nhân Viên',
            'Điều Phối',
            'Khách Hàng',
            'Địa Chỉ Cũ',
            'Địa Chỉ Mới',
            'Trạng Thái Đơn',
            'Tổng Tiền',
            'Thanh Toán'
        ];
    }

    /**
     * Apply styles
     */
    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        // Header style
        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '667eea']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Set row height for header
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Border for all cells
        $sheet->getStyle("A1:K{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'dee2e6']
                ]
            ]
        ]);

        // Stripe rows
        for ($i = 2; $i < $lastRow; $i++) {
            if ($i % 2 == 0) {
                $sheet->getStyle("A{$i}:K{$i}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'f8f9fa']
                    ]
                ]);
            }
        }

        // Total row style
        $sheet->getStyle("A{$lastRow}:K{$lastRow}")->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12
            ],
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

        // Align right for amount columns
        $sheet->getStyle("J2:J{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Center align for status columns
        $sheet->getStyle("I2:I{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle("K2:K{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [];
    }

    /**
     * Column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 20,  // Kho
            'B' => 20,  // Ngày
            'C' => 18,  // Mã đơn hàng
            'D' => 20,  // Nhân viên
            'E' => 20,  // Điều phối
            'F' => 25,  // Khách hàng
            'G' => 30,  // Địa chỉ cũ
            'H' => 30,  // Địa chỉ mới
            'I' => 18,  // Trạng thái
            'J' => 18,  // Tổng tiền
            'K' => 20,  // Thanh toán
        ];
    }

    /**
     * Sheet title
     */
    public function title(): string
    {
        return 'Danh sách đơn hàng';
    }
}
