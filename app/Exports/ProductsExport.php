<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    /**
    * Return the collection of products to export.
    *
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Eager load creator for performance and to get creator name
        return Product::with('creator')->whereNull('deleted_at')->get();
    }

    /**
    * Define the column headings for the export.
    *
    * @return array
    */
    public function headings(): array
    {
        return [
            'ID',
            'Barcode',
            'Name',
            'Category',
            'Purchase Price',
            'Sale Price',
            'Stock Quantity',
            'Min Stock Quantity',
            'Description', // Add if your model has a description field
            'Added By (User ID)',
            'Added By (Username)',
            'Created At',
            'Updated At',
        ];
    }

    /**
    * Map each product model to a row in the spreadsheet.
    * This defines the data for each column.
    *
    * @param Product $product
    * @return array
    */
    public function map($product): array
    {
        return [
            $product->id,
            $product->barcode,
            $product->name,
            $product->category,
            $product->purchase_price,
            $product->sale_price,
            $product->stock_quantity,
            $product->min_stock_quantity,
            $product->description ?? '', // Handle potential null description
            $product->created_by,
            $product->creator?->name ?? 'N/A', // Get creator's name safely
            $product->created_at?->format('Y-m-d H:i:s') ?? '', // Format datetime
            $product->updated_at?->format('Y-m-d H:i:s') ?? '',
        ];
    }

    /**
    * Apply styles to the worksheet (e.g., bold headers).
    *
    * @param Worksheet $sheet
    * @return array
    */
    public function styles(Worksheet $sheet): array
    {
        return [
            // Style the first row (headers) as bold
            1 => ['font' => ['bold' => true]],
        ];
    }
}