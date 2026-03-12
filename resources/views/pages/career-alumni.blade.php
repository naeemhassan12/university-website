@extends('layouts.app')

@section('title', 'Career & Alumni - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Career & Alumni</h1>
        <p class="lead animate__animated animate__fadeInUp">Your success story starts here and continues forever</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Career Services</h2>
                <p class="text-muted mb-4">Our dedicated Career Development Center provides comprehensive support to help students and graduates achieve their professional goals.</p>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Career counseling & mentorship programs</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Resume building & interview preparation workshops</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Job fairs & industry networking events</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Internship placement assistance</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> On-campus recruitment drives</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Alumni Network</h2>
                <p class="text-muted mb-4">Join our thriving community of 50,000+ graduates making an impact globally across industries and sectors.</p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <h3 class="fw-bold text-primary-custom mb-0">50K+</h3>
                            <small class="text-muted">Alumni Worldwide</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <h3 class="fw-bold text-primary-custom mb-0">120+</h3>
                            <small class="text-muted">Countries Represented</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <h3 class="fw-bold text-primary-custom mb-0">95%</h3>
                            <small class="text-muted">Employment Rate</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <h3 class="fw-bold text-primary-custom mb-0">500+</h3>
                            <small class="text-muted">Partner Companies</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
