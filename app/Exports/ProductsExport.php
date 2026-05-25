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

class ProductsExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $products;
    protected $selectedColumns;

    protected const COLUMN_MAP = [
        'name'          => 'Tên Sản Phẩm',
        'category_name' => 'Nhóm Hàng',
        'brand_name'    => 'Thương Hiệu',
        'price'         => 'Giá Bán',
        'unit_name'     => 'ĐVT',
        'is_hidden_app' => 'Trạng Thái App',
    ];

    protected const COLUMN_WIDTHS = [
        'name'          => 35,
        'category_name' => 25,
        'brand_name'    => 20,
        'price'         => 18,
        'unit_name'     => 10,
        'is_hidden_app' => 18,
    ];

    public function __construct($products, array $selectedColumns)
    {
        $this->products = $products;
        $validKeys = array_keys(self::COLUMN_MAP);
        $this->selectedColumns = array_values(
            array_filter($selectedColumns, fn($c) => in_array($c, $validKeys))
        );
    }

    public function collection()
    {
        return $this->products->values()->map(function ($product, $index) {
            $row = [$index + 1];
            foreach ($this->selectedColumns as $col) {
                if ($col === 'is_hidden_app') {
                    $row[] = (int) $product->is_hidden_app === 1 ? 'Hiển thị' : 'Ẩn';
                } elseif ($col === 'price') {
                    $row[] = number_format($product->price ?? 0, 0, ',', '.');
                } elseif ($col === 'quantity') {
                    $row[] = $product->quantity ?? 0;
                } else {
                    $row[] = $product->$col ?? '';
                }
            }
            return $row;
        });
    }

    public function headings(): array
    {
        $headings = ['STT'];
        foreach ($this->selectedColumns as $col) {
            $headings[] = self::COLUMN_MAP[$col] ?? $col;
        }
        return $headings;
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        $lastCol = $sheet->getHighestColumn();

        // Header style
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '667eea'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => '000000'],
                ],
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(25);

        // Borders for all data cells
        $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'dee2e6'],
                ],
            ],
        ]);

        // Stripe rows
        for ($i = 2; $i <= $lastRow; $i++) {
            if ($i % 2 === 0) {
                $sheet->getStyle("A{$i}:{$lastCol}{$i}")->applyFromArray([
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'f8f9fa'],
                    ],
                ]);
            }
        }

        // Center STT column
        $sheet->getStyle("A2:A{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Right-align price column if present
        $priceIndex = array_search('price', $this->selectedColumns);
        if ($priceIndex !== false) {
            $colLetter = chr(ord('B') + $priceIndex);
            $sheet->getStyle("{$colLetter}2:{$colLetter}{$lastRow}")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        // Center status column if present
        $statusIndex = array_search('is_hidden_app', $this->selectedColumns);
        if ($statusIndex !== false) {
            $colLetter = chr(ord('B') + $statusIndex);
            $sheet->getStyle("{$colLetter}2:{$colLetter}{$lastRow}")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        return [];
    }

    public function columnWidths(): array
    {
        $widths = ['A' => 6];
        $letters = range('B', 'Z');
        foreach ($this->selectedColumns as $i => $col) {
            $widths[$letters[$i]] = self::COLUMN_WIDTHS[$col] ?? 20;
        }
        return $widths;
    }

    public function title(): string
    {
        return 'Danh sách sản phẩm';
    }
}
