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
                        <th class="text-secondary opacity-7 text-center">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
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

                            <label class="form-label mt-3 fw-semibold">Hourly Rate ($)</label>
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
                    // Define color mapping (match Argon badge classes)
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
                    return rate ? `$${parseFloat(rate).toFixed(2)}` : '—';
                },
                name: 'hourly_rate' 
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

    $('#createUserBtn').on('click', () => {
        resetForm();
        $('#modalTitle').text('Add User');
        $('#userForm').attr('data-action', 'create');
        $('#userModal').modal('show');
    });

    // Edit
    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        resetForm();

        $.get(`/users/${id}/edit`, user => {
            $('[name="name"]').val(user.name);
            $('[name="email"]').val(user.email);
            $('[name="hourly_rate"]').val(user.hourly_rate);

            // Disable or hide role selection if the user edits their own account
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


    // Delete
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
                    },
                    error: () => Swal.fire('Error', 'Failed to delete user.', 'error')
                });
            }
        });
    });

    // Save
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

    function clearErrors() {
        $('.error-feedback').text('');
        $('.form-control').removeClass('is-invalid');
    }

    function displayErrors(errors) {
        $.each(errors, (field, msgs) => {
            $(`.error-${field}`).text(msgs[0]);
            $(`[name="${field}"]`).addClass('is-invalid');
        });
    }
});
</script>
@endpush