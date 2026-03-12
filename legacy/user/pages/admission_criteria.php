<?php
/**
 * Admission Criteria Page
 * Purpose: Convert visitors into applicants by providing clear steps, fees, and eligibility.
 */
?>

<!-- Hero Section -->
<header class="section-padding bg-primary-custom text-white text-center position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: url('https://images.unsplash.com/photo-1523240715639-99f840e6988c?auto=format&fit=crop&w=1920&q=80') center/cover;"></div>
    <div class="container position-relative z-1 text-white">
        <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInDown text-white">Admissions Fall 2026</h1>
        <p class="lead mb-4 animate__animated animate__fadeInUp text-white">Your journey to excellence starts here. Transparent process, rewarding future.</p>
        <div class="d-flex justify-content-center gap-3 animate__animated animate__fadeInUp animate__delay-1s">
            <a href="#" data-bs-toggle="modal" data-bs-target="#admissionModal" class="btn btn-white-custom btn-lg rounded-pill px-5">Apply Now</a>
            <a href="#fee-structure" class="btn btn-outline-light btn-lg rounded-pill px-5">View Fee Structure</a>
        </div>
    </div>
</header>

<!-- Admission Process -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h6 class="text-secondary-custom text-uppercase fw-bold ls-2">Path to Enrollment</h6>
            <h2 class="display-6 fw-bold">Step-by-Step Admission Process</h2>
        </div>

        <div class="row g-4 reveal">
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-icon mb-3 mx-auto shadow-sm">
                        <i class="fas fa-file-signature text-primary-custom fs-3"></i>
                        <span class="step-number">01</span>
                    </div>
                    <h5 class="fw-bold">Online Application</h5>
                    <p class="small text-muted">Fill out the online form and upload required documents.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-icon mb-3 mx-auto shadow-sm">
                        <i class="fas fa-brain text-primary-custom fs-3"></i>
                        <span class="step-number">02</span>
                    </div>
                    <h5 class="fw-bold">Entrance Test</h5>
                    <p class="small text-muted">Appear for the MUG Entry Test (MET) or provide NTS/SAT scores.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-icon mb-3 mx-auto shadow-sm">
                        <i class="fas fa-users text-primary-custom fs-3"></i>
                        <span class="step-number">03</span>
                    </div>
                    <h5 class="fw-bold">Interview</h5>
                    <p class="small text-muted">Successful candidates will be invited for a personal interview.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-icon mb-3 mx-auto shadow-sm">
                        <i class="fas fa-check-double text-primary-custom fs-3"></i>
                        <span class="step-number">04</span>
                    </div>
                    <h5 class="fw-bold">Final Selection</h5>
                    <p class="small text-muted">Receive your offer letter and submit fees to secure your seat.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Eligibility & Important Dates -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7 reveal">
                <h3 class="fw-bold text-primary-custom mb-4">Minimum Eligibility Criteria</h3>
                <div class="bg-white p-4 rounded-4 shadow-sm">
                    <ul class="list-group list-group-flush list-custom">
                        <li class="list-group-item px-0 pb-3">
                            <h6 class="fw-bold mb-1">Undergraduate Programs</h6>
                            <p class="small text-muted mb-0">Minimum 60% marks in HSSC/A-Levels or equivalent qualification.</p>
                        </li>
                        <li class="list-group-item px-0 py-3">
                            <h6 class="fw-bold mb-1">Master's Programs</h6>
                            <p class="small text-muted mb-0">Bachelor's Degree (16 years of education) with minimum CGPA of 2.5/4.0.</p>
                        </li>
                        <li class="list-group-item px-0 py-3">
                            <h6 class="fw-bold mb-1">PhD Programs</h6>
                            <p class="small text-muted mb-0">MS/M.Phil degree with minimum CGPA of 3.0/4.0 and GAT Subject clearance.</p>
                        </li>
                        <li class="list-group-item px-0 pt-3 border-0">
                            <h6 class="fw-bold mb-1 text-danger"><i class="fas fa-exclamation-circle me-1"></i> Special Note</h6>
                            <p class="small text-muted mb-0">Some programs (Engineering/Medical) may have higher percentage requirements as per regulatory councils.</p>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-5 reveal">
                <h3 class="fw-bold text-primary-custom mb-4">Important Dates</h3>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item p-4 border-primary border-start border-4">
                                <span class="badge bg-success rounded-pill mb-2">Ongoing</span>
                                <h6 class="fw-bold mb-1">Application Deadline</h6>
                                <p class="small text-muted mb-0">August 15, 2026</p>
                            </div>
                            <div class="list-group-item p-4 border-warning border-start border-4">
                                <h6 class="fw-bold mb-1">Entrance Test Date</h6>
                                <p class="small text-muted mb-0">August 25, 2026</p>
                            </div>
                            <div class="list-group-item p-4 border-info border-start border-4">
                                <h6 class="fw-bold mb-1">Merit List Announcement</h6>
                                <p class="small text-muted mb-0">September 01, 2026</p>
                            </div>
                            <div class="list-group-item p-4 border-danger border-start border-4">
                                <h6 class="fw-bold mb-1">Commencement of Classes</h6>
                                <p class="small text-muted mb-0">September 15, 2026</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fee Structure & Scholarships -->
