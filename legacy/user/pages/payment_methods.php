<?php
// DB is already included in root index.php
?>

<!-- Payment Methods Header -->
<header class="section-padding bg-primary-custom text-white text-center">
    <div class="container text-white">
        <h1 class="display-4 fw-bold text-white">Fee Payment Methods</h1>
        <p class="lead text-white">Providing secure, flexible, and convenient options to clear your academic dues at Meridian Global University.</p>
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php?page=finance" class="text-white">Finance</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Payment Methods</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Main Payment Options -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-primary-custom">Approved Payment Channels</h2>
            <p class="text-muted">Choose the method that works best for you. All transactions are secure and encrypted.</p>
        </div>

        <div class="row g-4">
            <!-- Bank Challan -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition-all text-center">
                    <div class="card-body p-4">
                        <div class="bg-light text-primary-custom rounded-circle p-4 d-inline-block mb-4">
                            <i class="fas fa-file-invoice-dollar fa-3x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Bank Challan System</h4>
                        <p class="text-muted">Generate a printed challan from the student portal and pay at any branch of our partner banks.</p>
                        <ul class="list-unstyled text-start small mt-4">
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> Instant validation at bank</li>
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> Receipt copy for your records</li>
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> No extra processing fee</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Online Banking -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition-all text-center">
                    <div class="card-body p-4">
                        <div class="bg-light text-primary-custom rounded-circle p-4 d-inline-block mb-4">
                            <i class="fas fa-mobile-alt fa-3x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Online & Mobile Banking</h4>
                        <p class="text-muted">Pay via 1Bill using any local bank app or mobile wallet (EasyPaisa, JazzCash, NayaPay).</p>
                        <ul class="list-unstyled text-start small mt-4">
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> 24/7 Availability</li>
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> Pay from the comfort of home</li>
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> Real-time payment confirmation</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- On-Campus Finance -->
            <div class="col-md-6 col-lg-4 mx-auto">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition-all text-center">
                    <div class="card-body p-4">
                        <div class="bg-light text-primary-custom rounded-circle p-4 d-inline-block mb-4">
                            <i class="fas fa-university fa-3x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">On-Campus Finance Office</h4>
                        <p class="text-muted">Pay via Pay Order or Demand Draft during office hours (09:00 AM - 04:00 PM) at the Admin Block.</p>
                        <ul class="list-unstyled text-start small mt-4">
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> Personalized assistance</li>
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> Pay Order/DD in favor of "MGU"</li>
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> Direct ledger reconciliation</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Installments & Policies -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="display-6 fw-bold text-primary-custom mb-4">Installment Facility</h2>
                <p class="lead text-muted">We understand that paying full fees at once can be challenging. Meridian Global offers flexible installment plans.</p>
                <div class="bg-white p-4 rounded shadow-sm mt-4">
                    <h5 class="fw-bold"><i class="fas fa-check-circle text-success me-2"></i> Semester Plan</h5>
                    <p class="text-muted mb-0">Divide your total semester fee into 3 equal installments. Requires approval from the Finance Advisor.</p>
                </div>
                <div class="bg-white p-4 rounded shadow-sm mt-3">
                    <h5 class="fw-bold"><i class="fas fa-check-circle text-success me-2"></i> Hardship Cases</h5>
                    <p class="text-muted mb-0">Special cases can apply for extended installment periods. Proof of financial hardship is mandatory.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg p-5 bg-primary-custom text-white">
                    <h3 class="fw-bold mb-4">Payment Deadlines & Late Fees</h3>
                    <ul class="list-unstyled">
                        <li class="mb-4">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-calendar-alt me-3 fa-lg"></i>
                                <h5 class="mb-0 fw-bold text-white">Standard Deadline</h5>
                            </div>
                            <p class="ms-4 ps-2 opacity-75">Fees must be cleared within the first 15 days of each semester.</p>
                        </li>
                        <li class="mb-4">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-clock me-3 fa-lg"></i>
                                <h5 class="mb-0 fw-bold text-white">First Grace Period</h5>
                            </div>
                            <p class="ms-4 ps-2 opacity-75">1,000 PKR late fee applies from Day 16 to Day 30.</p>
                        </li>
                        <li>
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-exclamation-triangle me-3 fa-lg"></i>
                                <h5 class="mb-0 fw-bold text-white">Final Notice</h5>
                            </div>
                            <p class="ms-4 ps-2 opacity-75">After Day 30, a fine of 100 PKR/day is charged. Enrollment may be suspended.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact Section -->
<section class="section-padding">
    <div class="container text-center">
        <h2 class="display-6 fw-bold text-primary-custom mb-5">The Benefit of Multiple Options</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4 rounded border h-100 hover-shadow bg-white">
                    <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Reduces Payment Issues</h5>
                    <p class="text-muted">Eliminates technical errors and long queues by providing diversified payment routes.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded border h-100 hover-shadow bg-white">
                    <i class="fas fa-bolt fa-3x text-warning mb-3"></i>
                    <h5 class="fw-bold">Saves Student Time</h5>
                    <p class="text-muted">Pay instantly from anywhere, allowing you to focus more on your academic success.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded border h-100 hover-shadow bg-white">
                    <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Improves Operations</h5>
                    <p class="text-muted">Better financial tracking and faster reconciliation for the university administration.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Need Help? -->
<section class="section-padding bg-dark text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-4 text-white">Having Trouble with Payments?</h2>
        <p class="lead mb-5 opacity-75">Our finance helpdesk is here to assist you with any transaction-related queries.</p>
        <div class="d-flex flex-wrap justify-content-center gap-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-envelope text-white me-2"></i>
                <span>finance@mgu.edu.pk</span>
            </div>
            <div class="d-flex align-items-center">
                <i class="fas fa-phone-alt text-white me-2"></i>
                <span>+92 42 111-MGU-00</span>
            </div>
        </div>
    </div>
</section>
