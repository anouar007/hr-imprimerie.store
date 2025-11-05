@extends('layouts.app')

@section('title', 'Users Management')

@section('content')
<div class="container-fluid py-4">
    <div class="page-header">
        <h1><i class="fas fa-users me-2 text-primary"></i>Users Management</h1>
        <button class="btn btn-gradient d-flex align-items-center gap-2" id="createUserBtn">
            <i class="fas fa-plus"></i>
            <span>Add User</span>
        </button>
    </div>

    <!-- Earnings Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-muted">Total Pending</p>
                                <h5 class="font-weight-bolder mb-0 text-warning" id="total-pending">0.00 MAD</h5>
                                <p class="text-xs mb-0 text-muted">All unpaid earnings</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                                <i class="fas fa-clock text-white text-lg opacity-10"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-muted">This Month</p>
                                <h5 class="font-weight-bolder mb-0 text-info" id="month-earnings">0.00 MAD</h5>
                                <p class="text-xs mb-0 text-muted">Current month earnings</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                                <i class="fas fa-calendar text-white text-lg opacity-10"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-muted">Last Month</p>
                                <h5 class="font-weight-bolder mb-0 text-success" id="last-month-earnings">0.00 MAD</h5>
                                <p class="text-xs mb-0 text-muted">Previous month earnings</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                <i class="fas fa-chart-bar text-white text-lg opacity-10"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-muted">Total Paid</p>
                                <h5 class="font-weight-bolder mb-0 text-primary" id="total-paid">0.00 MAD</h5>
                                <p class="text-xs mb-0 text-muted">All time payments</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                <i class="fas fa-money-bill-wave text-white text-lg opacity-10"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table id="usersTable" class="table align-middle table-hover w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Role</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Hourly Rate</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pending Earnings</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Last Payment</th>
                        <th class="text-secondary opacity-7 text-center">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="userForm" novalidate>
                @csrf
                <div class="modal-header border-0 bg-light">
                    <h5 class="modal-title fw-bold text-dark" id="modalTitle">Add User</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Name *</label>
                            <input type="text" class="form-control" name="name" required>
                            <div class="error-feedback error-name"></div>

                            <label class="form-label mt-3 fw-semibold">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                            <div class="error-feedback error-email"></div>

                            <label class="form-label mt-3 fw-semibold">Password *</label>
                            <input type="password" class="form-control" name="password" required>
                            <div class="error-feedback error-password"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Role *</label>
                            <select class="form-select" name="role" required>
                                <option value="">Select Role</option>
                                <option value="staff">Staff</option>
                                <option value="librarian">Librarian</option>
                                <option value="admin">Admin</option>
                            </select>
                            <div class="error-feedback error-role"></div>

                            <label class="form-label mt-3 fw-semibold">Hourly Rate (MAD)</label>
                            <input type="number" step="0.01" class="form-control" name="hourly_rate" value="10.00">
                            <div class="error-feedback error-hourly_rate"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient" id="saveBtn">
                        <i class="fas fa-save me-1"></i> Save User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Salary Payment Modal -->
