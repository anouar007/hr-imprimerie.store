@extends('layouts.app')

@section('title', 'Attendance History')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-primary mb-2">
                <i class="fas fa-calendar-check me-2"></i>Attendance History
            </h1>
            <p class="text-muted mb-0">Track your daily attendance records and working hours</p>
        </div>
        <div class="d-flex gap-3">
            <!-- Export Button -->
            <button class="btn btn-outline-primary d-flex align-items-center" id="export-btn">
                <i class="fas fa-download me-2"></i>Export
            </button>
            <!-- Refresh Button -->
            <button class="btn btn-primary d-flex align-items-center" id="refresh-btn">
                <i class="fas fa-sync-alt me-2"></i>Refresh
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-muted">Total Days</p>
                                <h5 class="font-weight-bolder mb-0 text-primary" id="total-days">0</h5>
                                <p class="text-xs mb-0 text-muted">All time records</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                <i class="fas fa-calendar-day text-white text-lg opacity-10"></i>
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
                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-muted">Avg. Hours/Day</p>
                                <h5 class="font-weight-bolder mb-0 text-success" id="avg-hours">0h 0m</h5>
                                <p class="text-xs mb-0 text-muted">This month</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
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
                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-muted">Late Days</p>
                                <h5 class="font-weight-bolder mb-0 text-warning" id="late-days">0</h5>
                                <p class="text-xs mb-0 text-muted">This month</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                                <i class="fas fa-exclamation-triangle text-white text-lg opacity-10"></i>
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
                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-muted">Total Earnings</p>
                                <h5 class="font-weight-bolder mb-0 text-info" id="total-earnings">0.00 MAD</h5>
                                <p class="text-xs mb-0 text-muted">All time</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                                <i class="fas fa-money-bill-wave text-white text-lg opacity-10"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Date Range</label>
                    <select class="form-select" id="date-range-filter">
                        <option value="all">All Time</option>
                        <option value="today">Today</option>
                        <option value="week" selected>This Week</option>
                        <option value="month">This Month</option>
                        <option value="last_month">Last Month</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>
                <div class="col-md-3" id="custom-date-range" style="display: none;">
                    <label class="form-label fw-semibold">Custom Range</label>
                    <div class="input-group">
                        <input type="date" class="form-control" id="start-date">
                        <input type="date" class="form-control" id="end-date">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select class="form-select" id="status-filter">
                        <option value="">All Status</option>
                        <option value="completed">Completed</option>
                        <option value="clocked_in">Clocked In</option>
                        <option value="on_break">On Break</option>
                        <option value="not_clocked_in">Not Clocked In</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Search</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="search-input" placeholder="Search records...">
                        <button class="btn btn-outline-secondary" type="button" id="clear-search">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pb-0">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Attendance Records</h6>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-sm text-muted" id="table-info">Loading records...</span>
                    <div class="spinner-border spinner-border-sm text-primary ms-2" id="loading-spinner" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="attendance-history-table" class="table table-hover align-items-center mb-0 w-100">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 ps-4">Date</th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Clock In</th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Clock Out</th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Total Worked</th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Breaks</th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Lateness</th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Earnings</th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Status</th>
                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be loaded via DataTables -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Record Details Modal -->
