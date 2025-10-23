<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ProductsTemplateExport implements FromArray, WithHeadings, WithTitle
{
    /**
    * Sample data for the template.
    *
    * @return array
    */
    public function array(): array
    {
        return [
            // Example Row 1
            [
                '123456789012', // barcode
                'Example Notebook', // name
                '5.50', // purchase_price
                '8.99', // sale_price
                '100', // stock_quantity
                '10', // min_stock_quantity
                'Stationery', // category
            ],
            // Example Row 2
            [
                '987654321098',
                'Premium Pen',
                '1.25',
                '2.50',
                '250',
                '20',
                'Writing Instruments',
            ]
        ];
    }

    /**
    * Column headers for the template.
    *
    * @return array
    */
    public function headings(): array
    {
        return [
            'barcode',
            'name',
            'purchase_price',
            'sale_price',
            'stock_quantity',
            'min_stock_quantity',
            'category',
        ];
    }

    /**
     * Sheet title.
     *
     * @return string
     */
    public function title(): string
    {
        return 'Products_Template';
    }
}