<div class="modal fade" id="salaryPaymentModal" tabindex="-1" aria-labelledby="salaryPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="salaryPaymentForm" novalidate>
                @csrf
                <div class="modal-header border-0 bg-light">
                    <h5 class="modal-title fw-bold text-dark" id="salaryPaymentModalLabel">Process Salary Payment</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-money-bill-wave fa-3x text-success mb-3"></i>
                        <h6 class="fw-bold" id="userNameDisplay"></h6>
                        <p class="text-muted mb-0">Pending Earnings: <span class="fw-bold text-warning" id="pendingAmountDisplay">0.00 MAD</span></p>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Salary Period *</label>
                            <select class="form-select" name="salary_period_id" required>
                                <option value="">Select Period</option>
                                <!-- Options will be loaded dynamically -->
                            </select>
                            <div class="error-feedback error-salary_period_id"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Payment Amount (MAD) *</label>
                            <input type="number" step="0.01" class="form-control" name="net_pay" id="paymentAmount" required>
                            <div class="form-text">Calculated net pay</div>
                            <div class="error-feedback error-net_pay"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Total Hours Worked</label>
                            <input type="number" step="0.01" class="form-control" name="total_standard_hours" id="totalHours" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Overtime Hours</label>
                            <input type="number" step="0.01" class="form-control" name="total_overtime_hours" value="0">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Late Penalty (%)</label>
                            <input type="number" step="0.01" class="form-control" name="total_late_penalty_percentage" value="0" min="0" max="100">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Deductions (MAD)</label>
                            <input type="number" step="0.01" class="form-control" name="deductions" value="0">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Calculation Notes</label>
                            <textarea class="form-control" name="calculation_notes" rows="3" placeholder="Additional notes about this salary calculation..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="processSalaryBtn">
                        <i class="fas fa-check me-1"></i> Process Salary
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
$(function () {
    const table = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{ route('users.data') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            {
                data: 'role',
                render: function(role) {
                    const colorMap = {
                        'admin': 'bg-gradient-danger',
                        'librarian': 'bg-gradient-info',
                        'staff': 'bg-gradient-success',
                        'client': 'bg-gradient-secondary'
                    };
                    const colorClass = colorMap[role] || 'bg-gradient-secondary';
                    return `<span class="badge badge-sm ${colorClass}">${role.charAt(0).toUpperCase() + role.slice(1)}</span>`;
                },
                name: 'role'
            },
            { 
                data: 'hourly_rate', 
                render: function(rate) {
                    return rate ? `${parseFloat(rate).toFixed(2)} MAD` : '—';
                },
                name: 'hourly_rate' 
            },
            { 
                data: 'pending_earnings', 
                render: function(amount) {
                    if (!amount || amount <= 0) return '<span class="text-success">0.00 MAD</span>';
                    return `<span class="text-warning fw-bold">${parseFloat(amount).toFixed(2)} MAD</span>`;
                },
                name: 'pending_earnings' 
            },
            { 
                data: 'last_salary_date', 
                render: function(date) {
                    return date ? new Date(date).toLocaleDateString() : '—';
                },
                name: 'last_salary_date' 
            },
            { 
                data: 'actions', 
                name: 'actions', 
                orderable: false, 
                searchable: false 
            }
        ],
        order: [[1, 'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search users...",
            lengthMenu: "_MENU_ per page",
            paginate: { next: '›', previous: '‹' }
        }
    });

    // Load earnings summary
    function loadEarningsSummary() {
        $.get('{{ route("users.earnings-summary") }}', function(data) {
            if (data.success) {
                $('#total-pending').text(data.total_pending + ' MAD');
                $('#month-earnings').text(data.month_earnings + ' MAD');
                $('#last-month-earnings').text(data.last_month_earnings + ' MAD');
                $('#total-paid').text(data.total_paid + ' MAD');
            }
        });
    }

    // Load salary periods
    function loadSalaryPeriods() {
        $.get('{{ route("salary.periods.active") }}', function(periods) {
            const select = $('select[name="salary_period_id"]');
            select.empty().append('<option value="">Select Period</option>');
            periods.forEach(period => {
                select.append(`<option value="${period.id}">${period.name} (${period.start_date} to ${period.end_date})</option>`);
            });
        });
    }

    // Initial load
    loadEarningsSummary();
    loadSalaryPeriods();

    $('#createUserBtn').on('click', () => {
        resetForm();
        $('#modalTitle').text('Add User');
        $('#userForm').attr('data-action', 'create');
        $('#userModal').modal('show');
    });

    // Edit User
    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        resetForm();

        $.get(`/users/${id}/edit`, user => {
            $('[name="name"]').val(user.name);
            $('[name="email"]').val(user.email);
            $('[name="hourly_rate"]').val(user.hourly_rate);

            const currentUserId = "{{ auth()->id() }}";
            if (parseInt(currentUserId) === user.id) {
                $('[name="role"]').val(user.role).prop('disabled', true);
                $('[name="role"]').closest('div').find('.error-role').text('You cannot change your own role.');
            } else {
                $('[name="role"]').val(user.role).prop('disabled', false);
                $('[name="role"]').closest('div').find('.error-role').text('');
            }

            $('#modalTitle').text('Edit User');
            $('#userForm').attr('data-action', 'update').attr('data-id', id);
            $('#userModal').modal('show');
        }).fail(() => Swal.fire('Error', 'Failed to load user data.', 'error'));
    });

    // Process Salary Payment
    $(document).on('click', '.pay-btn', function () {
        const userId = $(this).data('id');
        const userName = $(this).data('name');
        const hourlyRate = $(this).data('hourly-rate');
        const pendingAmount = $(this).data('pending');

        $('#userNameDisplay').text(userName);
        $('#pendingAmountDisplay').text(pendingAmount + ' MAD');
        $('#paymentAmount').val(pendingAmount);
        $('#salaryPaymentForm').attr('data-user-id', userId);
        $('#salaryPaymentForm').attr('data-hourly-rate', hourlyRate);
        
        resetSalaryForm();
        loadSalaryPeriods();
        $('#salaryPaymentModal').modal('show');
    });

    // Calculate salary when period or hours change
    $(document).on('change', 'select[name="salary_period_id"], input[name="total_standard_hours"], input[name="total_overtime_hours"], input[name="total_late_penalty_percentage"], input[name="deductions"]', function() {
        calculateSalary();
    });

    function calculateSalary() {
        const hourlyRate = parseFloat($('#salaryPaymentForm').attr('data-hourly-rate')) || 0;
        const standardHours = parseFloat($('input[name="total_standard_hours"]').val()) || 0;
        const overtimeHours = parseFloat($('input[name="total_overtime_hours"]').val()) || 0;
        const latePenalty = parseFloat($('input[name="total_late_penalty_percentage"]').val()) || 0;
        const deductions = parseFloat($('input[name="deductions"]').val()) || 0;

        // Calculate gross pay (standard hours + overtime at 1.5x rate)
        const standardPay = standardHours * hourlyRate;
        const overtimePay = overtimeHours * hourlyRate * 1.5;
        let grossPay = standardPay + overtimePay;

        // Apply late penalty
        if (latePenalty > 0) {
            grossPay = grossPay * (1 - latePenalty / 100);
        }

        // Calculate net pay
        const netPay = Math.max(0, grossPay - deductions);

        // Update the payment amount
        $('#paymentAmount').val(netPay.toFixed(2));
    }

    // Load worked hours when period is selected
    $(document).on('change', 'select[name="salary_period_id"]', function() {
        const periodId = $(this).val();
        const userId = $('#salaryPaymentForm').attr('data-user-id');
        
        if (periodId && userId) {
            $.get(`/users/${userId}/worked-hours/${periodId}`, function(data) {
                if (data.success) {
                    $('input[name="total_standard_hours"]').val(data.total_hours.toFixed(2));
                    calculateSalary();
                }
            });
        }
    });

    // Process Salary Payment Form
    $('#salaryPaymentForm').on('submit', function (e) {
        e.preventDefault();
        const userId = $(this).attr('data-user-id');
        const formData = $(this).serialize();

        $.ajax({
            url: `/users/${userId}/process-salary`,
            type: 'POST',
            data: formData,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => {
                $('#processSalaryBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
                clearSalaryErrors();
            },
            success: res => {
                $('#salaryPaymentModal').modal('hide');
                Swal.fire('Success!', res.message, 'success');
                table.ajax.reload();
                loadEarningsSummary();
            },
            error: xhr => {
                if (xhr.status === 422) displaySalaryErrors(xhr.responseJSON.errors);
                else Swal.fire('Error!', 'Unexpected error occurred.', 'error');
            },
            complete: () => {
                $('#processSalaryBtn').prop('disabled', false).html('<i class="fas fa-check me-1"></i> Process Salary');
            }
        });
    });

    // Delete User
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
            confirmButtonText: 'Yes, delete'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/users/${id}`,
                    type: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: res => {
                        Swal.fire('Deleted!', res.message, 'success');
                        table.ajax.reload();
                        loadEarningsSummary();
                    },
                    error: () => Swal.fire('Error', 'Failed to delete user.', 'error')
                });
            }
        });
    });

    // Save User
    $('#userForm').on('submit', function (e) {
        e.preventDefault();
        const action = $(this).attr('data-action');
        const id = $(this).attr('data-id');
        const formData = $(this).serialize();

        $.ajax({
            url: action === 'create' ? "{{ route('users.store') }}" : `/users/${id}`,
            type: action === 'create' ? 'POST' : 'PUT',
            data: formData,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => {
                $('#saveBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
                clearErrors();
            },
            success: res => {
                $('#userModal').modal('hide');
                Swal.fire('Success!', res.message, 'success');
                table.ajax.reload();
                loadEarningsSummary();
            },
            error: xhr => {
                if (xhr.status === 422) displayErrors(xhr.responseJSON.errors);
                else Swal.fire('Error!', 'Unexpected error occurred.', 'error');
            },
            complete: () => {
                $('#saveBtn').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save User');
            }
        });
    });

    // Helpers
    function resetForm() {
        $('#userForm')[0].reset();
        clearErrors();
        $('#userForm').removeAttr('data-action data-id');
    }

    function resetSalaryForm() {
        $('#salaryPaymentForm')[0].reset();
        $('input[name="total_overtime_hours"]').val(0);
        $('input[name="total_late_penalty_percentage"]').val(0);
        $('input[name="deductions"]').val(0);
        clearSalaryErrors();
    }

    function clearErrors() {
        $('.error-feedback').text('');
        $('.form-control').removeClass('is-invalid');
    }

    function clearSalaryErrors() {
        $('.error-feedback').text('');
        $('#salaryPaymentForm .form-control').removeClass('is-invalid');
    }

    function displayErrors(errors) {
        $.each(errors, (field, msgs) => {
            $(`.error-${field}`).text(msgs[0]);
            $(`[name="${field}"]`).addClass('is-invalid');
        });
    }

    function displaySalaryErrors(errors) {
        $.each(errors, (field, msgs) => {
            $(`.error-${field}`).text(msgs[0]);
            $(`[name="${field}"]`).addClass('is-invalid');
        });
    }
});
</script>
@endpush