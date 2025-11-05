<!-- Attendance Action Modals -->
<div class="modal fade" id="confirmClockOutModal" tabindex="-1" aria-labelledby="confirmClockOutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-gradient text-primary" id="confirmClockOutModalLabel">
                    <i class="fas fa-sign-out-alt me-2"></i>Confirm Clock Out
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-4">
                    <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                    <h6 class="fw-bold mb-2">Ready to end your work session?</h6>
                    <p class="text-muted mb-0">This will finalize your attendance record for today.</p>
                </div>
                <div class="alert alert-info bg-light border-0">
                    <div class="d-flex">
                        <i class="fas fa-info-circle text-info me-2 mt-1"></i>
                        <div>
                            <small class="fw-bold">Your progress will be saved automatically</small>
                            <br>
                            <small class="text-muted">You can view your attendance history in the reports section</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 d-flex justify-content-center gap-3">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn bg-gradient-danger px-4 fw-bold" id="confirm-clockout-btn">
                    <i class="fas fa-sign-out-alt me-2"></i>Yes, Clock Out
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Request More Time Modal -->
<div class="modal fade" id="requestMoreTimeModal" tabindex="-1" aria-labelledby="requestMoreTimeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-gradient text-warning" id="requestMoreTimeModalLabel">
                    <i class="fas fa-clock me-2"></i>Request Overtime
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="requestMoreTimeForm">
                @csrf
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-hourglass-half fa-2x text-warning mb-3"></i>
                        <p class="text-muted mb-0">Need to extend your work session? Submit an overtime request.</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="additional_minutes" class="form-label fw-semibold">Additional Time Needed</label>
                        <select class="form-select form-select-lg border-0 bg-light" id="additional_minutes" name="additional_minutes" required>
                            <option value="">Select duration...</option>
                            <option value="15">15 minutes</option>
                            <option value="30">30 minutes</option>
                            <option value="45">45 minutes</option>
                            <option value="60">1 hour</option>
                            <option value="90">1.5 hours</option>
                            <option value="120">2 hours</option>
                            <option value="180">3 hours</option>
                            <option value="240">4 hours</option>
                        </select>
                        <div class="error-feedback text-danger small mt-1" id="error-additional_minutes"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label fw-semibold">Reason for Overtime</label>
                        <textarea class="form-control border-0 bg-light" id="reason" name="reason" rows="4" 
                                  placeholder="Please provide a detailed reason for requesting additional time (required)..." 
                                  required></textarea>
                        <div class="error-feedback text-danger small mt-1" id="error-reason"></div>
                    </div>
                    
                    <div class="alert alert-warning bg-light border-0 small">
                        <i class="fas fa-exclamation-triangle me-2 text-warning"></i>
                        Overtime requests require manager approval and will be reviewed according to company policy.
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn bg-gradient-warning px-4 fw-bold text-white" id="btnSubmitRequest">
                        <i class="fas fa-paper-plane me-2"></i>Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Break Information Modal -->
<div class="modal fade" id="breakInfoModal" tabindex="-1" aria-labelledby="breakInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-gradient text-info" id="breakInfoModalLabel">
                    <i class="fas fa-mug-hot me-2"></i>Break Session
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <!-- Break Timer -->
                <div class="break-timer mb-4">
                    <div class="position-relative d-inline-block">
                        <div class="break-timer-circle">
                            <h2 class="text-primary fw-bold mb-0" id="break-timer">00:00:00</h2>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2">Current Break Duration</p>
                </div>

                <!-- Break Statistics -->
                <div class="break-stats">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-item p-3 rounded-3">
                                <i class="fas fa-play-circle text-success mb-2"></i>
                                <small class="text-muted d-block">Break Started</small>
                                <p class="mb-0 fw-bold text-dark" id="break-start-time">--:--</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item p-3 rounded-3">
                                <i class="fas fa-list-ol text-info mb-2"></i>
                                <small class="text-muted d-block">Total Breaks Today</small>
                                <p class="mb-0 fw-bold text-dark" id="total-breaks-today">0</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="stat-item p-3 rounded-3">
                                <i class="fas fa-clock text-warning mb-2"></i>
                                <small class="text-muted d-block">Total Break Time Today</small>
                                <p class="mb-0 fw-bold text-dark" id="total-break-time-today">0h 0m</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 d-flex justify-content-center">
                <button type="button" class="btn bg-gradient-success btn-lg px-5 fw-bold" id="end-break-btn">
                    <i class="fas fa-utensils me-2"></i>End Break & Resume Work
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Notification Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content glass-modal">
            <div class="modal-body text-center py-5">
                <div class="mb-3">
                    <i class="fas fa-check-circle fa-3x text-success"></i>
                </div>
                <h6 class="fw-bold mb-2" id="success-title">Success!</h6>
                <p class="text-muted mb-0 small" id="success-message">Operation completed successfully</p>
            </div>
        </div>
    </div>
</div>

