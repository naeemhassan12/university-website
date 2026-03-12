@extends('layouts.app')

@section('title', 'Innovation & Patents - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Innovation & Patents</h1>
        <p class="lead animate__animated animate__fadeInUp">Turning research into real-world impact</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 mb-5 reveal">
            <div class="col-md-4 text-center">
                <div class="p-4 bg-light rounded-4">
                    <i class="fas fa-lightbulb text-warning display-4 mb-2"></i>
                    <h2 class="fw-bold text-primary-custom">85+</h2>
                    <p class="text-muted mb-0">Patents Filed</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="p-4 bg-light rounded-4">
                    <i class="fas fa-rocket text-danger display-4 mb-2"></i>
                    <h2 class="fw-bold text-primary-custom">12</h2>
                    <p class="text-muted mb-0">Startups Incubated</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="p-4 bg-light rounded-4">
                    <i class="fas fa-handshake text-success display-4 mb-2"></i>
                    <h2 class="fw-bold text-primary-custom">30+</h2>
                    <p class="text-muted mb-0">Industry Partnerships</p>
                </div>
            </div>
        </div>
        <div class="reveal">
            <h2 class="fw-bold mb-4">Technology Transfer & Commercialization</h2>
            <p class="text-muted mb-4">Our Office of Innovation & Industry Liaison bridges the gap between academic research and commercial applications. We support faculty and students in protecting intellectual property, licensing technologies, and launching startups.</p>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 hover-lift h-100">
                        <h5 class="fw-bold"><i class="fas fa-flask text-primary-custom me-2"></i> Innovation Lab</h5>
                        <p class="small text-muted mb-0">A dedicated space for prototyping, testing, and developing innovative products and solutions.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 hover-lift h-100">
                        <h5 class="fw-bold"><i class="fas fa-building text-success me-2"></i> Business Incubator</h5>
                        <p class="small text-muted mb-0">Mentorship, funding, and resources for student and faculty-led startups and ventures.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
