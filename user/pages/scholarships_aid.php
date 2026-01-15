<?php
// DB is already included in root index.php
?>

<!-- Scholarships & Aid Header -->
<header class="section-padding bg-primary-custom text-white text-center">
    <div class="container text-white">
        <h1 class="display-4 fw-bold text-white">Scholarships & Financial Aid</h1>
        <p class="lead text-white">Investing in brilliance and supporting ambition through our comprehensive financial assistance programs.</p>
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php?page=finance" class="text-white">Finance</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Scholarships & Aid</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Major Scholarship Programs -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-primary-custom">Our Scholarship Programs</h2>
            <p class="text-muted">Meridian Global University offers a range of scholarships based on academic merit and socio-economic background.</p>
        </div>

        <div class="row g-4">
            <!-- Merit Based -->
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary-custom text-white rounded-circle p-3 me-3">
                                <i class="fas fa-graduation-cap fa-2x"></i>
                            </div>
                            <h3 class="h4 fw-bold mb-0">Merit-Based Scholarships</h3>
                        </div>
                        <p class="text-muted">Awarded to students who demonstrate exceptional academic performance in their previous board examinations or entrance tests.</p>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> <strong>Gold Medalists:</strong> 100% Tuition Waiver</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> <strong>A-Grade Holders (85%+):</strong> 50% Waiver</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> <strong>Top 5% in Entry Test:</strong> 25% Waiver</li>
                        </ul>
                        <div class="p-3 bg-light rounded">
                            <small class="text-dark fw-bold">Note: Cumulative GPA of 3.5+ required for renewal.</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Need Based -->
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-success text-white rounded-circle p-3 me-3">
                                <i class="fas fa-hand-holding-usd fa-2x"></i>
                            </div>
                            <h3 class="h4 fw-bold mb-0">Need-Based Financial Aid</h3>
                        </div>
                        <p class="text-muted">Designed to assist talented students from underprivileged backgrounds whose financial circumstances hinder their education.</p>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> <strong>Full Support:</strong> For orphan or disabled students</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> <strong>Partial Aid:</strong> Based on verifiable family income</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> <strong>Semester Installments:</strong> Flexible payment plans</li>
                        </ul>
                        <div class="p-3 bg-light rounded">
                            <small class="text-dark fw-bold">Requires proof of income and a physical interview.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Government & Special Categories -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <h2 class="display-6 fw-bold text-primary-custom mb-4">External & Special Category Scholarships</h2>
                <p class="lead mb-4">We collaborate with various national and international bodies to provide additional support.</p>
                
                <div class="accordion" id="scholarshipAccordion">
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#sc1">
                                Government & HEC Programs
                            </button>
                        </h2>
                        <div id="sc1" class="accordion-collapse collapse show" data-bs-parent="#scholarshipAccordion">
                            <div class="accordion-body text-muted">
                                Integration with HEC Need-Based Scholarships, PEEF, and other government-funded education initiatives.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#sc2">
                                Sports & Extra-Curricular
                            </button>
                        </h2>
                        <div id="sc2" class="accordion-collapse collapse" data-bs-parent="#scholarshipAccordion">
                            <div class="accordion-body text-muted">
                                Up to 100% scholarship for national-level athletes, debaters, and artists representing Meridian Global.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#sc3">
                                Kinship & Alumni Discount
                            </button>
                        </h2>
                        <div id="sc3" class="accordion-collapse collapse" data-bs-parent="#scholarshipAccordion">
                            <div class="accordion-body text-muted">
                                10% fee concession for the second sibling and 15% discount for Meridian Global alumni pursuing higher degrees.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 ps-lg-5">
                <div class="card border-0 shadow-lg p-4">
                    <h4 class="fw-bold mb-4">Eligibility & Renewal Rules</h4>
                    <div class="table-responsive">
                        <table class="table table-borderless table-sm mb-0">
                            <tbody>
                                <tr class="border-bottom">
                                    <td class="py-3"><i class="fas fa-info-circle text-primary me-2"></i> Minimum Attendance</td>
                                    <td class="py-3 fw-bold text-end">80% Required</td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="py-3"><i class="fas fa-info-circle text-primary me-2"></i> CGPA for Renewal</td>
                                    <td class="py-3 fw-bold text-end">3.0 to 3.5+</td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="py-3"><i class="fas fa-info-circle text-primary me-2"></i> Application Deadline</td>
                                    <td class="py-3 fw-bold text-end">Before Semester Start</td>
                                </tr>
                                <tr>
                                    <td class="py-3"><i class="fas fa-info-circle text-primary me-2"></i> Disciplinary Record</td>
                                    <td class="py-3 fw-bold text-end">Clean Record Only</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact Section -->
<section class="section-padding">
    <div class="container text-center">
        <h2 class="display-6 fw-bold text-primary-custom mb-5">Why We Support Our Students</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4">
                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                    <h5 class="fw-bold">Encourages Talent</h5>
                    <p class="text-muted">Motivating the best minds to achieve their highest academic potential without financial stress.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <i class="fas fa-users-cog fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Equal Access</h5>
                    <p class="text-muted">Promoting fairness in education by ensuring that income level is not a barrier to quality learning.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <i class="fas fa-award fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">University Reputation</h5>
                    <p class="text-muted">Building a legacy of excellence by attracting and retaining high-achieving student leaders.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Application CTA -->
<section class="section-padding bg-primary-custom text-white">
    <div class="container text-center">
        <h2 class="display-6 fw-bold mb-4">Ready to Apply for Financial Aid?</h2>
        <p class="lead mb-5 opacity-75">Applications for the Spring 2026 semester are now open. Visit the Student Affairs office or apply online.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="#" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary-custom">Apply Online Now</a>
            <a href="index.php?page=contact" class="btn btn-outline-light btn-lg rounded-pill px-5">Contact Advisor</a>
        </div>
    </div>
</section>
