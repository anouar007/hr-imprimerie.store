@extends('layouts.app')

@section('title', 'Products Management')

@section('content')
<div class="container-fluid py-4">
    <div class="page-header">
        <h1><i class="fas fa-boxes me-2 text-primary"></i>Products Management</h1>
        @can('manage products')
        <div>
            <!-- Export Button -->
            @can('manage products') {{-- Optional: wrap if you want specific permission --}}
            <a href="{{ route('products.import-export.export') }}" class="btn btn-outline-info btn-sm me-2" target="_blank">
                <i class="fas fa-file-export me-1"></i> Export Products
            </a>
            @endcan

            <!-- Import Button triggers the modal -->
            <button class="btn btn-outline-primary btn-sm me-2" id="btn-import-product">
                <i class="fas fa-file-import me-1"></i> Import Products
            </button>
            <button class="btn btn-gradient btn-sm" id="btn-add-product">
                <i class="fas fa-plus me-1"></i> Add Product
            </button>
        </div>
        @endcan
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table id="products-table" class="table table-striped align-items-center mb-0 w-100">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Purchase</th>
                        <th>Sale</th>
                        <th>Stock</th>
                        <th>Min Stock</th>
                        <th>Status</th>
                        <th>Added By</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Product Modal (Existing) -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="productForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="product_id" id="product_id">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="productModalLabel">New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Barcode *</label>
                            <input type="text" class="form-control" id="barcode" name="barcode" required>
                            <div class="error-feedback" id="error-barcode"></div>

                            <label class="form-label mt-3 fw-semibold">Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="error-feedback" id="error-name"></div>

                            <label class="form-label mt-3 fw-semibold">Category *</label>
                            <input type="text" class="form-control" id="category" name="category" required>
                            <div class="error-feedback" id="error-category"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Purchase Price ($) *</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="purchase_price" name="purchase_price" required>
                            <div class="error-feedback" id="error-purchase_price"></div>

                            <label class="form-label mt-3 fw-semibold">Sale Price ($) *</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="sale_price" name="sale_price" required>
                            <div class="error-feedback" id="error-sale_price"></div>

                            <label class="form-label mt-3 fw-semibold">Stock Quantity *</label>
                            <input type="number" min="0" class="form-control" id="stock_quantity" name="stock_quantity" required>
                            <div class="error-feedback" id="error-stock_quantity"></div>

                            <label class="form-label mt-3 fw-semibold">Min Stock Alert *</label>
                            <input type="number" min="0" class="form-control" id="min_stock_quantity" name="min_stock_quantity" required>
                            <div class="error-feedback" id="error-min_stock_quantity"></div>

                            <label class="form-label mt-3 fw-semibold">Product Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="error-feedback" id="error-image"></div>
                            <div id="current-image" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Import Product Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="importForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="importModalLabel">Import Products</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Template Download Link -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Template:</label>
                        <div>
                            <a href="{{ route('products.import-export.download.template') }}" class="btn btn-outline-secondary btn-sm" target="_blank">
                                <i class="fas fa-download me-1"></i> Download Import Template
                            </a>
                        </div>
                        <div class="form-text mt-1">Download the template file to ensure correct column format.</div>
                    </div>

                    <!-- File Input -->
                    <!-- CRITICAL: Ensure name="file" is present -->
                    <div class="mb-3">
                        <label for="importFile" class="form-label fw-semibold">Select Excel/CSV File *</label>
                        <input type="file" class="form-control" id="importFile" name="file" accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">Supported formats: XLSX, XLS, CSV. Max size: 10MB.</div>
                        <div class="error-feedback" id="error-file"></div>
                    </div>

                    <!-- Result Message Area -->
                    <div id="importResultMessage" class="mt-3" style="display: none;">
                        <!-- Success/Error message will appear here -->
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient" id="btnImportSubmit">
                        <i class="fas fa-upload me-1"></i> Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

