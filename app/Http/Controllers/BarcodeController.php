<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Response;

class BarcodeController extends Controller
{
    public function product(Product $product): Response
    {
        abort_if(empty($product->barcode), 404, 'Product barcode not found.');

        return $this->renderBarcode($product->barcode);
    }

    public function variant(ProductVariant $variant): Response
    {
        abort_if(empty($variant->barcode), 404, 'Variant barcode not found.');

        return $this->renderBarcode($variant->barcode);
    }

    
private function renderBarcode(string $code): Response
{
    $barcode = (new \Picqer\Barcode\Types\TypeCode128())
        ->getBarcode($code);

    $svg = (new \Picqer\Barcode\Renderers\SvgRenderer())
        ->render($barcode);

    // Remove UTF-8 BOM if present.
    $svg = preg_replace('/^\xEF\xBB\xBF/', '', $svg);

    // Remove XML declarations and DOCTYPE.
    $svg = preg_replace('/<\?xml[^?]*\?>/i', '', $svg);
    $svg = preg_replace('/<!DOCTYPE[^>]*>/i', '', $svg);

    // Remove leading and trailing whitespace.
    $svg = trim($svg);

    return response($svg, 200, [
        'Content-Type' => 'image/svg+xml; charset=UTF-8',
        'Cache-Control' => 'no-store, no-cache, must-revalidate',
    ]);
}

}
