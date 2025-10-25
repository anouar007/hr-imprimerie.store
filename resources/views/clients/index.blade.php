@extends('layouts.app')

@section('title', 'Clients Management')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <style>
        .avatar-product {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }
        .error-feedback {
            color: #e63946;
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user-friends me-2 text-primary"></i>Clients Management</h1>
        @can('manage clients')
        <button class="btn btn-gradient btn-sm mb-0" id="btn-add-client">
            <i class="fas fa-plus me-1"></i> Add Client
        </button>
        @endcan
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table id="clients-table" class="table align-items-center mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Client</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Email</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Phone</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Credit Limit</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Current Credit</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total Spent</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Added By</th>
                        <th class="text-secondary opacity-7 text-center">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Client Modal (Add/Edit) -->
<div class="modal fade" id="clientModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="clientForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="client_id" id="client_id">
                <div class="modal-header border-0 bg-light">
                    <h5 class="modal-title fw-bold text-dark" id="clientModalLabel">New Client</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                                <div class="error-feedback" id="error-name"></div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div class="error-feedback" id="error-email"></div>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone *</label>
                                <input type="text" class="form-control" id="phone" name="phone" required>
                                <div class="error-feedback" id="error-phone"></div>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label fw-semibold">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                                <div class="error-feedback" id="error-address"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="credit_limit" class="form-label fw-semibold">Credit Limit ($) *</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="credit_limit" name="credit_limit" required value="0.00">
                                <div class="error-feedback" id="error-credit_limit"></div>
                            </div>
                            <div class="mb-3">
                                <label for="current_credit" class="form-label fw-semibold">Current Credit ($)</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="current_credit" name="current_credit" readonly>
                                <div class="form-text">Automatically calculated based on transactions.</div>
                                <div class="error-feedback" id="error-current_credit"></div>
                            </div>
                            <div class="mb-3">
                                <label for="total_spent" class="form-label fw-semibold">Total Spent ($)</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="total_spent" name="total_spent" readonly>
                                <div class="form-text">Lifetime spending.</div>
                                <div class="error-feedback" id="error-total_spent"></div>
                            </div>
                            <div class="mb-3">
                                <label for="membership_date" class="form-label fw-semibold">Membership Date *</label>
                                <input type="date" class="form-control" id="membership_date" name="membership_date" required>
                                <div class="error-feedback" id="error-membership_date"></div>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label fw-semibold">Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <div class="error-feedback" id="error-image"></div>
                                <div id="current-image" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn bg-gradient-primary" id="btnSaveClient">
                        <i class="fas fa-save me-1"></i> Save Client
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
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

$(function () {
    const table = $('#clients-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: '{{ route("clients.data") }}',
        columns: [
            {
                data: 'name',
                render: function (data, type, row) {
                    const img = row.image 
                        ? `<img src="storage/${row.image}" class="avatar-product rounded-circle me-2">`
                        : `<div class="avatar avatar-sm rounded-circle bg-gradient-primary text-white d-flex align-items-center justify-content-center me-2">${row.name.charAt(0)}</div>`;
                    return `<div class="d-flex px-2 py-1">
                                <div>${img}</div>
                                <div class="my-auto">
                                    <h6 class="mb-0 text-sm">${row.name}</h6>
                                    <p class="text-xs text-secondary mb-0">${row.email}</p>
                                </div>
                            </div>`;
                }
            },
            { data: 'email' },
            { data: 'phone' },
            {
                data: 'credit_limit',
                render: function(data) {
                    return '$' + parseFloat(data).toFixed(2);
                }
            },
            {
                data: 'current_credit',
                render: function(data) {
                    return '$' + parseFloat(data).toFixed(2);
                }
            },
            {
                data: 'total_spent',
                render: function(data) {
                    return '$' + parseFloat(data).toFixed(2);
                }
            },
            { data: 'creator_name' },
            {
                data: 'id',
                render: function(data, type, row) {
                    return `
                        <a href="javascript:;" class="edit-btn text-secondary me-2" data-id="${data}">
                            <i class="fas fa-edit text-xs"></i>
                        </a>
                        <a href="javascript:;" class="delete-btn text-danger" data-id="${data}" data-name="${row.name}">
                            <i class="fas fa-trash text-xs"></i>
                        </a>
                    `;
                },
                orderable: false,
                searchable: false
            }
        ],
        order: [[1, 'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search clients...",
            lengthMenu: "_MENU_ clients per page",
            paginate: { next: '›', previous: '‹' }
        }
    });

    // --- Client CRUD ---

    $('#btn-add-client').on('click', function () {
        resetForm();
        $('#clientModalLabel').text('New Client');
        $('#clientModal').modal('show');
    });

    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        $.get(`/clients/${id}/edit`, function (client) {
            resetForm();
            $('#client_id').val(client.id);
            $('#name').val(client.name);
            $('#email').val(client.email);
            $('#phone').val(client.phone);
            $('#address').val(client.address);
            $('#credit_limit').val(client.credit_limit);
            $('#current_credit').val(client.current_credit);
            $('#total_spent').val(client.total_spent);
            $('#membership_date').val(client.membership_date);

            if (client.image) {
                $('#current-image').html(`<img src="${client.image}" class="avatar rounded" style="width:60px;height:60px;">`);
            }
            $('#clientModalLabel').text('Edit Client');
            $('#clientModal').modal('show');
        }).fail(function () {
            Swal.fire('Error', 'Failed to load client data.', 'error');
        });
    });

    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        Swal.fire({
            title: `Delete "${name}"?`,
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/clients/${id}`,
                    method: 'DELETE',
                    success: function(response) {
                        Swal.fire('Deleted!', response.message, 'success');
                        table.ajax.reload();
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to delete client.', 'error');
                    }
                });
            }
        });
    });

    $('#clientForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('#btnSaveClient');
        const originalText = $btn.text();
        $btn.prop('disabled', true).text('Saving...');

        const formData = new FormData(this);
        const id = $('#client_id').val();
        const url = id ? `/clients/${id}` : '/clients';
        const method = id ? 'POST' : 'POST';

        if (id) {
            formData.append('_method', 'PUT');
        }

        $.ajax({
            url: url,
            method: method,
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#clientModal').modal('hide');
                Swal.fire('Success!', response.message, 'success');
                table.ajax.reload();
            },
            error: function(xhr) {
                if (xhr.status === 422) {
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
        $('#clientForm')[0].reset();
        $('#client_id').val('');
        $('#current-image').html('');
        $('.error-feedback').text('');
    }
});
</script>
@endpush