<section id="fee-structure" class="section-padding">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 order-lg-2 reveal">
                <h2 class="display-6 fw-bold mb-4">Scholarships & Financial Aid</h2>
                <p class="text-muted mb-4">We believe that talented students should never be held back by financial constraints. Over 30% of our students receive some form of financial support.</p>
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="p-4 border rounded-4 hover-lift">
                            <h5 class="fw-bold text-success mb-2">Merit Based</h5>
                            <p class="small text-muted mb-0">Up to 100% tuition waiver for high achievers.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-4 border rounded-4 hover-lift">
                            <h5 class="fw-bold text-primary mb-2">Need Based</h5>
                            <p class="small text-muted mb-0">Financial assistance for students from lower-income backgrounds.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-4 border rounded-4 hover-lift">
                            <h5 class="fw-bold text-warning mb-2">Kinship Policy</h5>
                            <p class="small text-muted mb-0">Special discounts for siblings of current students or alumni.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-4 border rounded-4 hover-lift">
                            <h5 class="fw-bold text-info mb-2">Sports Quota</h5>
                            <p class="small text-muted mb-0">Support for national-level athletes and sports stars.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1 reveal">
                <div class="bg-primary-custom p-5 rounded-4 text-white">
                    <h3 class="fw-bold mb-4">General Fee Structure</h3>
                    <p class="opacity-75 mb-4">Our fee structure is competitive and transparent, ensuring you get the best value for your investment.</p>
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless text-white small">
                            <thead>
                                <tr class="border-bottom border-white border-opacity-25">
                                    <th class="py-2">Category</th>
                                    <th class="py-2 text-end">Amount (USD)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="py-2">Admission Fee (One-time)</td>
                                    <td class="py-2 text-end">$250</td>
                                </tr>
                                <tr>
                                    <td class="py-2">Library Security (Refundable)</td>
                                    <td class="py-2 text-end">$100</td>
                                </tr>
                                <tr>
                                    <td class="py-2">Tuition Fee (Per Semester)</td>
                                    <td class="py-2 text-end">$1,200 - $1,800</td>
                                </tr>
                                <tr>
                                    <td class="py-2">Lab & Resource Fee</td>
                                    <td class="py-2 text-end">$150</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <hr class="border-white border-opacity-25 my-4">
                    <div class="d-grid">
                        <a href="index.php?page=finance" class="btn btn-white-custom rounded-pill">Detailed Finance Info</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Downloads -->
<section class="section-padding bg-light text-center">
    <div class="container py-4">
        <h2 class="display-6 fw-bold mb-3">Download Resources</h2>
        <p class="lead text-muted mb-5 mx-auto" style="max-width: 700px;">Get everything you need to know about our programs, facilities, and campus life in one click.</p>
        <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
            <a href="#" class="btn btn-primary-custom btn-lg rounded-pill px-5"><i class="fas fa-file-pdf me-2"></i> Download Prospectus 2026</a>
            <a href="#" class="btn btn-outline-dark btn-lg rounded-pill px-5"><i class="fas fa-file-download me-2"></i> Application Guide</a>
        </div>
    </div>
</section>

<style>
.bg-primary-custom { background: #1f3e66 !important; }
.text-primary-custom { color: #1f3e66 !important; }
.ls-2 { letter-spacing: 2px; }
.btn-white-custom { 
    color: #fff; 
    border: 2px solid #fff; 
    background: transparent;
    transition: all 0.3s ease; 
}
.btn-white-custom:hover { 
    background: #fff; 
    color: #1f3e66; 
}
.process-step { padding: 20px; position: relative; }
.step-icon {
    width: 80px;
    height: 80px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    border: 2px solid #f8f9fa;
}
.step-number {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #1f3e66;
    color: #fff;
    width: 25px;
    height: 25px;
    border-radius: 50%;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
.hover-lift { transition: transform 0.3s ease; }
.hover-lift:hover { transform: translateY(-5px); }
.list-custom .list-group-item { background: transparent; }
</style>
