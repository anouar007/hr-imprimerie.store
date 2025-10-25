@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Today's Money -->
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Today's Money</p>
                                <h5 class="font-weight-bolder mb-0">
                                    ${{ number_format($stats['today_money'], 2) }}
                                    <span class="text-success text-sm font-weight-bolder">+55%</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Users -->
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Today's Users</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ number_format($stats['today_users']) }}
                                    <span class="text-success text-sm font-weight-bolder">+3%</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Clients -->
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">New Clients</p>
                                <h5 class="font-weight-bolder mb-0">
                                    +{{ number_format($stats['new_clients']) }}
                                    <span class="text-danger text-sm font-weight-bolder">-2%</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                <i class="ni ni-paper-diploma text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales -->
        <div class="col-xl-3 col-sm-6">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Sales</p>
                                <h5 class="font-weight-bolder mb-0">
                                    ${{ number_format($stats['sales_total'], 2) }}
                                    <span class="text-success text-sm font-weight-bolder">+5%</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Widget Row -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Today's Attendance</h6>
                    <p class="text-sm mb-0">
                        <i class="fa fa-info-circle me-1" aria-hidden="true"></i>
                        Your attendance status for {{ \Carbon\Carbon::today()->format('F j, Y') }}
                    </p>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                     <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Time</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="3">
                                        <div class="d-flex justify-content-center align-items-center" style="height: 100px;">
                                            <!-- This section will be dynamically updated by JS -->
                                            <div id="attendance-widget-content">
                                                <p class="text-sm text-muted">Loading attendance status...</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Attendance Widget Row -->

    <!-- Placeholder for future content -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Recent Activity</h6>
                </div>
                <div class="card-body p-3">
                    <p class="text-sm">No recent activity.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Action Modals (Optional, can be inline alerts too) -->
<div class="modal fade" id="confirmClockOutModal" tabindex="-1" aria-labelledby="confirmClockOutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmClockOutModalLabel">Confirm Clock Out</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to clock out for the day? This will finalize your attendance record.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn bg-gradient-danger" id="confirm-clockout-btn">Yes, Clock Out</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js  "></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js  "></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js  "></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js  "></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11  "></script>

<script>
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

