<?php
/**
 * Hostel & Accommodation Page
 * Purpose: Comfortable and secure student living.
 */
?>

<!-- Hero Section -->
<header class="section-padding bg-primary-custom text-white text-center position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: url('https://images.unsplash.com/photo-1555854817-40e098ee7fdd?q=80&w=1920&auto=format&fit=crop') center/cover;"></div>
    <div class="container position-relative z-1">
        <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInDown text-white">Hostel & Accommodation</h1>
        <p class="lead mb-0 animate__animated animate__fadeInUp text-white" style="max-width: 800px; margin: 0 auto;">Providing a safe, comfortable, and disciplined residential environment that feels like home.</p>
    </div>
</header>

<!-- Introduction Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row align-items-center reveal">
            <div class="col-lg-12 text-center mb-5">
                <h6 class="text-secondary-custom text-uppercase fw-bold ls-2">Residential Life</h6>
                <h2 class="display-5 fw-bold mb-4">Your Home Away From Home</h2>
                <p class="text-muted lead mx-auto" style="max-width: 900px;">The university provides well-managed hostel facilities to ensure a safe, comfortable, and disciplined residential life. We believe a stable living environment is key to academic success.</p>
            </div>
        </div>

        <div class="row g-4 reveal">
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?q=80&w=800&auto=format&fit=crop" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Furnished Rooms">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Separate Facilities</h5>
                        <p class="text-muted small">Modern and secure separate hostel wings for male and female students, each with dedicated common areas.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?q=80&w=800&auto=format&fit=crop" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Dining">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Fully Furnished Rooms</h5>
                        <p class="text-muted small">Spacious rooms equipped with beds, study tables, wardrobes, and high-speed internet connectivity.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1567521464027-f127ff144326?q=80&w=800&auto=format&fit=crop" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Security">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Healthy Dining & Mess</h5>
                        <p class="text-muted small">Clean and hygienic dining halls serving nutritious, diverse, and well-balanced meals prepared with care.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Management & Security -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-5 align-items-center reveal">
            <div class="col-lg-6">
                <h6 class="text-secondary-custom text-uppercase fw-bold ls-2">Safety First</h6>
                <h2 class="display-5 fw-bold mb-4">Hostel Management & Security</h2>
                <div class="accordion border-0 shadow-sm rounded-4 overflow-hidden" id="mgmtAccordion">
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                <i class="fas fa-shield-alt text-primary-custom me-2"></i> 24/7 Security & Supervision
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#mgmtAccordion">
                            <div class="accordion-body text-muted small">
                                Continuous surveillance via CCTV and dedicated security personnel stationed at all entry points to ensure a 100% secure campus.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                <i class="fas fa-user-shield text-primary-custom me-2"></i> Wardens & Support Staff
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#mgmtAccordion">
                            <div class="accordion-body text-muted small">
                                Experienced wardens reside on-campus to provide guidance, maintain discipline, and assist students with any residential needs.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                <i class="fas fa-ambulance text-primary-custom me-2"></i> Emergency Response System
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#mgmtAccordion">
                            <div class="accordion-body text-muted small">
                                A dedicated emergency response protocol including 24/7 medical access and transportation for any urgent medical situations.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-5 bg-white rounded-4 shadow-lg border-start border-5 border-secondary-custom">
                    <h4 class="fw-bold mb-4">Quiet Study & Leisure</h4>
                    <p class="text-muted">Balancing academics with relaxation is vital. Our hostels provide specialized spaces for both.</p>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-book-reader text-primary-custom me-3 fa-lg"></i> <span>Common Study Halls</span></li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-tv text-primary-custom me-3 fa-lg"></i> <span>Common Rooms with Media Hubs</span></li>
                        <li class="mb-3 d-flex align-items-center"><i class="fas fa-wind text-primary-custom me-3 fa-lg"></i> <span>Indoor Recreational Area</span></li>
                        <li class="d-flex align-items-center"><i class="fas fa-gavel text-primary-custom me-3 fa-lg"></i> <span>Clear Rules & Regulations</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Outcomes Section -->
<section class="section-padding bg-primary-custom text-white">
    <div class="container text-center reveal">
        <h6 class="text-secondary-custom text-uppercase fw-bold ls-2 text-white">The Outcome</h6>
        <h2 class="display-5 fw-bold mb-5 text-white">The Residential Advantage</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-5 bg-white bg-opacity-10 rounded-4 border border-white border-opacity-10 h-100 transition-scale">
                    <div class="display-4 text-secondary-custom mb-3"><i class="fas fa-shield-virus"></i></div>
                    <h5 class="fw-bold text-white">Safe Living</h5>
                    <p class="opacity-75 small text-white">Peace of mind for both students and parents with top-tier security standards.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-5 bg-white bg-opacity-10 rounded-4 border border-white border-opacity-10 h-100 transition-scale">
                    <div class="display-4 text-secondary-custom mb-3"><i class="fas fa-user-graduate"></i></div>
                    <h5 class="fw-bold text-white">Focused Academics</h5>
                    <p class="opacity-75 small text-white">Minimized distractions and easy access to campus resources enhance GPA.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-5 bg-white bg-opacity-10 rounded-4 border border-white border-opacity-10 h-100 transition-scale">
                    <div class="display-4 text-secondary-custom mb-3"><i class="fas fa-couch"></i></div>
                    <h5 class="fw-bold text-white">Home-Like Atmosphere</h5>
                    <p class="opacity-75 small text-white">Fostering lifelong friendships in a warm, welcoming community.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section-padding bg-white text-center">
    <div class="container reveal">
        <h2 class="display-6 fw-bold mb-4">Book Your Space</h2>
        <p class="lead mb-5 text-muted">Hostel seats are limited. Apply early to secure your accommodation.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="index.php?page=contact" class="btn btn-secondary-custom rounded-pill px-5 py-3 shadow-lg">Inquire for Booking</a>
            <a href="index.php?page=students" class="btn btn-outline-primary rounded-pill px-5 py-3">Back to Student Life</a>
        </div>
    </div>
</section>

<style>
.backdrop-blur { backdrop-filter: blur(10px); }
.hover-lift { transition: transform 0.3s ease, box-shadow 0.3s ease; }
.hover-lift:hover { transform: translateY(-10px); box-shadow: 0 1rem 3rem rgba(0,0,0,.15)!important; }
.transition-scale { transition: transform 0.3s ease; }
.transition-scale:hover { transform: scale(1.05); }
.accordion-button:not(.collapsed) { background-color: var(--secondary-color); color: var(--primary-color); }
</style>