<style>
    .glass-modal .modal-content {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    }
    
    .text-gradient {
        background: linear-gradient(45deg, #5e72e4, #825ee4);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .break-timer-circle {
        padding: 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        width: 180px;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }
    
    .break-timer-circle h2 {
        color: white !important;
        font-size: 1.5rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .stat-item {
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }
    
    .stat-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .form-select, .form-control {
        border-radius: 12px;
        border: 1px solid rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .form-select:focus, .form-control:focus {
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        border-color: #667eea;
    }
    
    .btn {
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }
    
    .bg-gradient-danger {
        background: linear-gradient(45deg, #f5365c, #f56036);
    }
    
    .bg-gradient-warning {
        background: linear-gradient(45deg, #fb6340, #fbb140);
    }
    
    .bg-gradient-success {
        background: linear-gradient(45deg, #2dce89, #2dcecc);
    }
    
    .bg-gradient-info {
        background: linear-gradient(45deg, #11cdef, #1171ef);
    }
    
    .error-feedback {
        color: #f5365c;
        font-size: 0.875rem;
        display: none;
    }
    
    .error-feedback.show {
        display: block;
    }
    
    .alert {
        border-radius: 12px;
        border: none;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Break Timer Functionality
    let breakTimerInterval;
    let breakStartTime;
    
    function startBreakTimer(startTime) {
        breakStartTime = new Date(startTime);
        clearInterval(breakTimerInterval);
        
        breakTimerInterval = setInterval(function() {
            const now = new Date();
            const diff = now - breakStartTime;
            
            const hours = Math.floor(diff / 3600000);
            const minutes = Math.floor((diff % 3600000) / 60000);
            const seconds = Math.floor((diff % 60000) / 1000);
            
            const timerString = 
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');
            
            const breakTimer = document.getElementById('break-timer');
            if (breakTimer) {
                breakTimer.textContent = timerString;
            }
        }, 1000);
    }
    
    function stopBreakTimer() {
        clearInterval(breakTimerInterval);
        const breakTimer = document.getElementById('break-timer');
        if (breakTimer) {
            breakTimer.textContent = '00:00:00';
        }
    }
    
    // Show break info modal with current break data
    window.showBreakInfo = function(breakStart, totalBreaks, totalBreakTime) {
        const breakStartEl = document.getElementById('break-start-time');
        const totalBreaksEl = document.getElementById('total-breaks-today');
        const totalBreakTimeEl = document.getElementById('total-break-time-today');
        
        if (breakStartEl) breakStartEl.textContent = breakStart;
        if (totalBreaksEl) totalBreaksEl.textContent = totalBreaks;
        if (totalBreakTimeEl) totalBreakTimeEl.textContent = totalBreakTime;
        
        startBreakTimer(breakStart);
        
        const breakModal = new bootstrap.Modal(document.getElementById('breakInfoModal'));
        breakModal.show();
    };
    
    // End break button handler
    const endBreakBtn = document.getElementById('end-break-btn');
    if (endBreakBtn) {
        endBreakBtn.addEventListener('click', function() {
            stopBreakTimer();
            const breakModal = bootstrap.Modal.getInstance(document.getElementById('breakInfoModal'));
            if (breakModal) {
                breakModal.hide();
            }
            
            // Trigger end break action
            if (window.dashboard && typeof window.dashboard.handleEndBreak === 'function') {
                window.dashboard.handleEndBreak();
            }
        });
    }
    
    // Request More Time Form Handling
    const requestMoreTimeForm = document.getElementById('requestMoreTimeForm');
    if (requestMoreTimeForm) {
        requestMoreTimeForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = document.getElementById('btnSubmitRequest');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
            
            // Clear previous errors
            document.querySelectorAll('.error-feedback').forEach(el => {
                el.classList.remove('show');
                el.textContent = '';
            });
            
            // Validate form
            let isValid = true;
            const additionalMinutes = document.getElementById('additional_minutes');
            const reason = document.getElementById('reason');
            
            if (!additionalMinutes.value) {
                document.getElementById('error-additional_minutes').textContent = 'Please select additional time duration';
                document.getElementById('error-additional_minutes').classList.add('show');
                isValid = false;
            }
            
            if (!reason.value.trim()) {
                document.getElementById('error-reason').textContent = 'Please provide a reason for overtime';
                document.getElementById('error-reason').classList.add('show');
                isValid = false;
            }
            
            if (!isValid) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                return;
            }
            
            fetch('{{ route("attendance.requestMoreTime") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success modal
                    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                    const successTitle = document.getElementById('success-title');
                    const successMessage = document.getElementById('success-message');
                    
                    if (successTitle) successTitle.textContent = 'Request Submitted!';
                    if (successMessage) successMessage.textContent = data.message || 'Your overtime request has been submitted for approval.';
                    
                    successModal.show();
                    
                    // Close request modal
                    const requestModal = bootstrap.Modal.getInstance(document.getElementById('requestMoreTimeModal'));
                    if (requestModal) {
                        requestModal.hide();
                    }
                    
                    // Reset form
                    requestMoreTimeForm.reset();
                    
                    // Auto-hide success modal after 2 seconds
                    setTimeout(() => {
                        successModal.hide();
                    }, 2000);
                } else {
                    // Show error message
                    Swal.fire({
                        icon: 'error',
                        title: 'Submission Failed',
                        text: data.message || 'Something went wrong!',
                        confirmButtonColor: '#f5365c'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Failed to submit request. Please check your connection and try again.',
                    confirmButtonColor: '#f5365c'
                });
            })
            .finally(() => {
                // Reset button state
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
    
    // Confirm Clock Out Handler
    const confirmClockOutBtn = document.getElementById('confirm-clockout-btn');
    if (confirmClockOutBtn) {
        confirmClockOutBtn.addEventListener('click', function() {
            // This will be handled by the main dashboard JavaScript
            if (window.dashboard && typeof window.dashboard.handleClockOut === 'function') {
                window.dashboard.handleClockOut();
            }
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('confirmClockOutModal'));
            if (modal) {
                modal.hide();
            }
        });
    }
    
    // Initialize modal event listeners
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('hidden.bs.modal', function() {
            // Reset break timer when break modal is closed
            if (this.id === 'breakInfoModal') {
                stopBreakTimer();
            }
        });
    });
});
</script>