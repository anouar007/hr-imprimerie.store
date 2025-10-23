class DataTableCRUD {
    constructor(config) {
        this.tableId = config.tableId;
        this.routes = config.routes;
        this.columns = config.columns;
        this.modalId = config.modalId;
        this.formId = config.formId;
        
        this.init();
    }
    
    init() {
        // Initialize DataTable
        this.table = $(this.tableId).DataTable({
            processing: true,
            serverSide: true,
            ajax: this.routes.data,
            columns: this.columns,
            responsive: true,
            pageLength: 10
        });
        
        // Bind events
        this.bindEvents();
    }
    
    bindEvents() {
        const self = this;
        
        // Create button
        $(`[data-create="${this.tableId}"]`).click(() => {
            self.showModal('create');
        });
        
        // Edit button (delegated)
        $(document).on('click', `.edit-btn[data-table="${this.tableId}"]`, function() {
            const id = $(this).data('id');
            self.editItem(id);
        });
        
        // Delete button (delegated)
        $(document).on('click', `.delete-btn[data-table="${this.tableId}"]`, function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            self.deleteItem(id, name);
        });
        
        // Form submission
        $(this.formId).submit((e) => {
            e.preventDefault();
            self.submitForm();
        });
    }
    
    showModal(action, id = null) {
        $(this.modalId).modal('show');
        // Reset form, set title, etc.
    }
    
    editItem(id) {
        // Fetch item data and populate form
    }
    
    deleteItem(id, name) {
        Swal.fire({
            title: 'Are you sure?',
            text: `Delete "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `${this.routes.base}/${id}`,
                    type: 'DELETE',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    success: (response) => {
                        Swal.fire('Deleted!', response.message, 'success');
                        this.table.ajax.reload();
                    }
                });
            }
        });
    }
    
    submitForm() {
        // Handle form submission with AJAX
    }
}