<?php
// DB is already included in root index.php
?>

<!-- Fee Structure Header -->
<header class="section-padding bg-primary-custom text-white text-center">
    <div class="container text-white">
        <h1 class="display-4 fw-bold text-white">Academic Fee Structure</h1>
        <p class="lead text-white">Transparency and detailed information regarding academic fees for all degree programs at Meridian Global University.</p>
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php?page=finance" class="text-white">Finance</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Fee Structure</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Undergraduate Programs -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-primary-custom">Undergraduate Degree Programs</h2>
            <p class="text-muted">Per Semester Charges for Local and International Students</p>
        </div>

        <div class="card border-0 shadow-lg overflow-hidden mb-5">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-primary-custom text-white">
                        <tr>
                            <th class="p-3">Department / Program</th>
                            <th class="p-3">Credit Hours</th>
                            <th class="p-3">Local Students (PKR)</th>
                            <th class="p-3">International Students (USD)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="p-3 fw-bold">Computer Science & IT</td>
                            <td class="p-3">18</td>
                            <td class="p-3">150,000</td>
                            <td class="p-3">$1,200</td>
                        </tr>
                        <tr>
                            <td class="p-3 fw-bold">Software Engineering</td>
                            <td class="p-3">18</td>
                            <td class="p-3">155,000</td>
                            <td class="p-3">$1,250</td>
                        </tr>
                        <tr>
                            <td class="p-3 fw-bold">Business Administration (BBA)</td>
                            <td class="p-3">16</td>
                            <td class="p-3">135,000</td>
                            <td class="p-3">$1,100</td>
                        </tr>
                        <tr>
                            <td class="p-3 fw-bold">Medical Sciences (MBBS/BDS)</td>
                            <td class="p-3">Fixed</td>
                            <td class="p-3">250,000</td>
                            <td class="p-3">$1,500</td>
                        </tr>
                        <tr>
                            <td class="p-3 fw-bold">Electrical Engineering</td>
                            <td class="p-3">18</td>
                            <td class="p-3">160,000</td>
                            <td class="p-3">$1,300</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Graduate & PhD Section -->
        <div class="text-center mb-5 pt-5">
            <h2 class="display-6 fw-bold text-primary-custom">Graduate & PhD Programs</h2>
            <p class="text-muted">Advanced Research and Specialized Degrees</p>
        </div>

        <div class="card border-0 shadow-lg overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th class="p-3">Program Level</th>
                            <th class="p-3">Registration Fee</th>
                            <th class="p-3">Per Credit Hour</th>
                            <th class="p-3">Thesis/Research Fee</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="p-3 fw-bold">MS / M.Phil Programs</td>
                            <td class="p-3">25,000</td>
                            <td class="p-3">8,500</td>
                            <td class="p-3">40,000</td>
                        </tr>
                        <tr>
                            <td class="p-3 fw-bold">PhD Programs</td>
                            <td class="p-3">35,000</td>
                            <td class="p-3">12,000</td>
                            <td class="p-3">75,000</td>
                        </tr>
                        <tr>
                            <td class="p-3 fw-bold">Executive MBA</td>
                            <td class="p-3">30,000</td>
                            <td class="p-3">10,000</td>
                            <td class="p-3">30,000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Additional Charges -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 bg-white rounded shadow-sm border-top border-primary border-4 h-100">
                    <i class="fas fa-id-card fa-3x text-primary-custom mb-3"></i>
                    <h5 class="fw-bold">Admission Fee</h5>
                    <p class="text-muted mb-0">One-time payment of 25,000 PKR at the time of admission.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 bg-white rounded shadow-sm border-top border-primary border-4 h-100">
                    <i class="fas fa-flask fa-3x text-primary-custom mb-3"></i>
                    <h5 class="fw-bold">Lab Charges</h5>
                    <p class="text-muted mb-0">Variable lab and equipment charges (5,000 - 15,000 PKR) depending on program.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 bg-white rounded shadow-sm border-top border-primary border-4 h-100">
                    <i class="fas fa-file-invoice fa-3x text-primary-custom mb-3"></i>
                    <h5 class="fw-bold">Examination Fee</h5>
                    <p class="text-muted mb-0">Per semester examination processing fee of 5,000 PKR.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 bg-white rounded shadow-sm border-top border-primary border-4 h-100">
                    <i class="fas fa-globe fa-3x text-primary-custom mb-3"></i>
                    <h5 class="fw-bold">International Surcharge</h5>
                    <p class="text-muted mb-0">Additional registration and visa facilitation fees for overseas students.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why It Matters -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="display-6 fw-bold text-primary-custom mb-4">Why Transparency Matters?</h2>
                <p class="lead text-muted">We believe in building trust with our students and their families through clear financial communication.</p>
                <ul class="list-unstyled mt-4">
                    <li class="mb-3 d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                        <span><strong>Builds Trust:</strong> No hidden charges or unexpected costs.</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                        <span><strong>Reduces Confusion:</strong> Clear breakdown of all academic and miscellaneous fees.</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                        <span><strong>Helps Financial Planning:</strong> Accurately estimate the total cost of your degree.</span>
                    </li>
                </ul>
                <div class="mt-5">
                    <a href="index.php?page=contact" class="btn btn-primary-custom btn-lg rounded-pill px-5">Contact Finance Office</a>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1454165205744-3b78555e5572?auto=format&fit=crop&w=800&q=80" alt="Financial Planning" class="img-fluid rounded shadow-lg">
                    <div class="position-absolute bottom-0 end-0 bg-primary-custom text-white p-4 rounded shadow-lg translate-middle-x d-none d-md-block" style="margin-bottom: -30px;">
                        <h4 class="fw-bold mb-0">100% Transparent</h4>
                        <p class="mb-0 opacity-75">Meridian Global Standard</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section-padding bg-primary-custom text-white">
    <div class="container text-center">
        <h2 class="display-6 fw-bold mb-4">Already Enrolled?</h2>
        <p class="lead mb-5 opacity-75">You can pay your fees online using our secure payment portal.</p>
        <a href="index.php?page=finance" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary-custom">
            <i class="fas fa-credit-card me-2"></i> Access Payment Portal
        </a>
    </div>
</section>