<div class="modal fade" id="recordDetailsModal" tabindex="-1" aria-labelledby="recordDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary" id="recordDetailsModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Attendance Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="record-details-content">
                <!-- Content will be loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border-radius: 12px;
    }
    
    .table > :not(caption) > * > * {
        padding: 1rem 0.75rem;
    }
    
    .badge-sm {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }
    
    .action-btn {
        padding: 0.25rem 0.5rem;
        border: none;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    
    .action-btn:hover {
        transform: translateY(-1px);
    }
    
    #loading-spinner {
        display: none;
    }
    
    .earnings-positive {
        color: #2dce89;
        font-weight: 600;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function () {
    // Get user's hourly rate (default to 10 MAD if not set)
    const hourlyRate = {{ auth()->user()->hourly_rate ?? 10.00 }};

    // Function to calculate earnings from minutes worked
    function calculateEarnings(minutes) {
        if (!minutes || minutes <= 0) return 0;
        const hours = minutes / 60;
        return hours * hourlyRate;
    }

    // Function to format earnings
    function formatEarnings(amount) {
        return amount.toFixed(2) + ' MAD';
    }

    // Initialize DataTable
    const table = $('#attendance-history-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: '{{ route("attendance.data") }}',
            data: function (d) {
                d.date_range = $('#date-range-filter').val();
                d.start_date = $('#start-date').val();
                d.end_date = $('#end-date').val();
                d.status = $('#status-filter').val();
                d.search = $('#search-input').val();
            }
        },
        columns: [
            { 
                data: 'date',
                render: function(data, type, row) {
                    if (type === 'display') {
                        const date = new Date(data);
                        return `
                            <div class="d-flex align-items-center">
                                <div class="icon-shape bg-light text-center me-3 rounded" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-calendar text-primary text-sm"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-sm">${date.toLocaleDateString('en-US', { weekday: 'short' })}</h6>
                                    <p class="text-xs text-muted mb-0">${date.toLocaleDateString()}</p>
                                </div>
                            </div>
                        `;
                    }
                    return data;
                }
            },
            { 
                data: 'clock_in_time',
                render: function(data, type, row) {
                    if (type === 'display') {
                        return data && data !== '—' ? 
                            `<span class="text-success fw-bold">${data}</span>` : 
                            '<span class="text-muted">—</span>';
                    }
                    return data;
                }
            },
            { 
                data: 'clock_out_time',
                render: function(data, type, row) {
                    if (type === 'display') {
                        return data && data !== '—' ? 
                            `<span class="text-danger fw-bold">${data}</span>` : 
                            '<span class="text-muted">—</span>';
                    }
                    return data;
                }
            },
            {
                data: 'total_worked_minutes',
                render: function(data, type, row) {
                    if (type === 'display' || type === 'filter') {
                        if (!data) return '<span class="text-muted">—</span>';
                        const hours = Math.floor(data / 60);
                        const minutes = data % 60;
                        return `<span class="fw-bold text-dark">${hours}h ${minutes}m</span>`;
                    }
                    return data;
                }
            },
            {
                data: 'break_duration_minutes',
                render: function(data, type, row) {
                    if (type === 'display' || type === 'filter') {
                        if (!data) return '<span class="text-muted">0h 0m</span>';
                        const hours = Math.floor(data / 60);
                        const minutes = data % 60;
                        return `<span class="text-warning">${hours}h ${minutes}m</span>`;
                    }
                    return data;
                }
            },
            {
                data: 'late_arrival_minutes',
                render: function(data, type, row) {
                    if (type === 'display' || type === 'filter') {
                        if (!data || data == 0) return '<span class="text-success">On Time</span>';
                        return `<span class="text-danger fw-bold">${data}m late</span>`;
                    }
                    return data;
                }
            },
            {
                data: 'total_worked_minutes',
                render: function(data, type, row) {
                    if (type === 'display' || type === 'filter') {
                        if (!data || data <= 0) return '<span class="text-muted">—</span>';
                        const earnings = calculateEarnings(data);
                        return `<span class="earnings-positive fw-bold">${formatEarnings(earnings)}</span>`;
                    }
                    return data;
                }
            },
            {
                data: 'is_completed',
                render: function(data, type, row) {
                    if (type === 'display') {
                        if (data) {
                            return '<span class="badge bg-secondary badge-sm">Completed</span>';
                        } else if (row.is_on_break) {
                            return '<span class="badge bg-warning badge-sm">On Break</span>';
                        } else if (row.is_clocked_in) {
                            return '<span class="badge bg-success badge-sm">Clocked In</span>';
                        } else {
                            return '<span class="badge bg-info badge-sm">Not Started</span>';
                        }
                    }
                    return data;
                }
            },
            {
                data: 'id',
                render: function(data, type, row) {
                    return `
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-sm btn-outline-primary action-btn view-record" 
                                    data-id="${data}" 
                                    title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    `;
                },
                orderable: false,
                searchable: false
            }
        ],
        order: [[0, 'desc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search records...",
            lengthMenu: "_MENU_",
            paginate: {
                next: '<i class="fas fa-chevron-right"></i>',
                previous: '<i class="fas fa-chevron-left"></i>'
            },
            info: "Showing _START_ to _END_ of _TOTAL_ records",
            infoEmpty: "No records available",
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
        },
        initComplete: function() {
            $('#loading-spinner').hide();
            updateTableInfo();
        },
        drawCallback: function() {
            updateTableInfo();
            attachRowEventListeners();
        }
    });

    // Update table information
    function updateTableInfo() {
        const info = table.page.info();
        $('#table-info').text(`Showing ${info.start + 1} to ${info.end} of ${info.recordsTotal} records`);
    }

    // Attach event listeners to table rows
    function attachRowEventListeners() {
        $('.view-record').off('click').on('click', function() {
            const recordId = $(this).data('id');
            viewRecordDetails(recordId);
        });
    }

    // View record details
    function viewRecordDetails(recordId) {
        $('#loading-spinner').show();
        
        // For now, show a simple message since we don't have the details endpoint
        $('#record-details-content').html(`
            <div class="text-center py-4">
                <i class="fas fa-info-circle fa-3x text-primary mb-3"></i>
                <h6>Record Details</h6>
                <p class="text-muted">Detailed view for record #${recordId}</p>
                <p class="small text-muted">This feature is under development.</p>
            </div>
        `);
        $('#recordDetailsModal').modal('show');
        $('#loading-spinner').hide();
    }

    // Date range filter change
    $('#date-range-filter').on('change', function() {
        if ($(this).val() === 'custom') {
            $('#custom-date-range').show();
        } else {
            $('#custom-date-range').hide();
            table.draw();
        }
    });

    // Filter event listeners
    $('#date-range-filter, #status-filter, #start-date, #end-date').on('change', function() {
        table.draw();
    });

    $('#search-input').on('keyup', function() {
        table.draw();
    });

    $('#clear-search').on('click', function() {
        $('#search-input').val('');
        table.draw();
    });

    // Refresh button
    $('#refresh-btn').on('click', function() {
        const $btn = $(this);
        const originalHtml = $btn.html();
        
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Refreshing...');
        
        table.ajax.reload(function() {
            $btn.prop('disabled', false).html(originalHtml);
            updateStats();
        }, false);
    });

    // Export button
    $('#export-btn').on('click', function() {
        Swal.fire({
            title: 'Export Records',
            text: 'Export feature will be available soon!',
            icon: 'info',
            confirmButtonColor: '#0d6efd'
        });
    });

    // Load stats
    function updateStats() {
        $.get('{{ route("attendance.stats") }}', function(data) {
            if (data.success) {
                $('#total-days').text(data.total_days);
                $('#avg-hours').text(data.avg_hours);
                $('#late-days').text(data.late_days);
                $('#total-earnings').text(data.total_earnings + ' MAD');
            }
        }).fail(function() {
            console.error('Failed to load attendance stats');
        });
    }

    // Initial stats load
    updateStats();
});
</script>
@endpush