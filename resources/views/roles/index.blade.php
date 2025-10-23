@extends('layouts.app')

@section('title', 'Role Management')

@section('content')
<div class="container-fluid py-4">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user-tag me-2 text-primary"></i>Role Management</h1>
        @can('manage roles')
        <button class="btn btn-gradient btn-sm" id="btn-add-role">
            <i class="fas fa-plus me-1"></i> Add Role
        </button>
        @endcan
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table id="roles-table" class="table table-striped align-items-center mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Guard</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Permissions</th>
                        <th class="text-secondary opacity-7 text-center">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Role Modal (Add/Edit) -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="roleForm">
                @csrf
                <input type="hidden" name="role_id" id="role_id">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="roleModalLabel">New Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Role Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="error-feedback text-danger small" id="error-name"></div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient" id="btnSaveRole">Save Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Permissions Modal -->
<div class="modal fade" id="permissionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form id="permissionsForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="role_id" id="perm_role_id">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="permissionsModalLabel">Manage Permissions for <span id="perm-role-name"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Permissions</label>
                        <div id="permissions-list" class="row">
                            <!-- Permissions checkboxes will be loaded dynamically -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient" id="btnSavePermissions">Save Permissions</button>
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
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

$(function () {
    const table = $('#roles-table').DataTable({
        processing: true,
        serverSide: false,
        responsive: true,
        ajax: '{{ route("roles.data") }}',
        columns: [
            { data: 'name' },
            { data: 'guard_name' },
            { data: 'permissions_count', orderable: false, searchable: false },
            {
                data: 'id',
                render: function(data, type, row) {
                    return `
                        <a href="javascript:;" class="edit-btn text-primary me-2" data-id="${data}"><i class="fas fa-edit"></i></a>
                        <a href="javascript:;" class="delete-btn text-danger me-2" data-id="${data}" data-name="${row.name}"><i class="fas fa-trash"></i></a>
                        <a href="javascript:;" class="permissions-btn text-warning" data-id="${data}" data-name="${row.name}"><i class="fas fa-key"></i> Permissions</a>
                    `;
                },
                orderable: false,
                searchable: false
            }
        ],
        order: [[0, 'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search roles...",
            lengthMenu: "_MENU_ roles per page",
            paginate: { next: '›', previous: '‹' }
        }
    });

    // --- Role CRUD ---

    $('#btn-add-role').on('click', function () {
        resetRoleForm();
        $('#roleModalLabel').text('New Role');
        $('#roleModal').modal('show');
    });

    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        $.get(`/roles/${id}/edit`, function (role) {
            resetRoleForm();
            $('#role_id').val(role.id);
            $('#name').val(role.name);
            $('#roleModalLabel').text('Edit Role');
            $('#roleModal').modal('show');
        }).fail(handleAjaxError);
    });

    $('#roleForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('#btnSaveRole');
        const originalText = $btn.text();
        $btn.prop('disabled', true).text('Saving...');

        const id = $('#role_id').val();
        const url = id ? `/roles/${id}` : '/roles';
        const method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            method: method,
            data: $(this).serialize(),
            success: function(response) {
                $('#roleModal').modal('hide');
                Swal.fire('Success!', response.message, 'success');
                table.ajax.reload();
            },
            error: function(xhr) {
                handleValidationError(xhr, 'error-');
            },
            complete: function() {
                $btn.prop('disabled', false).text(originalText);
            }
        });
    });

    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        Swal.fire({
            title: 'Delete Role?',
            text: `Are you sure you want to delete the role "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/roles/${id}`,
                    method: 'DELETE',
                    success: function(response) {
                        Swal.fire('Deleted!', response.message, 'success');
                        table.ajax.reload();
                    },
                    error: handleAjaxError
                });
            }
        });
    });

    function resetRoleForm() {
        $('#roleForm')[0].reset();
        $('#role_id').val('');
        $('.error-feedback').text('');
    }

    // --- Manage Permissions ---
    $(document).on('click', '.permissions-btn', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        loadPermissionsForRole(id, name);
    });

    function loadPermissionsForRole(roleId, roleName) {
        $.get(`/roles/${roleId}/permissions`, function(data) {
            $('#perm_role_id').val(data.role.id);
            $('#perm-role-name').text(roleName);
            $('#permissions-list').empty();

            const allPerms = data.all_permissions;
            const rolePerms = data.role_permissions;

            let html = '';
            for (const [id, name] of Object.entries(allPerms)) {
                const checked = rolePerms.includes(parseInt(id)) ? 'checked' : '';
                html += `
                    <div class="col-md-4 mb-2">
                        <div class="form-check">
                            <input class="form-check-input perm-checkbox" type="checkbox" value="${id}" id="perm_${id}" ${checked}>
                            <label class="form-check-label" for="perm_${id}">${name}</label>
                        </div>
                    </div>
                `;
            }
            if (html === '') {
                html = '<p class="text-muted">No permissions available.</p>';
            }
            $('#permissions-list').html(html);

            $('#permissionsModal').modal('show');
        }).fail(handleAjaxError);
    }

    $('#permissionsForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('#btnSavePermissions');
        const originalText = $btn.text();
        $btn.prop('disabled', true).text('Saving...');

        const roleId = $('#perm_role_id').val();
        const selectedPermIds = $('.perm-checkbox:checked').map(function() { return this.value; }).get();

        $.ajax({
            url: `/roles/${roleId}/permissions`,
            method: 'PUT',
            data: { permissions: selectedPermIds },
            success: function(response) {
                $('#permissionsModal').modal('hide');
                Swal.fire('Success!', response.message, 'success');
                table.ajax.reload();
            },
            error: handleAjaxError,
            complete: function() {
                $btn.prop('disabled', false).text(originalText);
            }
        });
    });

    // --- Utility Functions ---
    function handleValidationError(xhr, prefix = 'error-') {
        if (xhr.status === 422) {
            $('.' + prefix).text('');
            const errors = xhr.responseJSON.errors;
            $.each(errors, function(key, value) {
                $('#' + prefix + key).text(value[0]);
            });
            Swal.fire('Validation Error', 'Please check the form for errors.', 'warning');
        } else {
            handleAjaxError(xhr);
        }
    }

    function handleAjaxError(xhr) {
        console.error("AJAX Error:", xhr);
        let message = 'An unexpected error occurred.';
        if (xhr.responseJSON && xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
        }
        Swal.fire('Error!', message, 'error');
    }
});
</script>
@endpush