$(function () {
    const table = $('#products-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: '/products/data',
        columns: [
            {
                data: 'name', // Use 'name' as data source for rendering
                render: (data, type, row) => {
                    // Ensure row.image is a full URL from the controller
                    const imgSrc = row.image || '';
                    const img = imgSrc
                        ? `<img src="storage/${imgSrc}" class="avatar-product rounded-circle me-2">`
                        : `<div class="avatar avatar-sm rounded-circle bg-gradient-primary text-white d-flex align-items-center justify-content-center me-2">${row.name.charAt(0)}</div>`;
                    return `<div class="d-flex align-items-center">
                                ${img}
                                <div>
                                    <h6 class="mb-0">${row.name}</h6>
                                    <small class="text-muted">${row.barcode}</small>
                                </div>
                            </div>`;
                }
            },
            { data: 'category' },
            { data: 'purchase_price', render: d => `$${parseFloat(d).toFixed(2)}` },
            { data: 'sale_price', render: d => `$${parseFloat(d).toFixed(2)}` },
            { data: 'stock_quantity' },
            { data: 'min_stock_quantity' },
            { data: 'stock_status' }, // Assuming this is HTML from the backend
            { data: 'creator_name' },
            {
                data: 'id',
                render: (data, type, row) => `
                    <a href="#" class="text-primary edit-btn me-2" data-id="${data}"><i class="fas fa-edit"></i></a>
                    <a href="#" class="text-danger delete-btn" data-id="${data}" data-name="${row.name}"><i class="fas fa-trash"></i></a>
                `,
                orderable: false,
                searchable: false
            }
        ],
        order: [[1, 'asc']], // Default sort by name/category
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search products...",
            lengthMenu: "_MENU_ per page",
            paginate: { next: '›', previous: '‹' }
        }
    });

    // --- Import Product Functionality ---
    $('#btn-import-product').on('click', function () {
        // Reset modal form and messages on open
        $('#importForm')[0].reset();
        $('#error-file').text('');
        $('#importResultMessage').hide().html('');
        $('#importModal').modal('show');
    });

    $('#importForm').on('submit', function (e) {
        e.preventDefault();
        const $submitBtn = $('#btnImportSubmit');
        const originalHtml = $submitBtn.html();
        $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Importing...');

        // CRITICAL: Ensure FormData is constructed correctly from the form element
        const formData = new FormData(this);

        $.ajax({
            url: "{{ route('products.import-export.import') }}", // Ensure this route exists
            method: 'POST',
            data: formData, // Send the FormData object
            processData: false, // Crucial: Don't let jQuery process it
            contentType: false, // Crucial: Let the browser set the content-type
            success: function (response) {
                if(response.success) {
                    let message = `<strong>Success!</strong> ${response.message} (${response.valid_count} imported, ${response.error_count} errors).`;

                    $('#importResultMessage')
                        .removeClass('alert-danger').addClass('alert alert-success')
                        .html(message)
                        .show();

                    // --- FIXED PART FOR DOWNLOAD LINK ---
                    // If there are errors, offer to download the report
                    if (response.error_report_path) {
                        const fileName = response.error_report_path.split('/').pop();

                        // 1. Retrieve the base URL template from the meta tag (set in layouts/app.blade.php)
                        const baseUrlTemplate = $('meta[name="js-route-products-download-error-report"]').attr('content');

                        // 2. Encode the filename for URL safety
                        const encodedFileName = encodeURIComponent(fileName);

                        // 3. Replace the placeholder in the template with the encoded filename
                        // Using split/join is a safe way to avoid issues with slashes in the filename
                        const downloadUrl = baseUrlTemplate.split('__FILENAME__PLACEHOLDER__').join(encodedFileName);

                        // 4. Create the clickable link element
                        const downloadLink = `<a href="${downloadUrl}" class="alert-link ms-2">Download Error Report</a>`;
                        $('#importResultMessage').append(downloadLink);
                    }
                    // --- END FIXED PART ---

                    // Reload the table after a short delay
                    setTimeout(() => {
                         table.ajax.reload(null, false); // Reload without resetting pagination
                         $('#importModal').modal('hide');
                    }, 3000); // Give time to see the message

                } else {
                    $('#importResultMessage')
                        .removeClass('alert-success').addClass('alert alert-danger')
                        .html(`<strong>Error!</strong> ${response.message || 'Import failed.'}`)
                        .show();
                }
            },
            error: function (xhr) {
                console.error("Import error:", xhr);
                let errorMsg = 'An unexpected error occurred during import.';
                if (xhr.status === 422) {
                    errorMsg = xhr.responseJSON?.errors?.file?.[0] || 'File validation failed.';
                    $('#error-file').text(errorMsg);
                } else if (xhr.responseJSON?.message) {
                    errorMsg = xhr.responseJSON.message;
                }

                $('#importResultMessage')
                    .removeClass('alert-success').addClass('alert alert-danger')
                    .html(`<strong>Error!</strong> ${errorMsg}`)
                    .show();
            },
            complete: function () {
                $submitBtn.prop('disabled', false).html(originalHtml);
            }
        });
    });
    // --- End Import Product Functionality ---

    // Add Product
    $('#btn-add-product').on('click', () => {
        resetForm();
        $('#productModalLabel').text('New Product');
        $('#productModal').modal('show');
    });

    // Edit Product
    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        $.get(`/products/${id}/edit`, function (product) {
            resetForm();
            $('#product_id').val(product.id);
            $('#barcode').val(product.barcode);
            $('#name').val(product.name);
            $('#category').val(product.category);
            $('#purchase_price').val(product.purchase_price);
            $('#sale_price').val(product.sale_price);
            $('#stock_quantity').val(product.stock_quantity);
            $('#min_stock_quantity').val(product.min_stock_quantity);
            // Ensure product.image is a full URL from the controller
            if (product.image) {
                $('#current-image').html(`<img src="${product.image}" class="rounded" style="max-width: 100px; max-height: 100px;">`);
            }
            $('#productModalLabel').text('Edit Product');
            $('#productModal').modal('show');
        }).fail(() => Swal.fire('Error', 'Failed to load product.', 'error'));
    });

    // Delete Product
    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        Swal.fire({
            title: `Delete "${name}"?`,
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/products/${id}`,
                    method: 'DELETE',
                    success: () => {
                        Swal.fire('Deleted!', 'Product has been removed.', 'success');
                        table.ajax.reload(); // Reload the table
                    },
                    error: () => Swal.fire('Error!', 'Failed to delete product.', 'error')
                });
            }
        });
    });

    // Save Product (Create/Update)
    $('#productForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $(this).find('button[type="submit"]');
        const originalText = $btn.text();
        $btn.prop('disabled', true).text('Saving...');

        // CRITICAL: Ensure FormData is constructed correctly from the form element
        const formData = new FormData(this);
        const id = $('#product_id').val();
        const url = id ? `/products/${id}` : '/products';
        const method = id ? 'POST' : 'POST'; // Always POST, use _method for PUT

        if (id) {
            formData.append('_method', 'PUT'); // Spoof PUT method
        }

        $.ajax({
            url: url,
            method: method,
            data: formData, // Send the FormData object
            processData: false, // Crucial
            contentType: false, // Crucial
            success: function(response) {
                $('#productModal').modal('hide');
                Swal.fire('Success!', 'Product saved successfully.', 'success');
                table.ajax.reload(); // Reload the table
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Handle validation errors
                    $('.error-feedback').text('');
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $('#error-' + key).text(value[0]);
                    });
                } else {
                    Swal.fire('Error!', 'An error occurred.', 'error');
                }
            },
            complete: function() {
                $btn.prop('disabled', false).text(originalText);
            }
        });
    });

    function resetForm() {
        $('#productForm')[0].reset();
        $('#product_id').val('');
        $('#current-image').html('');
        $('.error-feedback').text('');
    }
});
</script>
@endpush