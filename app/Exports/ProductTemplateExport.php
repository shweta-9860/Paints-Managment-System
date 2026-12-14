<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'product_name',
            'sku',
            'brand',
            'category',
            'hsn_code',
            'gst_rate',
            'mrp',
            'unit',
            'purchase_price',
            'selling_price',
            'stock_quantity',
            'min_stock',
        ];
    }

    public function array(): array
    {
        return [
            [
                'Asian Paints Royale',
                'PAINT001',
                'Asian Paints',
                'Interior Paint',
                '320910',
                18,
                1500,
                'Litre',
                1100,
                1300,
                20,
                5,
            ],
        ];
    }
}
