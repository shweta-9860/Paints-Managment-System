<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class ProductImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    public function model(array $row)
    {
        return new Product([
            'product_name'   => $row['product_name'],
            'sku'            => $row['sku'],
            'brand'          => $row['brand'],
            'category'       => $row['category'],
            'hsn_code'       => $row['hsn_code'] ?? null,
            'gst_rate'       => $row['gst_rate'] ?? 0,
            'mrp'             => $row['mrp'],
            'unit'            => $row['unit'] ?? 'Piece',
            'purchase_price'  => $row['purchase_price'],
            'selling_price'   => $row['selling_price'],
            'stock_quantity'  => $row['stock_quantity'] ?? 0,
            'min_stock'       => $row['min_stock'] ?? 0,
        ]);
    }

    public function rules(): array
    {
        return [
            '*.product_name' => ['required', 'string', 'max:255'],

            '*.sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku'),
            ],

            '*.brand' => ['required', 'string', 'max:255'],
            '*.category' => ['required', 'string', 'max:255'],

            '*.hsn_code' => ['nullable', 'string', 'max:50'],
            '*.gst_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],

            '*.mrp' => ['required', 'numeric', 'min:0'],
            '*.purchase_price' => ['required', 'numeric', 'min:0'],
            '*.selling_price' => ['required', 'numeric', 'min:0'],

            '*.unit' => ['nullable', 'string', 'max:50'],
            '*.stock_quantity' => ['nullable', 'numeric', 'min:0'],
            '*.min_stock' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            '*.product_name.required' => 'Product name is required.',
            '*.sku.required' => 'SKU is required.',
            '*.sku.unique' => 'This SKU already exists.',
            '*.brand.required' => 'Brand is required.',
            '*.category.required' => 'Category is required.',
            '*.mrp.required' => 'MRP is required.',
            '*.purchase_price.required' => 'Purchase price is required.',
            '*.selling_price.required' => 'Selling price is required.',
        ];
    }
}
