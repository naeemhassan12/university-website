<!-- Admission Application Modal -->
<div class="modal fade" id="admissionModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="row g-0 h-100">
                <!-- Left Side: Image/Branding -->
                <div class="col-lg-4 bg-primary-custom d-none d-lg-flex flex-column justify-content-between p-5 text-white position-relative">
                    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=800&q=80') center/cover; filter: grayscale(100%);"></div>
                    <div class="position-relative z-1">
                        <img src="assets/image/logo.png" alt="Logo" height="100" class="bg-white rounded p-2 mb-4">
                        <h2 class="fw-bold mb-3">Join the Future</h2>
                        <p class="opacity-90">Embark on a journey of excellence with Meridian Global University. Your future starts here.</p>
                    </div>
                    <div class="position-relative z-1">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle me-3 fa-2x opacity-50"></i>
                            <div>
                                <h6 class="fw-bold mb-0">World Class Faculty</h6>
                                <small class="opacity-90">Learn from the best minds.</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle me-3 fa-2x opacity-50"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Global Recognition</h6>
                                <small class="opacity-90">Degrees recognized worldwide.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Application Form -->
                <div class="col-lg-8">
                    <div class="modal-header border-0 p-4 pb-0">
                        <h4 class="modal-title fw-bold text-primary-custom">Admission Application - Fall 2026</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 p-lg-5">
                        
                        <?php if(isset($appMsg) && $appMsg != ''): ?>
                        <div class="alert alert-<?php echo $appMsgClass; ?> alert-dismissible fade show" role="alert">
                            <?php echo $appMsg; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <!-- Progress Stepper -->
                        <div class="position-relative mb-5">
                            <div class="progress" style="height: 2px;">
                                <div class="progress-bar bg-primary-custom" role="progressbar" style="width: 33%;" id="progressBar"></div>
                            </div>
                            <div class="d-flex justify-content-between position-absolute top-0 start-0 w-100 translate-middle-y">
                                <button class="btn btn-sm btn-primary-custom rounded-pill" style="width: 2rem; height:2rem;" id="step1-indicator">1</button>
                                <button class="btn btn-sm btn-secondary rounded-pill" style="width: 2rem; height:2rem;" id="step2-indicator">2</button>
                                <button class="btn btn-sm btn-secondary rounded-pill" style="width: 2rem; height:2rem;" id="step3-indicator">3</button>
                            </div>
                            <div class="d-flex justify-content-between mt-2 small fw-bold text-uppercase text-muted">
                                <span>Personal</span>
                                <span>Academic</span>
                                <span>Review</span>
                            </div>
                        </div>

                        <form id="admissionForm" method="POST" action="">
                            <input type="hidden" name="submit_application" value="1">
                            <input type="hidden" name="selected_program" id="finalSelectedProgram" value="BS Computer Science">
                            <!-- Step 1: Personal Information -->
                            <div id="step1">
                                <h5 class="fw-bold mb-4"><i class="fas fa-user-edit me-2 text-primary-custom"></i> Personal Information</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Full Name</label>
                                        <input type="text" class="form-control" name="full_name" id="appFullName" placeholder="As per Matric/O-Level Certificate" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Father's Name</label>
                                        <input type="text" class="form-control" placeholder="Guardian's Name">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">CNIC / B-Form</label>
                                        <input type="text" class="form-control" placeholder="00000-0000000-0">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Date of Birth</label>
                                        <input type="date" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Email Address</label>
                                        <input type="email" class="form-control" name="email" placeholder="For admission updates" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Phone Number</label>
                                        <input type="text" class="form-control" name="phone" placeholder="e.g. 0300-1234567" required>
                                    </div>
                                    <div class="col-12 text-end mt-4">
                                        <button type="button" class="btn btn-primary-custom px-4 rounded-pill" onclick="nextStep(2)">Next Step <i class="fas fa-arrow-right ms-2"></i></button>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 2: Academic Background -->
                            <div id="step2" class="d-none">
                                <h5 class="fw-bold mb-4"><i class="fas fa-graduation-cap me-2 text-primary-custom"></i> Academic Background</h5>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Highest Qualification</label>
                                        <select class="form-select">
                                            <option>Intermediate (FSc/FA/ICS)</option>
                                            <option>A-Level</option>
                                            <option>DAE</option>
                                        </select>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label small fw-bold">Board / University</label>
                                        <input type="text" class="form-control" placeholder="e.g. BISE Lahore">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Passing Year</label>
                                        <input type="number" class="form-control" placeholder="2025">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Total Marks</label>
                                        <input type="number" class="form-control" placeholder="1100">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Obtained Marks</label>
                                        <input type="number" class="form-control" placeholder="Obtained">
                                    </div>
                                    <div class="col-12 mt-4 d-flex justify-content-between">
                                        <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" onclick="nextStep(1)"><i class="fas fa-arrow-left me-2"></i> Back</button>
                                        <button type="button" class="btn btn-primary-custom px-4 rounded-pill" onclick="nextStep(3)">Next Step <i class="fas fa-arrow-right ms-2"></i></button>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 3: Program Selection -->
                            <div id="step3" class="d-none">
                                <h5 class="fw-bold mb-4"><i class="fas fa-book-reader me-2 text-primary-custom"></i> Select Program</h5>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Department</label>
                                        <select class="form-select mb-3">
                                            <option>Faculty of Computing & IT</option>
                                            <option>Faculty of Engineering</option>
                                            <option>Faculty of Business</option>
                                            <option>Faculty of Medical Sciences</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Degree Program</label>
                                        <div class="list-group">
                                            <label class="list-group-item d-flex gap-3">
                                                <input class="form-check-input flex-shrink-0" type="radio" name="program_choice" value="BS Computer Science" checked onchange="updateProgram(this.value)">
                                                <span>
                                                    <strong>BS Computer Science</strong>
                                                    <span class="d-block small text-muted">Morning | 4 Years</span>
                                                </span>
                                            </label>
                                            <label class="list-group-item d-flex gap-3">
                                                <input class="form-check-input flex-shrink-0" type="radio" name="program_choice" value="BS Software Engineering" onchange="updateProgram(this.value)">
                                                <span>
                                                    <strong>BS Software Engineering</strong>
                                                    <span class="d-block small text-muted">Morning | 4 Years</span>
                                                </span>
                                            </label>
                                            <label class="list-group-item d-flex gap-3">
                                                <input class="form-check-input flex-shrink-0" type="radio" name="program_choice" value="BS Artificial Intelligence" onchange="updateProgram(this.value)">
                                                <span>
                                                    <strong>BS Artificial Intelligence</strong>
                                                    <span class="d-block small text-muted">Evening | 4 Years</span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="termsCheck">
                                            <label class="form-check-label small" for="termsCheck">
                                                I confirm that the information provided is true to the best of my knowledge.
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-4 d-flex justify-content-between">
                                        <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" onclick="nextStep(2)"><i class="fas fa-arrow-left me-2"></i> Back</button>
                                        <button type="button" class="btn btn-success px-5 rounded-pill fw-bold" onclick="submitApplication()">Submit Application</button>
                                    </div>
                                </div>
                            </div>
                            
                             <!-- Success Message (Initial View if redirected with success) -->
                            <div id="stepSuccess" class="<?php echo ($appMsg != '') ? '' : 'd-none'; ?> text-center py-5">
                                <div class="mb-4 text-success">
                                    <i class="fas fa-check-circle fa-5x animate__animated animate__bounceIn"></i>
                                </div>
                                <h3 class="fw-bold mb-3"><?php echo ($appMsgClass == 'success' ? 'Application Submitted!' : 'Submission Error'); ?></h3>
                                <p class="text-muted mb-4"><?php echo $appMsg; ?></p>
                                <button type="button" class="btn btn-primary-custom rounded-pill px-5" data-bs-dismiss="modal">Close</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function nextStep(step) {
    // Hide all steps
    document.getElementById('step1').classList.add('d-none');
    document.getElementById('step2').classList.add('d-none');
    document.getElementById('step3').classList.add('d-none');
    
    // Show current step
    document.getElementById('step' + step).classList.remove('d-none');
    
    // Update Progress Bar & Indicators
    const progressBar = document.getElementById('progressBar');
    const ind1 = document.getElementById('step1-indicator');
    const ind2 = document.getElementById('step2-indicator');
    const ind3 = document.getElementById('step3-indicator');
    
    // Reset indicators
    ind1.className = 'btn btn-sm rounded-pill btn-secondary';
    ind2.className = 'btn btn-sm rounded-pill btn-secondary';
    ind3.className = 'btn btn-sm rounded-pill btn-secondary';
    
    if (step === 1) {
        progressBar.style.width = '33%';
        ind1.className = 'btn btn-sm rounded-pill btn-primary-custom';
    } else if (step === 2) {
        progressBar.style.width = '66%';
        ind1.className = 'btn btn-sm rounded-pill btn-success'; // Completed
        ind2.className = 'btn btn-sm rounded-pill btn-primary-custom';
    } else if (step === 3) {
        progressBar.style.width = '100%';
        ind1.className = 'btn btn-sm rounded-pill btn-success';
        ind2.className = 'btn btn-sm rounded-pill btn-success';
        ind3.className = 'btn btn-sm rounded-pill btn-primary-custom';
    }
}

function updateProgram(val) {
    document.getElementById('finalSelectedProgram').value = val;
}

function submitApplication() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    
    // Simple validation for names/email (relying on required mostly)
    if(document.getElementById('appFullName').value === "") {
        nextStep(1);
        alert("Please fill in your name");
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Submitting...';
    
    // Actually submit form
    document.getElementById('admissionForm').submit();
}

// Ensure stepper is hidden if we have a msg
document.addEventListener('DOMContentLoaded', function() {
    <?php if($appMsg != ''): ?>
        document.getElementById('step1').classList.add('d-none');
        document.getElementById('step2').classList.add('d-none');
        document.getElementById('step3').classList.add('d-none');
        // Hide stepper
        const stepper = document.querySelector('.progress');
        if(stepper) stepper.parentNode.classList.add('d-none');
        // Show the modal automatically to see message if possible, or just let user do it
        // var myModal = new bootstrap.Modal(document.getElementById('admissionModal'));
        // myModal.show();
    <?php endif; ?>
});
</script>
