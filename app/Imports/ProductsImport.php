<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    use Importable;

    private array $errors = [];
    private array $validProducts = [];

    /**
     * Process each row.
     *
     * @param array $row
     * @return null
     */
    public function model(array $row)
    {
        // Validate the current row data
        $validator = Validator::make($row, [
            'barcode' => 'required|unique:products,barcode',
            'name' => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0', // Basic check first
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_quantity' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
        ]);

        // Custom validation: sale_price > purchase_price
        if (!$validator->fails()) {
            $purchasePrice = floatval($row['purchase_price']);
            $salePrice = floatval($row['sale_price']);

            if ($salePrice <= $purchasePrice) {
                $validator->errors()->add('sale_price', 'The sale price must be greater than the purchase price.');
            }
        }

        if ($validator->fails()) {
            // If validation fails, store the error and the row data
            $this->errors[] = [
                'row' => $row, // Store the original row data
                'errors' => $validator->errors()->all() // Get all error messages for this row
            ];
            return null; // Don't create a model for this row
        } else {
            // If validation passes, store the validated data for later processing
            $this->validProducts[] = [
                'barcode' => $row['barcode'],
                'name' => $row['name'],
                'purchase_price' => $row['purchase_price'],
                'sale_price' => $row['sale_price'],
                'stock_quantity' => $row['stock_quantity'],
                'min_stock_quantity' => $row['min_stock_quantity'],
                'category' => $row['category'],
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
            return null; // We handle creation separately after import
        }
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getValidProducts(): array
    {
        return $this->validProducts;
    }

    /**
     * Save all valid products to the database.
     * This should be called after the import process is complete.
     *
     * @return void
     */
    public function saveValidProducts()
    {
        if (!empty($this->validProducts)) {
            // Use mass insert for efficiency
            Product::insert($this->validProducts);
        }
    }
}