$(function () {
    // --- Attendance Widget Logic ---
    function loadAttendanceWidget() {
        const $widgetContent = $('#attendance-widget-content');
        $widgetContent.html('<p class="text-sm text-muted">Loading attendance status...</p>');

        $.get('{{ route("attendance.status") }}') // We'll create this route/controller method
            .done(function(data) {
                // Example data structure expected from controller:
                // {
                //   status: 'clocked_in', // 'not_clocked_in', 'on_break', 'completed'
                //   clock_in_time: '09:15:00',
                //   break_start_time: '13:00:00',
                //   break_end_time: null,
                //   total_worked_formatted: '4h 25m'
                // }
                let html = '';

                if (data.status === 'not_clocked_in') {
                    html = `
                        <div class="text-center">
                            <p class="text-sm text-muted mb-2">You haven't clocked in yet.</p>
                            <button class="btn bg-gradient-success btn-sm mb-0" id="btn-clock-in">
                                <i class="fas fa-sign-in-alt me-1"></i> Clock In
                            </button>
                        </div>
                    `;
                } else if (data.status === 'clocked_in') {
                    html = `
                        <div class="d-flex align-items-center justify-content-between w-100 px-4">
                            <div>
                                <span class="badge badge-sm bg-gradient-success">Clocked In</span>
                                <p class="text-xs text-secondary mb-0 mt-1">Clocked In: <strong>${data.clock_in_time}</strong></p>
                                ${data.break_start_time ? `<p class="text-xs text-secondary mb-0">Break Started: <strong>${data.break_start_time}</strong></p>` : ''}
                            </div>
                            <div class="d-flex flex-column">
                                <button class="btn bg-gradient-warning btn-sm mb-2" id="btn-start-break">
                                    <i class="fas fa-mug-hot me-1"></i> Start Break
                                </button>
                                <button class="btn bg-gradient-danger btn-sm" id="btn-clock-out">
                                    <i class="fas fa-sign-out-alt me-1"></i> Clock Out
                                </button>
                            </div>
                        </div>
                    `;
                } else if (data.status === 'on_break') {
                     html = `
                        <div class="d-flex align-items-center justify-content-between w-100 px-4">
                            <div>
                                <span class="badge badge-sm bg-gradient-warning">On Break</span>
                                <p class="text-xs text-secondary mb-0 mt-1">Clocked In: <strong>${data.clock_in_time}</strong></p>
                                <p class="text-xs text-secondary mb-0">Break Started: <strong>${data.break_start_time}</strong></p>
                                <p class="text-xs text-secondary mb-0">Worked: <strong>${data.total_worked_formatted}</strong></p>
                            </div>
                            <div class="d-flex flex-column">
                                <button class="btn bg-gradient-success btn-sm mb-2" id="btn-end-break">
                                    <i class="fas fa-utensils me-1"></i> End Break
                                </button>
                                <button class="btn bg-gradient-danger btn-sm" id="btn-clock-out-break">
                                    <i class="fas fa-sign-out-alt me-1"></i> Clock Out
                                </button>
                           </div>
                        </div>
                    `;
                } else if (data.status === 'completed') {
                     html = `
                        <div class="text-center">
                            <span class="badge badge-sm bg-gradient-secondary">Day Completed</span>
                            <p class="text-xs text-secondary mb-0 mt-2">Clocked In: <strong>${data.clock_in_time}</strong></p>
                            <p class="text-xs text-secondary mb-0">Clocked Out: <strong>${data.clock_out_time}</strong></p>
                            <p class="text-xs text-secondary mb-0">Total Worked: <strong>${data.total_worked_formatted}</strong></p>
                            ${data.late_arrival_minutes > 0 ? `<p class="text-xs text-danger mb-0 mt-1"><i class="fas fa-exclamation-triangle me-1"></i> Late by ${data.late_arrival_minutes} minutes.</p>` : ''}
                        </div>
                    `;
                } else {
                    html = '<p class="text-sm text-danger">Error loading attendance data.</p>';
                }

                $widgetContent.html(html);

                // --- Re-attach event listeners after HTML update ---
                attachAttendanceListeners();
            })
            .fail(function() {
                 $widgetContent.html('<p class="text-sm text-danger">Failed to load attendance status.</p>');
            });
    }

    function attachAttendanceListeners() {
        $('#btn-clock-in').off('click').on('click', function() {
             $.post('{{ route("attendance.clockin") }}', { _token: $('meta[name="csrf-token"]').attr('content') })
                .done(function(res) {
                    if(res.success) {
                        Swal.fire('Success!', res.message, 'success');
                        loadAttendanceWidget(); // Refresh widget
                    } else {
                        Swal.fire('Oops...', res.message || 'Something went wrong!', 'error');
                    }
                })
                .fail(function(xhr) {
                     Swal.fire('Error!', 'Failed to clock in. Please try again.', 'error');
                     console.error("Clock In Error:", xhr);
                });
        });

        $('#btn-start-break').off('click').on('click', function() {
             $.post('{{ route("attendance.startbreak") }}', { _token: $('meta[name="csrf-token"]').attr('content') })
                .done(function(res) {
                    if(res.success) {
                        Swal.fire('Success!', res.message, 'success');
                        loadAttendanceWidget();
                    } else {
                        Swal.fire('Oops...', res.message || 'Something went wrong!', 'error');
                    }
                })
                .fail(function(xhr) {
                     Swal.fire('Error!', 'Failed to start break. Please try again.', 'error');
                     console.error("Start Break Error:", xhr);
                });
        });

         $('#btn-end-break').off('click').on('click', function() {
             $.post('{{ route("attendance.endbreak") }}', { _token: $('meta[name="csrf-token"]').attr('content') })
                .done(function(res) {
                    if(res.success) {
                        Swal.fire('Success!', res.message, 'success');
                        loadAttendanceWidget();
                    } else {
                        Swal.fire('Oops...', res.message || 'Something went wrong!', 'error');
                    }
                })
                .fail(function(xhr) {
                     Swal.fire('Error!', 'Failed to end break. Please try again.', 'error');
                     console.error("End Break Error:", xhr);
                });
        });

        $('#btn-clock-out, #btn-clock-out-break').off('click').on('click', function() {
            // Show confirmation modal
            const modal = new bootstrap.Modal(document.getElementById('confirmClockOutModal'));
            modal.show();
        });

        $('#confirm-clockout-btn').off('click').on('click', function() {
             const modal = bootstrap.Modal.getInstance(document.getElementById('confirmClockOutModal'));
            modal.hide();
             $.post('{{ route("attendance.clockout") }}', { _token: $('meta[name="csrf-token"]').attr('content') })
                .done(function(res) {
                    if(res.success) {
                        Swal.fire('Clocked Out!', res.message, 'success');
                        loadAttendanceWidget();
                    } else {
                        Swal.fire('Oops...', res.message || 'Something went wrong!', 'error');
                    }
                })
                .fail(function(xhr) {
                     Swal.fire('Error!', 'Failed to clock out. Please try again.', 'error');
                     console.error("Clock Out Error:", xhr);
                });
        });
    }

    // Initial load
    loadAttendanceWidget();
    // --- End Attendance Widget Logic ---
});
</script>
@endpush