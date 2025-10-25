@extends('layouts.app')

@section('title', 'Client Details')

@section('content')
<div class="container-fluid py-4">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user-friends me-2 text-primary"></i>Client Details</h1>
        <a href="{{ route('clients.index') }}" class="btn btn-light btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Back to Clients
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Client Info</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Name:</strong>
                            <span>{{ $client->name }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Email:</strong>
                            <span>{{ $client->email ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Phone:</strong>
                            <span>{{ $client->phone ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Address:</strong>
                            <span>{{ $client->address ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Membership Date:</strong>
                            <span>{{ $client->membership_date->format('Y-m-d') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Credit Limit:</strong>
                            <span>${{ number_format($client->credit_limit, 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Current Credit:</strong>
                            <span>${{ number_format($client->current_credit, 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Total Spent:</strong>
                            <span>${{ number_format($client->total_spent, 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Added By:</strong>
                            <span>{{ $client->creator->name ?? 'N/A' }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Payment History</h6>
                    <button class="btn btn-gradient btn-sm" id="btn-add-payment" data-client-id="{{ $client->id }}">
                        <i class="fas fa-plus me-1"></i> Add Payment
                    </button>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table id="payments-table" class="table align-items-center mb-0 w-100">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Amount</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Method</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Note</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Added By</th>
                                    <th class="text-secondary opacity-7 text-center">Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="paymentForm">
                @csrf
                <input type="hidden" name="client_id" id="client_id" value="{{ $client->id }}">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="paymentModalLabel">Add Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount ($) *</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="amount" name="amount" required>
                        <div class="error-feedback" id="error-amount"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Method *</label>
                        <select class="form-select" id="method" name="method" required>
                            <option value="">Select Method</option>
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="credit_card">Credit Card</option>
                        </select>
                        <div class="error-feedback" id="error-method"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Note</label>
                        <textarea class="form-control" id="note" name="note" rows="2"></textarea>
                        <div class="error-feedback" id="error-note"></div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn bg-gradient-primary" id="btnSavePayment">Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function () {
    const table = $('#payments-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: '{{ route("clients.payments.index", $client->id) }}',
        columns: [
            {  'payment_date', render: d => new Date(d).toLocaleDateString() },
            {  'amount', render: d => `$${parseFloat(d).toFixed(2)}` },
            {  'method' },
            {  'note' },
            {  'creator_name' },
            {
                 'id',
                render: function(data) {
                    return `
                        <a href="javascript:;" class="edit-btn text-secondary me-2" data-id="${data}"><i class="fas fa-edit"></i></a>
                        <a href="javascript:;" class="delete-btn text-danger" data-id="${data}"><i class="fas fa-trash"></i></a>
                    `;
                },
                orderable: false,
                searchable: false
            }
        ],
        order: [[0, 'desc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search payments...",
            lengthMenu: "_MENU_ payments per page",
            paginate: { next: '›', previous: '‹' }
        }
    });

    $('#btn-add-payment').on('click', function () {
        resetPaymentForm();
        $('#paymentModalLabel').text('Add Payment');
        $('#paymentModal').modal('show');
    });

    $('#paymentForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('#btnSavePayment');
        $btn.prop('disabled', true).text('Saving...');

        const formData = new FormData(this);
        const clientId = $('#client_id').val();
        const url = `/clients/${clientId}/payments`;

        $.ajax({
            url: url,
            method: 'POST',
             formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#paymentModal').modal('hide');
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
                $btn.prop('disabled', false).text('Save Payment');
            }
        });
    });

    function resetPaymentForm() {
        $('#paymentForm')[0].reset();
        $('.error-feedback').text('');
    }
});
</script>
@endpush