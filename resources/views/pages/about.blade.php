@extends('layouts.app')

@section('title', 'About Us - Meridian Global University')

@section('content')
<!-- Page Header -->
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1562774053-701939374585?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">About Meridian Global University</h1>
        <p class="lead animate__animated animate__fadeInUp">Inspiring Excellence, Transforming Futures Since 1995</p>
    </div>
</section>

<!-- About Content -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <h6 class="text-secondary-custom text-uppercase fw-bold mb-2">Our Story</h6>
                <h2 class="display-6 fw-bold mb-4">A Legacy of Academic Excellence</h2>
                <p class="text-muted mb-3">Meridian Global University was founded in 1995 with a bold vision: to create a world-class institution that prepares students for global challenges. Over the decades, we have grown from a small college into a premier university recognized internationally.</p>
                <p class="text-muted mb-4">Our commitment to innovation, research, and community development has earned us a place among the top 5% of universities worldwide. We continue to evolve, adapt, and lead in an ever-changing educational landscape.</p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <h3 class="fw-bold text-primary-custom mb-0">30+</h3>
                            <small class="text-muted">Years of Excellence</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <h3 class="fw-bold text-primary-custom mb-0">50K+</h3>
                            <small class="text-muted">Alumni Worldwide</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 reveal">
                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c476?q=80&w=1000&auto=format&fit=crop" alt="Campus" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-5">
                    <div class="icon-circle bg-primary-custom text-white mb-4" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background-color: #0b2f7ef9 !important;">
                        <i class="fas fa-bullseye fs-3"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Our Mission</h3>
                    <p class="text-muted">To provide transformative education that empowers individuals to achieve their full potential, contribute to society, and excel in the global marketplace through innovative teaching, impactful research, and meaningful community engagement.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-5">
                    <div class="icon-circle bg-success text-white mb-4" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-eye fs-3"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Our Vision</h3>
                    <p class="text-muted">To be a globally recognized institution of higher learning known for its academic rigor, cutting-edge research, cultural diversity, and unwavering commitment to producing ethical leaders who drive positive change in the world.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
