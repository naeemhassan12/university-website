@extends('layouts.app')

@section('title', 'Faculty Overview - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Our Faculty</h1>
        <p class="lead animate__animated animate__fadeInUp">World-class educators dedicated to your success</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row align-items-center g-5 mb-5 reveal">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Inspiring Minds, Shaping Futures</h2>
                <p class="text-muted">Our faculty comprises over 500 distinguished educators, researchers, and industry professionals from around the world. They bring a wealth of experience, passion, and expertise to the classroom.</p>
                <p class="text-muted">With a student-to-faculty ratio of 15:1, our professors provide personalized attention and mentorship that helps every student thrive.</p>
                <div class="row g-3 mt-3">
                    <div class="col-4 text-center">
                        <h3 class="fw-bold text-primary-custom">500+</h3>
                        <small class="text-muted">Faculty Members</small>
                    </div>
                    <div class="col-4 text-center">
                        <h3 class="fw-bold text-success">85%</h3>
                        <small class="text-muted">PhD Holders</small>
                    </div>
                    <div class="col-4 text-center">
                        <h3 class="fw-bold text-warning">15:1</h3>
                        <small class="text-muted">Student Ratio</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1000&auto=format&fit=crop" alt="Faculty" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>
@endsection
