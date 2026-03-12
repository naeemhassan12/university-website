@extends('layouts.app')

@section('title', 'Contact Us - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Contact Us</h1>
        <p class="lead animate__animated animate__fadeInUp">We'd love to hear from you</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5 reveal">
                <h3 class="fw-bold mb-4">Get In Touch</h3>
                <div class="d-flex mb-4">
                    <div class="icon-circle bg-primary-custom text-white me-3 flex-shrink-0" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background-color: #0b2f7ef9 !important;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Address</h6>
                        <p class="text-muted mb-0">123 University Ave, Education City, ED 54321</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="icon-circle bg-success text-white me-3 flex-shrink-0" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Phone</h6>
                        <p class="text-muted mb-0">+1 (555) 123-4567</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="icon-circle bg-warning text-white me-3 flex-shrink-0" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Email</h6>
                        <p class="text-muted mb-0">info@meridian.edu</p>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="icon-circle bg-info text-white me-3 flex-shrink-0" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Office Hours</h6>
                        <p class="text-muted mb-0">Mon - Fri: 8:00 AM - 5:00 PM</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 reveal">
                <div class="card border-0 shadow-lg rounded-4 p-5">
                    <h4 class="fw-bold mb-4">Send Us a Message</h4>
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input type="text" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email</label>
                                <input type="email" class="form-control" placeholder="Your Email" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Subject</label>
                                <input type="text" class="form-control" placeholder="Subject">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Message</label>
                                <textarea class="form-control" rows="5" placeholder="Your message..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-custom rounded-pill px-5 fw-bold">Send Message <i class="fas fa-paper-plane ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
