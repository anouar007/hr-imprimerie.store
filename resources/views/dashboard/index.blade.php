@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Enhanced Stat Cards Row -->
    <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card stat-card glass-card hover-lift">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Today's Revenue</p>
                                <h5 class="font-weight-bolder mb-0">
                                    $<span id="today-money">{{ number_format($stats['today_money'], 2) }}</span> MAD
                                    <span class="text-success text-sm font-weight-bolder" id="today-money-trend">+0%</span>
                                </h5>
                                <p class="text-xs mb-0 text-muted" id="today-money-detail">Live updates</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md pulse">
                                <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card stat-card glass-card hover-lift">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Active Users</p>
                                <h5 class="font-weight-bolder mb-0">
                                    <span id="today-users">{{ number_format($stats['today_users']) }}</span>
                                    <span class="text-success text-sm font-weight-bolder" id="today-users-trend">+0%</span>
                                </h5>
                                <p class="text-xs mb-0 text-muted" id="online-users">{{ $stats['online_users'] }} online now</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md pulse">
                                <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card stat-card glass-card hover-lift">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Staff Present</p>
                                <h5 class="font-weight-bolder mb-0">
                                    <span id="staff-present">{{ number_format($stats['staff_present']) }}</span>/<span id="total-staff">{{ number_format($stats['total_staff'] ?? 0) }}</span>
                                    <span class="text-success text-sm font-weight-bolder" id="staff-trend">+0%</span>
                                </h5>
                                <p class="text-xs mb-0 text-muted" id="staff-status">{{ $stats['staff_present'] > 0 ? 'Team active' : 'No staff clocked in' }}</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md pulse">
                                <i class="ni ni-single-02 text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card glass-card hover-lift">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Weekly Earnings</p>
                                <h5 class="font-weight-bolder mb-0">
                                    $<span id="weekly-salary">0.00</span> MAD
                                    <span class="text-success text-sm font-weight-bolder" id="weekly-trend">+0%</span>
                                </h5>
                                <p class="text-xs mb-0 text-muted" id="weekly-hours">0h 0m this week</p>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md pulse">
                                <i class="ni ni-chart-bar-32 text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Real-time Tracking & Activity Row -->
    <div class="row mt-4">
        <!-- Enhanced Tracking Time Card -->
        <div class="col-lg-8">
            <div class="card mb-4 glass-card">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h6><i class="fas fa-clock me-2 text-primary"></i>Live Time Tracking</h6>
                        <p class="text-sm mb-0">
                            <i class="fa fa-info-circle me-1" aria-hidden="true"></i>
                            Your attendance for <span id="current-date-display">{{ \Carbon\Carbon::today()->format('F j, Y') }}</span>
                        </p>
                    </div>
                    <div class="live-indicator">
                        <span class="badge bg-danger pulse" id="live-indicator">LIVE</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <!-- Left Column: Time Display -->
                        <div class="col-md-6 d-flex flex-column align-items-center justify-content-center border-end">
                            <!-- Enhanced Tracked Time Display -->
                            <div class="mb-4 text-center">
                                <h2 class="display-4 fw-bold text-gradient text-primary mb-0 futuristic-clock" id="tracked-time-display">00:00:00</h2>
                                <p class="text-sm mb-0" id="tracked-time-label">Time Tracked Today</p>
                                <div class="mt-2">
                                    <small class="text-xs text-muted" id="session-timer">Session: 0h 0m</small>
                                </div>
                            </div>

                            <!-- Enhanced Status Indicator -->
                            <div class="mb-4 text-center">
                                <span class="badge badge-lg bg-gradient-secondary" id="attendance-status-badge">Loading...</span>
                                <p class="text-sm text-muted mt-2 mb-0" id="attendance-status-detail">Checking your status...</p>
                            </div>
                        </div>

                        <!-- Right Column: Actions & Summary -->
                        <div class="col-md-6">
                            <!-- Enhanced Action Buttons -->
                            <div class="d-flex flex-column gap-3 mb-4" id="attendance-actions">
                                <p class="text-sm text-muted text-center">Loading actions...</p>
                            </div>

                            <!-- Enhanced Work Summary -->
                            <div class="work-summary-card">
                                <div class="card bg-light border-0">
                                    <div class="card-body p-3">
                                        <h6 class="card-title text-center mb-3">Today's Summary</h6>
                                        <div class="row text-center">
                                            <div class="col-6 mb-3">
                                                <div class="summary-item">
                                                    <p class="text-xs text-uppercase text-muted mb-1">Clocked In</p>
                                                    <h5 class="mb-0 fw-bold text-primary" id="summary-clock-in-time">--:--</h5>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <div class="summary-item">
                                                    <p class="text-xs text-uppercase text-muted mb-1">Worked</p>
                                                    <h5 class="mb-0 fw-bold text-success" id="summary-worked-time">0h 0m</h5>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="summary-item">
                                                    <p class="text-xs text-uppercase text-muted mb-1">Breaks</p>
                                                    <h5 class="mb-0 fw-bold text-warning" id="summary-break-time">0h 0m</h5>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="summary-item">
                                                    <p class="text-xs text-uppercase text-muted mb-1">Earnings</p>
                                                    <h5 class="mb-0 fw-bold text-info" id="summary-earnings">0.00 MAD</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Real-time Activity Feed -->
        <div class="col-lg-4">
            <div class="card glass-card h-100">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Live Activity Feed</h6>
                    <span class="badge bg-primary" id="activity-count">0</span>
                </div>
                <div class="card-body p-3">
                    <div class="activity-feed" id="activity-feed" style="max-height: 400px; overflow-y: auto;">
                        <div class="activity-item text-center py-3">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="text-sm text-muted mt-2 mb-0">Loading activities...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mt-4">
        <div class="col-md-3 mb-4">
            <div class="card glass-card text-center">
                <div class="card-body">
                    <div class="icon icon-shape bg-gradient-info shadow rounded-circle mx-auto mb-3">
                        <i class="ni ni-box-2 text-lg opacity-10"></i>
                    </div>
                    <h5 class="mb-1" id="products-count">{{ number_format($stats['products_count']) }}</h5>
                    <p class="text-sm text-muted mb-0">Total Products</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card glass-card text-center">
                <div class="card-body">
                    <div class="icon icon-shape bg-gradient-success shadow rounded-circle mx-auto mb-3">
                        <i class="ni ni-single-02 text-lg opacity-10"></i>
                    </div>
                    <h5 class="mb-1" id="clients-count">{{ number_format($stats['clients_count']) }}</h5>
                    <p class="text-sm text-muted mb-0">Total Clients</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card glass-card text-center">
                <div class="card-body">
                    <div class="icon icon-shape bg-gradient-warning shadow rounded-circle mx-auto mb-3">
                        <i class="ni ni-cart text-lg opacity-10"></i>
                    </div>
                    <h5 class="mb-1" id="sales-count">{{ number_format($stats['sales_count']) }}</h5>
                    <p class="text-sm text-muted mb-0">Total Sales</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card glass-card text-center">
                <div class="card-body">
                    <div class="icon icon-shape bg-gradient-danger shadow rounded-circle mx-auto mb-3">
                        <i class="ni ni-chart-bar-32 text-lg opacity-10"></i>
                    </div>
                    <h5 class="mb-1" id="revenue-total">${{ number_format($stats['sales_total'], 2) }} MAD</h5>
                    <p class="text-sm text-muted mb-0">Total Revenue</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include existing modals -->
