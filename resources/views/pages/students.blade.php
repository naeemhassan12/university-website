@extends('layouts.app')

@section('title', 'Student Life - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1523050854058-8df90110c476?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Student Life</h1>
        <p class="lead animate__animated animate__fadeInUp">Experience a vibrant and enriching campus community</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Life at Meridian</h2>
                <p class="text-muted mb-4">At Meridian Global University, student life extends far beyond the classroom. We offer a vibrant community where students can explore their passions, build lifelong friendships, and develop the skills they need to succeed.</p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 text-center hover-lift">
                            <i class="fas fa-users text-primary-custom display-5 mb-2"></i>
                            <h6 class="fw-bold">50+ Clubs</h6>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 text-center hover-lift">
                            <i class="fas fa-futbol text-success display-5 mb-2"></i>
                            <h6 class="fw-bold">20+ Sports</h6>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 text-center hover-lift">
                            <i class="fas fa-calendar-alt text-warning display-5 mb-2"></i>
                            <h6 class="fw-bold">100+ Events/Year</h6>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 text-center hover-lift">
                            <i class="fas fa-home text-info display-5 mb-2"></i>
                            <h6 class="fw-bold">Modern Hostels</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1523240715639-99f840e6988c?q=80&w=1000&auto=format&fit=crop" alt="Student Life" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>
@endsection
