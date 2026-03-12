<?php
// DB is already included in root index.php
?>

<!-- Header Section -->
<header class="section-padding bg-primary-custom text-white text-center position-relative">
    <div class="container position-relative z-1 text-white">
        <h1 class="display-4 fw-bold mb-3 text-white">Faculty Profiles</h1>
        <p class="lead text-white opacity-75">Detailed professional credentials and scholarly contributions of our academic staff.</p>
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-white opacity-75">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php?page=faculty" class="text-white opacity-75">Faculty</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Profiles</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Overview Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80" alt="Academic Excellence" class="img-fluid rounded-4 shadow-lg">
                    <div class="position-absolute top-50 start-50 translate-middle text-center bg-white p-4 rounded-circle shadow-lg d-none d-md-block" style="width: 150px; height: 150px; display: flex; flex-direction: column; justify-content: center;">
                        <h4 class="fw-bold text-primary-custom mb-0">Scholarly</h4>
                        <p class="small text-muted mb-0">Depth</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ps-lg-4">
                    <h6 class="text-secondary-custom text-uppercase fw-bold ls-2 mb-3">Professional Standards</h6>
                    <h2 class="display-6 fw-bold text-primary-custom mb-4">Overview</h2>
                    <p class="lead text-muted">Each faculty member is provided with a detailed professional profile highlighting academic credentials, teaching responsibilities, and research contributions. These profiles reflect the academic depth and scholarly excellence of the university.</p>
                    <p class="text-muted">We maintain these profiles to ensure that our students and partners have a clear understanding of the expertise available within our institution.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Profile Content Section -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-primary-custom">What's in a Profile?</h2>
            <p class="text-muted">Comprehensive data points compiled for every academic staff member</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow transition-all bg-white rounded-4 border-top border-4 border-primary">
                    <div class="bg-light text-primary-custom rounded-pill p-3 d-inline-block mb-3">
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Academic Foundation</h5>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Highest qualifications</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Institutions attended</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Academic appointments</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow transition-all bg-white rounded-4 border-top border-4 border-primary">
                    <div class="bg-light text-primary-custom rounded-pill p-3 d-inline-block mb-3">
                        <i class="fas fa-chalkboard-teacher fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Pedagogical Impact</h5>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> UG & PG Courses taught</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Teaching experience</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Consultation hours</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow transition-all bg-white rounded-4 border-top border-4 border-primary">
                    <div class="bg-light text-primary-custom rounded-pill p-3 d-inline-block mb-3">
                        <i class="fas fa-microscope fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Research & Innovation</h5>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Publication record</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Research grants</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Specialization areas</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-6 mt-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow transition-all bg-white rounded-4">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="bg-light text-primary-custom rounded-circle p-4">
                                <i class="fas fa-award fa-2x"></i>
                            </div>
                        </div>
                        <div class="col">
                            <h5 class="fw-bold mb-2">Recognition & Honors</h5>
                            <p class="small text-muted mb-0">Listing of prestigious awards, honors, and international recognitions received throughout their career.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mt-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow transition-all bg-white rounded-4">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="bg-light text-primary-custom rounded-circle p-4">
                                <i class="fas fa-user-friends fa-2x"></i>
                            </div>
                        </div>
                        <div class="col">
                            <h5 class="fw-bold mb-2">Mentorship</h5>
                            <p class="small text-muted mb-0">Record of current and past MS and PhD students supervised, reflecting contribution to future scholars.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Purpose Section -->
<section class="section-padding bg-dark text-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-white">Purpose & Mission</h2>
            <p class="opacity-75">Why we maintain detailed academic profiles</p>
        </div>

        <div class="row g-4 text-center">
            <div class="col-lg-4">
                <div class="p-4 border border-secondary border-opacity-25 rounded-4 h-100">
                    <i class="fas fa-certificate fa-3x text-secondary-custom mb-4"></i>
                    <h4 class="fw-bold mb-3 text-white">Academic Credibility</h4>
                    <p class="opacity-75">Presenting the specialized expertise of our faculty with verified academic credibility to the global community.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 border border-secondary border-opacity-25 rounded-4 h-100">
                    <i class="fas fa-hands-helping fa-3x text-secondary-custom mb-4"></i>
                    <h4 class="fw-bold mb-3 text-white">Student Mentorship</h4>
                    <p class="opacity-75">Supporting students in finding the right mentors and guidance for their academic and professional journey.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 border border-secondary border-opacity-25 rounded-4 h-100">
                    <i class="fas fa-globe-americas fa-3x text-secondary-custom mb-4"></i>
                    <h4 class="fw-bold mb-3 text-white">Collaboration</h4>
                    <p class="opacity-75">Encouraging both national and international research collaboration by showcasing institutional expertise.</p>
                </div>
            </div>
        </div>

        <div class="mt-5 text-center">
            <a href="index.php?page=faculty" class="btn btn-secondary-custom btn-lg rounded-pill px-5 fw-bold">Explore Our Faculty</a>
        </div>
    </div>
</section>

<style>
.bg-primary-custom { background-color: #002147; }
.text-primary-custom { color: #002147 !important; }
.text-secondary-custom { color: #fdc800 !important; }
.btn-secondary-custom { background-color: #fdc800; border-color: #fdc800; color: #002147; }
.btn-secondary-custom:hover { background-color: #e6b800; color: #002147; transform: translateY(-2px); shadow: 0 5px 15px rgba(0,0,0,0.2); }
.ls-2 { letter-spacing: 2px; }
.hover-shadow:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important; }
.transition-all { transition: all 0.3s ease; }
.rounded-4 { border-radius: 1rem !important; }
</style>
