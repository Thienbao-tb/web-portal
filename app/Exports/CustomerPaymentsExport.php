<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class CustomerPaymentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $data;
    protected $rowNumber = 0;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['payments']);
    }

    public function headings(): array
    {
        return [
            'STT',
            'Ngày',
            'HĐ Thanh Toán',
            'HĐ Bán',
            'Nhân Viên',
            'Thanh Toán Bằng',
            'Số Tiền',
            'Loại'
        ];
    }

    public function map($payment): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            \Carbon\Carbon::parse($payment->date)->format('d/m/Y H:i:s'),
            $payment->reference_no,
            $payment->sale_reference,
            $payment->created_by,
            $payment->paid_by,
            (int)$payment->amount === 0 ? '0' : $payment->amount,
            $payment->type ?? 'Thu Bán Hàng'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Style cho header
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E9ECEF']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ]
            ]
        ]);

        // Auto width cho các cột
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Thêm dòng tổng cộng
        $lastRow = $this->rowNumber + 2;
        $totalAmount = collect($this->data['payments'])->sum('amount');

        $sheet->setCellValue("F{$lastRow}", 'Tổng Cộng:');
        $sheet->setCellValue("G{$lastRow}", $totalAmount);

        $sheet->getStyle("F{$lastRow}:H{$lastRow}")->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E3F2FD']
            ]
        ]);

        // Format số tiền
        $sheet->getStyle("G2:G{$lastRow}")
            ->getNumberFormat()
            ->setFormatCode('#,##0');

        return [];
    }

    public function title(): string
    {
        return 'Các Khoản Thanh Toán';
    }
}
