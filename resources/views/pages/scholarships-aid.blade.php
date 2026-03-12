@extends('layouts.app')

@section('title', 'Scholarships & Financial Aid - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Scholarships & Financial Aid</h1>
        <p class="lead animate__animated animate__fadeInUp">Investing in talent, empowering dreams</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center hover-lift border-top border-4 border-warning">
                    <i class="fas fa-trophy text-warning display-4 mb-3"></i>
                    <h5 class="fw-bold">Merit Scholarship</h5>
                    <h3 class="fw-bold text-primary-custom">Up to 100%</h3>
                    <p class="small text-muted">For students scoring 90%+ in their previous qualification. Automatically applied at admission.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center hover-lift border-top border-4 border-success">
                    <i class="fas fa-hand-holding-heart text-success display-4 mb-3"></i>
                    <h5 class="fw-bold">Need-Based Aid</h5>
                    <h3 class="fw-bold text-primary-custom">Up to 75%</h3>
                    <p class="small text-muted">Financial assistance for deserving students based on family income and demonstrated need.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center hover-lift border-top border-4 border-info">
                    <i class="fas fa-medal text-info display-4 mb-3"></i>
                    <h5 class="fw-bold">Sports Scholarship</h5>
                    <h3 class="fw-bold text-primary-custom">Up to 50%</h3>
                    <p class="small text-muted">For national-level athletes with outstanding achievements in their respective sports.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
