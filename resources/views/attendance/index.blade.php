@extends('layouts.app')

@section('title', 'My Attendance History')

@section('content')
<div class="container-fluid py-4">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-calendar-check me-2 text-primary"></i>My Attendance History</h1>
        <!-- Add filters if needed -->
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table id="attendance-history-table" class="table table-striped align-items-center mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Clock In</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Clock Out</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total Worked</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Breaks</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Lateness (mins)</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                        <!-- <th class="text-secondary opacity-7 text-center">Actions</th> --> <!-- Detail view or export -->
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function () {
    const table = $('#attendance-history-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: '{{ route("attendance.data") }}', // You need to implement this in AttendanceController
        columns: [
            { data: 'date' },
            { data: 'clock_in_time' },
            { data: 'clock_out_time' },
            {
                data: 'total_worked_minutes',
                render: function(data, type, row) {
                    if (type === 'display' || type === 'filter') {
                        const hours = Math.floor(data / 60);
                        const minutes = data % 60;
                        return `${hours}h ${minutes}m`;
                    }
                    return data; // For sorting
                }
            },
            {
                data: 'break_duration_minutes',
                 render: function(data, type, row) {
                    if (type === 'display' || type === 'filter') {
                        const hours = Math.floor(data / 60);
                        const minutes = data % 60;
                        return `${hours}h ${minutes}m`;
                    }
                    return data; // For sorting
                }
            },
            { data: 'late_arrival_minutes' },
            {
                data: 'is_completed',
                render: function(data, type, row) {
                    if (data) { // is_completed is true
                        return '<span class="badge badge-sm bg-gradient-secondary">Completed</span>';
                    } else if (row.is_on_break) {
                        return '<span class="badge badge-sm bg-gradient-warning">On Break</span>';
                    } else if (row.is_clocked_in) {
                        return '<span class="badge badge-sm bg-gradient-success">Clocked In</span>';
                    } else {
                        return '<span class="badge badge-sm bg-gradient-info">Pending</span>'; // Or adjust status logic
                    }
                },
                orderable: false,
                searchable: false
            }
        ],
        order: [[0, 'desc']], // Default sort by date descending
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search attendance records...",
            lengthMenu: "_MENU_ records per page",
            paginate: { next: '›', previous: '‹' }
        }
    });
});
</script>
@endpush