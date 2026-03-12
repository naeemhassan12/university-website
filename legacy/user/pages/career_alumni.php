<?php
/**
 * Career & Alumni Page
 * Purpose: Provide career support services and showcase the alumni network.
 */

// Initialize variables to avoid undefined variable warnings
$regMsg = "";
$bookingMsg = "";

// Handle Alumni Registration
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_alumni'])) {
    $name = htmlspecialchars($_POST['reg_name']);
    $email = htmlspecialchars($_POST['reg_email']);
    $regMsg = "Welcome, " . $name . "! Your alumni registration has been submitted for verification. Please check your email (" . $email . ") for further instructions.";
}

// Handle Career Session Booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_session'])) {
    $student_name = htmlspecialchars($_POST['student_name']);
    $session_type = htmlspecialchars($_POST['session_type']);
    $bookingMsg = "Success! Your " . $session_type . " session has been requested. We will contact you at your student email shortly.";
}
?>

<!-- Hero Section -->
<header class="section-padding bg-primary-custom text-white text-center position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1920&auto=format&fit=crop') center/cover;"></div>
    <div class="container position-relative z-1 text-white">
        <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInDown text-white">Career & Alumni Hub</h1>
        <p class="lead mb-0 animate__animated animate__fadeInUp text-white">Empowering students for global careers and celebrating the success of our global alumni network.</p>
    </div>
</header>

<!-- Alert for Messages -->
<div class="container mt-4">
    <?php if ($bookingMsg): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-2"></i> <?php echo $bookingMsg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if ($regMsg): ?>
    <div class="alert alert-primary alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
        <i class="fas fa-info-circle me-2"></i> <?php echo $regMsg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
</div>

<!-- Career Services Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row align-items-center mb-5 reveal">
            <div class="col-lg-6">
                <h6 class="text-secondary-custom text-uppercase fw-bold ls-2">Future Ready</h6>
                <h2 class="display-5 fw-bold mb-4">Professional Career Services</h2>
                <p class="text-muted lead">Our dedicated Career Development Center provides end-to-end support to ensure our students are industry-ready from day one.</p>
            </div>
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm p-4 h-100 hover-lift">
                            <div class="text-primary-custom mb-3"><i class="fas fa-user-tie fa-2x"></i></div>
                            <h5 class="fw-bold">Career Counseling</h5>
                            <p class="small text-muted mb-0">One-on-one sessions with professional coaches to map your career path and identify strengths.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm p-4 h-100 hover-lift">
                            <div class="text-primary-custom mb-3"><i class="fas fa-briefcase fa-2x"></i></div>
                            <h5 class="fw-bold">Internship Hub</h5>
                            <p class="small text-muted mb-0">Access to exclusive internship opportunities with top-tier global firms and startups.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 reveal">
            <div class="col-lg-4">
                <div class="p-4 bg-light rounded-4 h-100">
                    <h5 class="fw-bold mb-3"><i class="fas fa-file-alt text-primary-custom me-2"></i> Resume Workshops</h5>
                    <p class="text-muted small">Daily workshops on resume building, cover letters, and LinkedIn profile optimization.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 bg-light rounded-4 h-100">
                    <h5 class="fw-bold mb-3"><i class="fas fa-handshake text-primary-custom me-2"></i> Job Placement</h5>
                    <p class="text-muted small">Annual Career Fairs and dedicated recruitment drives with 95% placement success rate.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 bg-light rounded-4 h-100">
                    <h5 class="fw-bold mb-3"><i class="fas fa-laptop-code text-primary-custom me-2"></i> Skill Assessment</h5>
                    <p class="text-muted small">Regular mock interviews and technical assessments to prepare for corporate challenges.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Alumni Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h6 class="text-secondary-custom text-uppercase fw-bold ls-2">Our Legacy</h6>
            <h2 class="display-5 fw-bold">Global Alumni Network</h2>
            <p class="text-muted mx-auto" style="max-width: 700px;">Our alumni are our greatest ambassadors, holding leadership positions in over 50 countries across the globe.</p>
        </div>

        <div class="row g-4 mb-5 reveal">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm overflow-hidden rounded-4">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=800&auto=format&fit=crop" class="img-fluid h-100" style="object-fit: cover;" alt="Alumni Success">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4">
                                <h5 class="fw-bold">Sofia Martinez</h5>
                                <p class="text-primary-custom small fw-semibold mb-2">Class of 2018 | Senior Engineer at Google</p>
                                <p class="text-muted small italic">"The career support at Meridian was instrumental in helping me secure my first international internship, which paved the way for my current role."</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm overflow-hidden rounded-4">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=800&auto=format&fit=crop" class="img-fluid h-100" style="object-fit: cover;" alt="Alumni Success">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4">
                                <h5 class="fw-bold">David Chen</h5>
                                <p class="text-primary-custom small fw-semibold mb-2">Class of 2015 | Managing Director at FinTech Hub</p>
                                <p class="text-muted small italic">"The network of mentors I built during my time at the university continues to be my most valuable professional asset."</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 reveal text-center">
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100">
                    <h3 class="fw-bold text-primary-custom mb-1">10k+</h3>
                    <p class="small text-muted mb-0">Active Alumni</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100">
                    <h3 class="fw-bold text-primary-custom mb-1">50+</h3>
                    <p class="small text-muted mb-0">Countries</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100">
                    <h3 class="fw-bold text-primary-custom mb-1">200+</h3>
                    <p class="small text-muted mb-0">Partner Firms</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100">
                    <h3 class="fw-bold text-primary-custom mb-1">$80k</h3>
                    <p class="small text-muted mb-0">Avg. Salary pkg</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section-padding bg-primary-custom text-white text-center">
    <div class="container reveal">
        <h2 class="display-6 fw-bold mb-4 text-white">Join Our Global Community</h2>
        <p class="lead mb-5 text-white opacity-75">Connect with mentors, find your next career opportunity, and stay updated with the latest from your alma mater.</p>
        <div class="d-flex justify-content-center gap-3">
            <button class="btn btn-secondary-custom rounded-pill px-5 py-3 shadow-lg" data-bs-toggle="modal" data-bs-target="#alumniLoginModal">Alumni Portal Login</button>
            <button class="btn btn-outline-light rounded-pill px-5 py-3" data-bs-toggle="modal" data-bs-target="#careerBookingModal">Book Career Session</button>
        </div>
    </div>
