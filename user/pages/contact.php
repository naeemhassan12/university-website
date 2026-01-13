<?php
/**
 * Redesigned Contact Us Page
 * Purpose: Centralized communication hub for students and external inquiries.
 */
?>

<!-- Contact Header -->
<header class="section-padding bg-primary-custom text-white text-center position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: url('https://images.unsplash.com/photo-1516383748286-570433716b27?auto=format&fit=crop&w=1920&q=80') center/cover;"></div>
    <div class="container position-relative z-1 text-white">
        <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInDown text-white">Contact Us</h1>
        <p class="lead mb-0 animate__animated animate__fadeInUp text-white">We're here to help you every step of the way.</p>
    </div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            
            <!-- Contact Channels & Info -->
            <div class="col-lg-5 reveal">
                <div class="mb-5">
                    <h3 class="fw-bold text-primary-custom mb-3">Communication Channels</h3>
                    <p class="text-muted small">Whether you're a prospective student with questions about admissions or an industry partner looking to collaborate, reach out to us through the channels below.</p>
                </div>

                <!-- Contact Grid -->
                <div class="row g-4 mb-5">
                    <div class="col-12">
                        <div class="d-flex align-items-start p-3 bg-light rounded-3 transition-hover shadow-sm">
                            <div class="icon-box bg-primary-custom text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Main Campus</h6>
                                <p class="small text-muted mb-0">123 University Avenue, Education City, ED 54321</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 text-nowrap">
                        <div class="d-flex align-items-start p-3 bg-light rounded-3 transition-hover h-100 shadow-sm">
                            <div class="icon-box bg-secondary-custom text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">General Line</h6>
                                <p class="small text-muted mb-0">+1 (555) 123-4567</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 text-nowrap">
                        <div class="d-flex align-items-start p-3 bg-light rounded-3 transition-hover h-100 shadow-sm">
                            <div class="icon-box bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">General Inquiry</h6>
                                <p class="small text-muted mb-0">info@meridian.edu</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Office Timings -->
                <div class="mb-5 bg-primary-custom text-white p-4 rounded-4 shadow">
                    <h5 class="fw-bold mb-3"><i class="far fa-clock me-2"></i> Office Timings</h5>
                    <ul class="list-unstyled small mb-0">
                        <li class="d-flex justify-content-between mb-2 pb-2 border-bottom border-white border-opacity-10">
                            <span>Monday - Friday</span>
                            <span class="fw-bold">08:00 AM - 05:00 PM</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2 pb-2 border-bottom border-white border-opacity-10">
                            <span>Saturday</span>
                            <span class="fw-bold">09:00 AM - 01:00 PM</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>Sunday</span>
                            <span class="fw-bold text-danger">Closed</span>
                        </li>
                    </ul>
                </div>

                <!-- Admission Help Desk -->
                <div class="mb-5 p-4 border border-2 border-primary-custom border-opacity-10 rounded-4">
                    <h5 class="fw-bold text-primary-custom mb-3"><i class="fas fa-user-graduate me-2"></i> Admission Help Desk</h5>
                    <p class="small text-muted mb-3">Dedicated support for prospective students and applicants.</p>
                    <div class="d-flex align-items-center">
                        <a href="mailto:admissions@meridian.edu" class="text-primary-custom fw-bold small text-decoration-none me-4">
                            <i class="fas fa-envelope me-1"></i> admissions@meridian.edu
                        </a>
                        <a href="tel:+15559876543" class="text-primary-custom fw-bold small text-decoration-none">
                            <i class="fas fa-phone me-1"></i> +1 (555) 987-6543
                        </a>
                    </div>
                </div>

                <!-- Social Media -->
                <div>
                    <h6 class="fw-bold text-uppercase ls-2 mb-3">Follow Our Journey</h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-primary-custom rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-primary-custom rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-primary-custom rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="btn btn-primary-custom rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-primary-custom rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- Form & Map -->
            <div class="col-lg-7 reveal">
                <div class="bg-white p-1 rounded-4 shadow-lg overflow-hidden border border-light">
                    <!-- Contact Form -->
                    <div class="p-5">
                        <h3 class="fw-bold mb-4">Inquiry Form</h3>
                        <form onsubmit="return false;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-uppercase">Name</label>
                                    <input type="text" class="form-control bg-light border-0 py-3 rounded-3" placeholder="Your Full Name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-uppercase">Email</label>
                                    <input type="email" class="form-control bg-light border-0 py-3 rounded-3" placeholder="Your Email Address">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-uppercase">Interest</label>
                                    <select class="form-select bg-light border-0 py-3 rounded-3">
                                        <option selected>Select Inquiry Type</option>
                                        <option>Admission Inquiry</option>
                                        <option>Scholarship Inquiry</option>
                                        <option>Technical Support</option>
                                        <option>Other / General</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-uppercase">Message</label>
                                    <textarea class="form-control bg-light border-0 py-3 rounded-3" rows="5" placeholder="Tell us how we can help..."></textarea>
                                </div>
                                <div class="col-12 mt-4 text-end">
                                    <button type="submit" class="btn btn-primary-custom btn-lg rounded-pill px-5 shadow-sm fw-bold">Submit Inquiry</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Map Integration -->
                    <div class="mt-2">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3402.5513463625455!2d74.30236121510486!3d31.550416981358913!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39190372864f1e9f%3A0x6a0531bd90279d0b!2sGovernment%20College%20University%20Lahore%20(GCU)!5e0!3m2!1sen!2s!4v1655112345678!5m2!1sen!2s" 
                        width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.bg-primary-custom { background: #1f3e66 !important; }
.text-primary-custom { color: #1f3e66 !important; }
.ls-2 { letter-spacing: 2px; }
.transition-hover { transition: all 0.3s ease; }
.transition-hover:hover { transform: translateY(-5px); background: #fff !important; }
</style>