@include('partials.attendance-modals')
@endsection

@push('styles')
<style>
    .hover-lift {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    }
    .pulse {
        animation: pulse 2s infinite;
    }
    .pulse-slow {
        animation: pulse 3s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    .activity-item {
        border-left: 3px solid #e9ecef;
        padding-left: 15px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    .activity-item:hover {
        border-left-color: #5e72e4;
        background-color: rgba(94, 114, 228, 0.05);
    }
    .activity-item.new {
        border-left-color: #2dce89;
        background-color: rgba(45, 206, 137, 0.05);
    }
    .text-gradient {
        background: linear-gradient(45deg, #5e72e4, #825ee4);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .tracking-active {
        color: #2dce89 !important;
        animation: pulse 1.5s infinite;
    }
    .work-summary-card .summary-item {
        padding: 8px 0;
    }
    .border-end {
        border-right: 1px solid #e9ecef;
    }
    .futuristic-btn {
        transition: all 0.3s ease;
        border: none;
        font-weight: 600;
        padding: 12px 20px;
    }
    .futuristic-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .glass-card-inner {
        background: rgba(248, 249, 250, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.3);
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
    let trackedTimeInterval = null;
    let currentTrackedSeconds = 0;

    // --- Real-Time Tracked Time Display ---
    function updateTrackedTimeDisplay() {
        $.get('{{ route("dashboard.tracked-time") }}')
            .done(function(data) {
                console.log('Tracked time data:', data);
                
                currentTrackedSeconds = data.total_seconds || 0;
                
                // Always display the current tracked time
                $('#tracked-time-display').text(data.tracked_time);
                
                if (data.is_clocked_in && !data.is_on_break) {
                    // Start real-time updating if clocked in and not on break
                    if (!trackedTimeInterval) {
                        startTrackedTimeCounter(currentTrackedSeconds);
                    }
                    $('#tracked-time-display').addClass('tracking-active');
                    $('#tracked-time-label').html('<i class="fas fa-play-circle text-success me-1"></i> Time Tracking Active');
                } else if (data.is_on_break) {
                    // Stop real-time updating when on break
                    if (trackedTimeInterval) {
                        clearInterval(trackedTimeInterval);
                        trackedTimeInterval = null;
                    }
                    $('#tracked-time-display').removeClass('tracking-active');
                    $('#tracked-time-label').html('<i class="fas fa-pause-circle text-warning me-1"></i> Time Paused (On Break)');
                } else {
                    // Not clocked in
                    if (trackedTimeInterval) {
                        clearInterval(trackedTimeInterval);
                        trackedTimeInterval = null;
                    }
                    $('#tracked-time-display').removeClass('tracking-active');
                    $('#tracked-time-label').html('<i class="fas fa-stop-circle text-secondary me-1"></i> Time Tracked Today');
                }
                
                // Update session timer
                updateSessionTimer(currentTrackedSeconds);
            })
            .fail(function(xhr) {
                console.error('Failed to fetch tracked time:', xhr);
                $('#tracked-time-label').html('<i class="fas fa-exclamation-triangle text-danger me-1"></i> Failed to load time data');
            });
    }

    function startTrackedTimeCounter(initialSeconds) {
        let seconds = initialSeconds;
        
        if (trackedTimeInterval) {
            clearInterval(trackedTimeInterval);
        }
        
        trackedTimeInterval = setInterval(function() {
            seconds++;
            updateTrackedTimeCounter(seconds);
        }, 1000);
        
        // Initial update
        updateTrackedTimeCounter(seconds);
    }

    function updateTrackedTimeCounter(totalSeconds) {
        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;
        
        const timeString = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        $('#tracked-time-display').text(timeString);
        
        // Update session timer
        updateSessionTimer(totalSeconds);
    }

    function updateSessionTimer(totalSeconds) {
        const sessionHours = Math.floor(totalSeconds / 3600);
        const sessionMinutes = Math.floor((totalSeconds % 3600) / 60);
        $('#session-timer').text(`Session: ${sessionHours}h ${sessionMinutes}m`);
        
        // Also update the worked time in summary
        $('#summary-worked-time').text(`${sessionHours}h ${sessionMinutes}m`);
        
        // Calculate earnings (assuming hourly rate of 10 MAD)
        const hourlyRate = 10.00;
        const earnings = (totalSeconds / 3600) * hourlyRate;
        $('#summary-earnings').text(earnings.toFixed(2) + ' MAD');
    }

    // Initial call and set interval for status updates
    updateTrackedTimeDisplay();
    setInterval(updateTrackedTimeDisplay, 30000);

    // --- Attendance Widget Logic ---
    function loadAttendanceWidget() {
        const $statusBadge = $('#attendance-status-badge');
        const $statusDetail = $('#attendance-status-detail');
        const $actionsContainer = $('#attendance-actions');

        $.get('{{ route("attendance.status") }}')
            .done(function(data) {
                if (data.status === 'not_clocked_in') {
                    $statusBadge.removeClass().addClass('badge badge-lg bg-gradient-secondary').text('Not Clocked In');
                    $statusDetail.text('Please clock in to start tracking your time.');
                    $actionsContainer.html(`
                        <button class="btn bg-gradient-success btn-lg d-flex align-items-center justify-content-center futuristic-btn" id="btn-clock-in">
                            <i class="fas fa-play-circle me-2"></i> Start Tracking
                        </button>
                    `);
                } else if (data.status === 'clocked_in') {
                    $statusBadge.removeClass().addClass('badge badge-lg bg-gradient-success').text('Clocked In');
                    $statusDetail.html(`Clocked in at <strong>${data.clock_in_time}</strong>`);
                    $actionsContainer.html(`
                        <button class="btn bg-gradient-warning btn-lg d-flex align-items-center justify-content-center futuristic-btn" id="btn-start-break">
                            <i class="fas fa-mug-hot me-2"></i> Start Break
                        </button>
                        <button class="btn bg-gradient-danger btn-lg d-flex align-items-center justify-content-center futuristic-btn" id="btn-clock-out">
                            <i class="fas fa-stop-circle me-2"></i> End Tracking
                        </button>
                    `);
                    $('#summary-clock-in-time').text(data.clock_in_time);
                } else if (data.status === 'on_break') {
                    $statusBadge.removeClass().addClass('badge badge-lg bg-gradient-warning').text('On Break');
                    $statusDetail.html(`Break started at <strong>${data.break_start_time}</strong>`);
                    $actionsContainer.html(`
                        <button class="btn bg-gradient-success btn-lg d-flex align-items-center justify-content-center futuristic-btn" id="btn-end-break">
                            <i class="fas fa-utensils me-2"></i> End Break
                        </button>
                        <button class="btn bg-gradient-danger btn-lg d-flex align-items-center justify-content-center futuristic-btn" id="btn-clock-out-break">
                            <i class="fas fa-stop-circle me-2"></i> End Tracking
                        </button>
                    `);
                }

                // Update summary information
                if (data.total_worked_formatted) {
                    $('#summary-worked-time').text(data.total_worked_formatted);
                }
                if (data.break_duration_formatted) {
                    $('#summary-break-time').text(data.break_duration_formatted);
                }

                // Re-attach event listeners
                attachAttendanceListeners();
            })
            .fail(function() {
                $statusBadge.removeClass().addClass('badge badge-lg bg-gradient-danger').text('Error');
                $statusDetail.text('Failed to load attendance status.');
                $actionsContainer.html('<p class="text-sm text-danger text-center">Failed to load actions</p>');
            });
    }

    // Flag to prevent multiple submissions
    let isSubmittingRequest = false;

    function attachAttendanceListeners() {
        // Remove existing listeners first to prevent duplicates
        $('#btn-clock-in').off('click').on('click', function() {
            const $btn = $(this);
            const originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Clocking In...');

            $.post('{{ route("attendance.clockin") }}', {})
                .done(function(res) {
                    if(res.success) {
                        Swal.fire('Success!', res.message, 'success');
                        loadAttendanceWidget();
                        updateTrackedTimeDisplay();
                    } else {
                        Swal.fire('Oops...', res.message || 'Something went wrong!', 'error');
                    }
                })
                .fail(function(xhr) {
                    Swal.fire('Error!', 'Failed to clock in. Please try again.', 'error');
                    console.error("Clock In Error:", xhr);
                })
                .always(function() {
                    $btn.prop('disabled', false).html(originalText);
                });
        });

        $('#btn-start-break').off('click').on('click', function() {
            const $btn = $(this);
            const originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Starting Break...');

            $.post('{{ route("attendance.startbreak") }}', {})
                .done(function(res) {
                    if(res.success) {
                        Swal.fire('Success!', res.message, 'success');
                        loadAttendanceWidget();
                        updateTrackedTimeDisplay();
                    } else {
                        Swal.fire('Oops...', res.message || 'Something went wrong!', 'error');
                    }
                })
                .fail(function(xhr) {
                    Swal.fire('Error!', 'Failed to start break. Please try again.', 'error');
                    console.error("Start Break Error:", xhr);
                })
                .always(function() {
                    $btn.prop('disabled', false).html(originalText);
                });
        });

        $('#btn-end-break').off('click').on('click', function() {
            const $btn = $(this);
            const originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Ending Break...');

            $.post('{{ route("attendance.endbreak") }}', {})
                .done(function(res) {
                    if(res.success) {
                        Swal.fire('Success!', res.message, 'success');
                        loadAttendanceWidget();
                        updateTrackedTimeDisplay();
                    } else {
                        Swal.fire('Oops...', res.message || 'Something went wrong!', 'error');
                    }
                })
                .fail(function(xhr) {
                    Swal.fire('Error!', 'Failed to end break. Please try again.', 'error');
                    console.error("End Break Error:", xhr);
                })
                .always(function() {
                    $btn.prop('disabled', false).html(originalText);
                });
        });

        $('#btn-clock-out, #btn-clock-out-break').off('click').on('click', function() {
            const modal = new bootstrap.Modal(document.getElementById('confirmClockOutModal'));
            modal.show();
        });

        $('#confirm-clockout-btn').off('click').on('click', function() {
            const modal = bootstrap.Modal.getInstance(document.getElementById('confirmClockOutModal'));
            modal.hide();
            const $btn = $(this);
            const originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Clocking Out...');

            $.post('{{ route("attendance.clockout") }}', {})
                .done(function(res) {
                    if(res.success) {
                        Swal.fire('Clocked Out!', res.message, 'success');
                        loadAttendanceWidget();
                        updateTrackedTimeDisplay();
                    } else {
                        Swal.fire('Oops...', res.message || 'Something went wrong!', 'error');
                    }
                })
                .fail(function(xhr) {
                    Swal.fire('Error!', 'Failed to clock out. Please try again.', 'error');
                    console.error("Clock Out Error:", xhr);
                })
                .always(function() {
                    $btn.prop('disabled', false).html(originalText);
                });
        });
    }

    // Initial load
    loadAttendanceWidget();

    // Refresh attendance every 60 seconds
    setInterval(loadAttendanceWidget, 60000);

    // --- Activity Feed ---
    function loadActivityFeed() {
        $.get('{{ route("dashboard.activity-feed") }}')
            .done(function(data) {
                const $activityFeed = $('#activity-feed');
                $activityFeed.empty();
                
                if (data.activities && data.activities.length > 0) {
                    $('#activity-count').text(data.activities.length);
                    
                    data.activities.forEach(function(activity) {
                        const activityClass = activity.is_new ? 'activity-item new' : 'activity-item';
                        const activityHtml = `
                            <div class="${activityClass}">
                                <div class="d-flex align-items-start">
                                    <div class="me-3">
                                        <i class="fas ${activity.icon} text-${activity.type} mt-1"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="text-sm mb-1">${activity.message}</p>
                                        <small class="text-muted">${activity.time}</small>
                                    </div>
                                    ${activity.is_new ? '<span class="badge badge-sm bg-success">New</span>' : ''}
                                </div>
                            </div>
                        `;
                        $activityFeed.append(activityHtml);
                    });
                } else {
                    $activityFeed.html(`
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                            <p class="text-muted">No recent activities</p>
                        </div>
                    `);
                }
            })
            .fail(function() {
                $('#activity-feed').html(`
                    <div class="text-center py-4">
                        <i class="fas fa-exclamation-triangle text-danger mb-2"></i>
                        <p class="text-danger">Failed to load activities</p>
                    </div>
                `);
            });
    }

    // Load activity feed
    loadActivityFeed();
    setInterval(loadActivityFeed, 60000); // Refresh every minute

    // --- Weekly Summary ---
    function loadWeeklySummary() {
        $.get('{{ route("dashboard.weekly-summary") }}')
            .done(function(data) {
                $('#weekly-salary').text(data.estimated_weekly_salary);
                $('#weekly-hours').text(data.weekly_hours_formatted + ' this week');
            })
            .fail(function() {
                console.error('Failed to load weekly summary');
            });
    }

    // Load weekly summary
    loadWeeklySummary();
});
</script>
@endpush