<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\ProductsTemplateExport;
use App\Imports\ProductsImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');
    }

    public function getProducts()
    {
        return DataTables::of(Product::with('creator')->whereNull('deleted_at'))
            ->addColumn('avatar', function ($product) {
                $img = $product->image
                    ? asset('storage/' . $product->image)
                    : 'https://ui-avatars.com/api/?name=' . urlencode($product->name) . '&color=7F9CF5&background=EBF4FF';
                return '<img src="' . $img . '" class="avatar avatar-sm rounded-circle">';
            })
            ->addColumn('stock_status', function ($product) {
                if ($product->stock_quantity <= 0) {
                    return '<span class="badge badge-sm bg-gradient-secondary">Out of Stock</span>';
                } elseif ($product->stock_quantity <= $product->min_stock_quantity) {
                    return '<span class="badge badge-sm bg-gradient-warning">Low Stock</span>';
                } else {
                    return '<span class="badge badge-sm bg-gradient-success">In Stock</span>';
                }
            })
            ->addColumn('creator_name', function ($product) {
                return $product->creator ? $product->creator->name : '—';
            })
            ->addColumn('actions', function ($product) {
                return '
                    <a href="javascript:;" class="edit-btn text-secondary" data-id="'.$product->id.'">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="javascript:;" class="delete-btn text-secondary ms-2" data-id="'.$product->id.'" data-name="'.htmlspecialchars($product->name).'">
                        <i class="fas fa-trash text-danger"></i>
                    </a>
                ';
            })
            ->rawColumns(['avatar', 'stock_status', 'actions'])
            ->make(true);
    }


    public function store(Request $request)
    {
        $request->validate([
            'barcode' => 'required|unique:products',
            'name' => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0|gt:purchase_price',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_quantity' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'barcode' => $request->barcode,
            'name' => $request->name,
            'purchase_price' => $request->purchase_price,
            'sale_price' => $request->sale_price,
            'image' => $imagePath,
            'stock_quantity' => $request->stock_quantity,
            'min_stock_quantity' => $request->min_stock_quantity,
            'category' => $request->category,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id()
        ]);

        return response()->json(['success' => true]);
    }

    public function edit(Product $product)
    {
        // Ensure image is a full URL for the frontend
        $product->image = $product->image ? asset('storage/' . $product->image) : null;
        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'barcode' => 'required|unique:products,barcode,' . $product->id,
            'name' => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'sale_price' => 'required|numeric|min:0|gt:purchase_price',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_quantity' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'barcode' => $request->barcode,
            'name' => $request->name,
            'purchase_price' => $request->purchase_price,
            'sale_price' => $request->sale_price,
            'image' => $imagePath,
            'stock_quantity' => $request->stock_quantity,
            'min_stock_quantity' => $request->min_stock_quantity,
            'category' => $request->category,
            'updated_by' => auth()->id()
        ]);

        // Re-fetch the updated product with full image URL
        $updatedProduct = Product::find($product->id);
        $updatedProduct->image = $updatedProduct->image ? asset('storage/' . $updatedProduct->image) : null;

        return response()->json(['success' => true, 'product' => $updatedProduct]);
    }

    public function destroy(Product $product)
    {
        // Delete associated image file if it exists
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return response()->json(['success' => true]);
    }

    // --- Import Related Methods ---

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240', // 10MB max
        ]);

        try {
            // Create an instance of the import class
            $import = new ProductsImport();

            // Import the file (this will call the model() method for each row)
            $import->import($request->file('file'));

            // After import, get valid products and errors
            $validProducts = $import->getValidProducts();
            $errors = $import->getErrors();

            $response = [
                'success' => true,
                'message' => 'Import completed.',
                'valid_count' => count($validProducts),
                'error_count' => count($errors),
            ];

            // If there are errors, generate an error report
            if (count($errors) > 0) {
                $fileName = 'import_errors_' . date('Y-m-d_H-i-s') . '.xlsx';
                $filePath = 'imports/' . $fileName; // Path relative to storage/app/public

                try {
                    // Generate and store the error report Excel file
                    Excel::store(new \App\Exports\ProductImportErrorsExport($errors), $filePath, 'public');
                    $response['error_report_path'] = $filePath; // Path for frontend
                    $response['message'] .= ' Some products failed validation. An error report is available.';
                } catch (\Exception $e) {
                    \Log::error("Failed to generate import error report: " . $e->getMessage());
                    $response['message'] .= ' Some products failed validation. (Could not generate error report)';
                }
            }

            // Save valid products *after* processing errors and generating report
            if (count($validProducts) > 0) {
                $import->saveValidProducts(); // Use the method in the import class
            }

            // Refine success message based on outcome
            if (count($validProducts) > 0 && count($errors) === 0) {
                $response['message'] = 'All products imported successfully.';
            } elseif (count($validProducts) === 0 && count($errors) === 0) {
                 $response['message'] = 'No data found in the file or file format is incorrect.';
            }

            return response()->json($response);

        } catch (\Exception $e) {
            \Log::error("Product Import Failed: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred during import. Please check the file format and try again.'
            ], 500); // Internal Server Error
        }
    }

    /**
     * Download the product import template Excel file.
     *
     * @return BinaryFileResponse
     */
    public function downloadTemplate()
    {
        $fileName = 'products_import_template.xlsx';
        return Excel::download(new \App\Exports\ProductsTemplateExport(), $fileName);
    }

    /**
     * Download a previously generated error report.
     *
     * @param string $fileName
     * @return BinaryFileResponse
     */
    public function downloadErrorReport(string $fileName)
    {
        // Sanitize filename to prevent directory traversal
        $sanitizedFileName = basename($fileName);
        $path = 'imports/' . $sanitizedFileName;

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path, $sanitizedFileName);
        } else {
            abort(434, 'Error report not found.'); // Or 404
        }
    }

    /**
     * Export all products to an Excel file.
     *
     * @return BinaryFileResponse
     */
    public function export()
    {
        $fileName = 'products_export_' . date('Y-m-d_H-i-s') . '.xlsx';
        return Excel::download(new ProductsExport, $fileName);
    }
}