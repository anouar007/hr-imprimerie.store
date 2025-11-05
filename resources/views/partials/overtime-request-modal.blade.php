<!-- Overtime Request Modal -->
<div class="modal fade" id="overtimeRequestModal" tabindex="-1" aria-labelledby="overtimeRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <form id="overtimeRequestForm">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="overtimeRequestModalLabel">Request Overtime</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="overtime_attendance_id" name="attendance_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="requested_from" class="form-label fw-semibold">Start Time *</label>
                            <input type="time" class="form-control" id="requested_from" name="requested_from" required>
                            <div class="error-feedback" id="error-requested_from"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="requested_to" class="form-label fw-semibold">End Time *</label>
                            <input type="time" class="form-control" id="requested_to" name="requested_to" required>
                            <div class="error-feedback" id="error-requested_to"></div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Duration</label>
                        <div class="form-control bg-light">
                            <span id="duration-display">0 hours 0 minutes</span>
                            <input type="hidden" id="calculated_minutes" name="calculated_minutes">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label fw-semibold">Reason for Overtime *</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Please explain why you need overtime..." required></textarea>
                        <div class="error-feedback" id="error-reason"></div>
                    </div>
                    
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Your request will be sent to administrators for approval. You'll be notified once it's processed.
                        </small>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn bg-gradient-primary" id="btnSubmitOvertime">
                        <i class="fas fa-paper-plane me-2"></i>Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Overtime Request Success Modal -->
<div class="modal fade" id="overtimeSuccessModal" tabindex="-1" aria-labelledby="overtimeSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-success" id="overtimeSuccessModalLabel">
                    <i class="fas fa-check-circle me-2"></i>Request Submitted
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-4">
                    <i class="fas fa-clock fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Overtime Request Submitted</h5>
                    <p class="text-muted">Your overtime request has been sent to administrators for approval.</p>
                </div>
                <div class="request-details bg-light p-3 rounded">
                    <p class="mb-1"><strong>Duration:</strong> <span id="success-duration">0h 0m</span></p>
                    <p class="mb-0"><strong>Status:</strong> <span class="badge bg-warning">Pending Approval</span></p>
                </div>
            </div>
            <div class="modal-footer border-0 d-flex justify-content-center">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Continue Working</button>
            </div>
        </div>
    </div>
</div>

<style>
    .glass-modal .modal-content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    }
    
    .error-feedback {
        color: #f5365c;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        display: none;
    }
    
    .error-feedback.show {
        display: block;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const overtimeRequestForm = document.getElementById('overtimeRequestForm');
    const requestedFromInput = document.getElementById('requested_from');
    const requestedToInput = document.getElementById('requested_to');
    const durationDisplay = document.getElementById('duration-display');
    const calculatedMinutesInput = document.getElementById('calculated_minutes');

    // Calculate duration when times change
    function calculateDuration() {
        const fromTime = requestedFromInput.value;
        const toTime = requestedToInput.value;
        
        if (fromTime && toTime) {
            const from = new Date(`2000-01-01T${fromTime}`);
            const to = new Date(`2000-01-01T${toTime}`);
            
            if (to > from) {
                const diffMs = to - from;
                const minutes = Math.floor(diffMs / 60000);
                const hours = Math.floor(minutes / 60);
                const remainingMinutes = minutes % 60;
                
                calculatedMinutesInput.value = minutes;
                durationDisplay.textContent = `${hours} hours ${remainingMinutes} minutes`;
            } else {
                calculatedMinutesInput.value = '';
                durationDisplay.textContent = 'Invalid time range';
            }
        }
    }

    requestedFromInput.addEventListener('change', calculateDuration);
    requestedToInput.addEventListener('change', calculateDuration);

    // Set default times (current time + 1 hour)
    function setDefaultTimes() {
        const now = new Date();
        const currentTime = now.toTimeString().slice(0, 5);
        
        // Set from time to current time
        requestedFromInput.value = currentTime;
        
        // Set to time to current time + 1 hour
        const oneHourLater = new Date(now.getTime() + 60 * 60000);
        requestedToInput.value = oneHourLater.toTimeString().slice(0, 5);
        
        calculateDuration();
    }

    // Overtime Request Form Handling
    if (overtimeRequestForm) {
        overtimeRequestForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = document.getElementById('btnSubmitOvertime');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
            
            // Clear previous errors
            document.querySelectorAll('.error-feedback').forEach(el => {
                el.classList.remove('show');
            });
            
            fetch('{{ route("overtime.store") }}', {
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
                    // Close request modal
                    const requestModal = bootstrap.Modal.getInstance(document.getElementById('overtimeRequestModal'));
                    requestModal.hide();
                    
                    // Show success modal
                    const successModal = new bootstrap.Modal(document.getElementById('overtimeSuccessModal'));
                    successModal.show();
                    
                    // Update success modal with request details
                    document.getElementById('success-duration').textContent = durationDisplay.textContent;
                    
                    // Reset form
                    overtimeRequestForm.reset();
                    setDefaultTimes();
                } else {
                    // Show error message
                    Swal.fire('Error!', data.message || 'Something went wrong!', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error!', 'Failed to submit request. Please try again.', 'error');
            })
            .finally(() => {
                // Reset button state
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }

    // Global function to open overtime request modal
    window.openOvertimeRequest = function(attendanceId) {
        document.getElementById('overtime_attendance_id').value = attendanceId;
        setDefaultTimes();
        
        const overtimeModal = new bootstrap.Modal(document.getElementById('overtimeRequestModal'));
        overtimeModal.show();
    };
});
</script>