<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::orderBy('id', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Product Name',
            'SKU',
            'Brand',
            'Category',
            'HSN Code',
            'GST Rate',
            'MRP',
            'Unit',
            'Purchase Price',
            'Selling Price',
            'Stock Quantity',
            'Minimum Stock',
            'Created At',
        ];
    }

    public function map($product): array
    {
        return [
            $product->id,
            $product->product_name,
            $product->sku,
            $product->brand,
            $product->category,
            $product->hsn_code,
            $product->gst_rate,
            $product->mrp,
            $product->unit,
            $product->purchase_price,
            $product->selling_price,
            $product->stock_quantity,
            $product->min_stock,
            $product->created_at,
        ];
    }
}