</section>

<!-- Alumni Login Modal -->
<div class="modal fade" id="alumniLoginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="bg-primary-custom p-4 text-center text-white">
                <h4 class="fw-bold mb-0 text-white">Alumni Portal</h4>
                <p class="small opacity-75 mb-0 text-white">Secure Access for Meridian Graduates</p>
            </div>
            <div class="modal-body p-5">
                <form>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Alumni ID / Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" class="form-control bg-light border-0" placeholder="AL-2018-XXXX">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control bg-light border-0" placeholder="••••••••">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe">
                            <label class="form-check-label small text-muted" for="rememberMe">Remember me</label>
                        </div>
                        <a href="#" class="small text-primary-custom text-decoration-none fw-semibold">Forgot Password?</a>
                    </div>
                    <button type="button" class="btn btn-primary-custom w-100 rounded-pill py-3 mb-3">Login to Portal</button>
                    <p class="text-center small text-muted mb-0">Don't have an account? <a href="#" class="text-primary-custom fw-semibold text-decoration-none" data-bs-toggle="modal" data-bs-target="#alumniRegModal">Register here</a></p>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Career Booking Modal -->
<div class="modal fade" id="careerBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="bg-secondary-custom p-4 text-center">
                <h4 class="fw-bold mb-0 text-primary-custom">Book a Career Session</h4>
                <p class="small mb-0 text-primary-custom">Get professional guidance for your future</p>
            </div>
            <div class="modal-body p-5">
                <form action="index.php?page=career-alumni" method="POST">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="student_name" class="form-control bg-light border-0" placeholder="Enter your full name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Student ID</label>
                            <input type="text" class="form-control bg-light border-0" placeholder="MGU-XXXX-XX" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Session Type</label>
                            <select name="session_type" class="form-select bg-light border-0" required>
                                <option value="" selected disabled>Choose session category</option>
                                <option value="Career Counseling">Career Counseling</option>
                                <option value="Resume Workshop">Resume Workshop</option>
                                <option value="Mock Interview">Mock Interview</option>
                                <option value="Internship Guidance">Internship Guidance</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Preferred Mode</label>
                            <select class="form-select bg-light border-0" required>
                                <option value="In-person">In-person</option>
                                <option value="Online (Zoom)">Online (Zoom)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Tell us about your objectives</label>
                            <textarea class="form-control bg-light border-0" rows="4" placeholder="Briefly describe what you'd like to achieve in this session..."></textarea>
                        </div>
                    </div>
                    <div class="mt-5 text-center">
                        <button type="submit" name="book_session" class="btn btn-primary-custom rounded-pill px-5 py-3">Book My Session Now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Alumni Registration Modal -->
<div class="modal fade" id="alumniRegModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="bg-primary-custom p-4 text-center text-white">
                <h4 class="fw-bold mb-0 text-white">Join the Alumni Network</h4>
                <p class="small opacity-75 mb-0 text-white">Reconnect, Network, and Grow</p>
            </div>
            <div class="modal-body p-5">
                <form action="index.php?page=career-alumni" method="POST">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="reg_name" class="form-control bg-light border-0" placeholder="e.g. Sofia Martinez" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Graduation Email</label>
                            <input type="email" name="reg_email" class="form-control bg-light border-0" placeholder="e.g. alumni@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Alumni ID Number</label>
                            <input type="text" class="form-control bg-light border-0" placeholder="AL-20XX-XXXX" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Graduation Year</label>
                            <select class="form-select bg-light border-0" required>
                                <?php for($year=date('Y'); $year>=2000; $year--): ?>
                                    <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Major Department</label>
                            <input type="text" class="form-control bg-light border-0" placeholder="e.g. Computer Science" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Create Password</label>
                            <input type="password" class="form-control bg-light border-0" placeholder="Minimum 8 characters" required>
                        </div>
                    </div>
                    <div class="mt-5">
                        <button type="submit" name="register_alumni" class="btn btn-primary-custom w-100 rounded-pill py-3 shadow-sm">Create Alumni Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.hover-lift { transition: transform 0.3s ease, box-shadow 0.3s ease; }
.hover-lift:hover { transform: translateY(-10px); box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important; }
.italic { font-style: italic; }
.form-control:focus, .form-select:focus {
    box-shadow: none;
    background-color: #fff !important;
    border: 1px solid var(--primary-color) !important;
}
.input-group-text {
    border: none;
}
</style>
