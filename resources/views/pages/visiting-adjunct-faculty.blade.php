@extends('layouts.app')

@section('title', 'Visiting & Adjunct Faculty - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Visiting & Adjunct Faculty</h1>
        <p class="lead animate__animated animate__fadeInUp">Industry leaders and global scholars enriching our classrooms</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Distinguished Visiting Scholars</h2>
                <p class="text-muted mb-4">Our visiting and adjunct faculty program brings industry experts, international scholars, and renowned professionals to campus, providing students with real-world insights and global perspectives.</p>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
                    <h5 class="fw-bold mb-1">Prof. David Williams</h5>
                    <p class="small text-primary-custom fw-bold">Visiting Professor, Data Science | From: MIT</p>
                    <p class="small text-muted mb-0">Expert in big data analytics, currently conducting a workshop series on data-driven decision making.</p>
                </div>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
                    <h5 class="fw-bold mb-1">Dr. Ayesha Khan</h5>
                    <p class="small text-primary-custom fw-bold">Adjunct Professor, Public Health | From: WHO</p>
                    <p class="small text-muted mb-0">Leading a special course on global health policy and pandemic preparedness.</p>
                </div>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
                    <h5 class="fw-bold mb-1">Mr. Thomas Reed</h5>
                    <p class="small text-primary-custom fw-bold">Industry Fellow, Business | From: McKinsey & Co.</p>
                    <p class="small text-muted mb-0">Running a mentorship program on strategic consulting and business transformation.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
                    <h5 class="fw-bold mb-3">Program Highlights</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="fas fa-star text-warning me-2"></i> 30+ Visiting Scholars per year</li>
                        <li class="mb-3"><i class="fas fa-globe text-primary-custom me-2"></i> From 15+ countries</li>
                        <li class="mb-3"><i class="fas fa-briefcase text-success me-2"></i> Industry partnerships</li>
                        <li class="mb-3"><i class="fas fa-chalkboard-teacher text-info me-2"></i> Special lecture series</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
