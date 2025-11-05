@extends('layouts.app')

@section('title', 'Overtime Requests')

@section('content')
<div class="container-fluid py-4">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-clock me-2 text-primary"></i>Overtime Requests</h1>
        <!-- Optional: Filters or search -->
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table id="overtime-requests-table" class="table align-items-center mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">From</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">To</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Duration</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Reason</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Processed By</th>
                        <th class="text-secondary opacity-7 text-center">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Deny Overtime Request Modal -->
<div class="modal fade" id="denyOvertimeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="denyOvertimeForm">
                @csrf
                <input type="hidden" name="overtime_request_id" id="deny_overtime_request_id">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="denyOvertimeModalLabel">Deny Overtime Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="admin_note" class="form-label fw-semibold">Admin Note (Optional)</label>
                        <textarea class="form-control" id="admin_note" name="admin_note" rows="3" placeholder="Reason for denial..."></textarea>
                        <div class="error-feedback" id="error-admin_note"></div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn bg-gradient-danger" id="btnDenyOvertime">Deny Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <style>
        .error-feedback {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 3px;
        }
    </style>
@endpush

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
    const table = $('#overtime-requests-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: '{{ route("overtime.requests.data") }}',
        columns: [
            {  data: 'user_name' },
            {  data: 'date' },
            {  data: 'requested_from' },
            {  data: 'requested_to' },
            {  data: 'duration' },
            {  data: 'reason' },
            {  data: 'status_badge', orderable: false, searchable: false },
            {  data: 'processor_name' },
            {
                data:  'id',
                render: function(data, type, row) {
                    if (row.status === 'pending') {
                        return `
                            <button class="btn btn-sm btn-success approve-btn me-2" data-id="${data}">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-sm btn-danger deny-btn" data-id="${data}">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                    } else {
                        return '—';
                    }
                },
                orderable: false,
                searchable: false
            }
        ],
        order: [[1, 'desc']], // Default sort by date descending
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search requests...",
            lengthMenu: "_MENU_ requests per page",
            paginate: { next: '›', previous: '‹' }
        }
    });

    // --- Approve Overtime Request ---
    $(document).on('click', '.approve-btn', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Approve Request?',
            text: "This will approve the overtime request.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, approve it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('{{ route("overtime.requests.approve", ":id") }}'.replace(':id', id), {})
                    .done(function(res) {
                        if(res.success) {
                            Swal.fire('Approved!', res.message, 'success');
                            table.ajax.reload();
                        } else {
                            Swal.fire('Oops...', res.message || 'Something went wrong!', 'error');
                        }
                    })
                    .fail(function() {
                         Swal.fire('Error!', 'Failed to approve request. Please try again.', 'error');
                    });
            }
        });
    });

    // --- Deny Overtime Request ---
    $(document).on('click', '.deny-btn', function () {
        const id = $(this).data('id');
        $('#deny_overtime_request_id').val(id);
        $('#denyOvertimeForm')[0].reset();
        $('.error-feedback').text('');
        $('#denyOvertimeModal').modal('show');
    });

    $('#denyOvertimeForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('#btnDenyOvertime');
        const originalText = $btn.html();
        $btn.prop('disabled', true).text('Denying...');

        const formData = $(this).serialize();
        const id = $('#deny_overtime_request_id').val();

        $.ajax({
            url: '{{ route("overtime.requests.deny", ":id") }}'.replace(':id', id),
            method: 'POST',
             formData,
            success: function(response) {
                if(response.success) {
                    $('#denyOvertimeModal').modal('hide');
                    Swal.fire('Denied!', response.message, 'success');
                    table.ajax.reload();
                } else {
                    Swal.fire('Oops...', response.message || 'Something went wrong!', 'error');
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    $('.error-feedback').text('');
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $('#error-' + key).text(value[0]);
                    });
                } else {
                     Swal.fire('Error!', 'Failed to deny request. Please try again.', 'error');
                }
            },
            complete: function() {
                $btn.prop('disabled', false).text(originalText);
            }
        });
    });
    // --- End Deny Overtime Request ---
});
</script>
@endpush