@extends('layouts.app')

@section('title', 'Faculty Profiles - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Faculty Profiles</h1>
        <p class="lead animate__animated animate__fadeInUp">Detailed profiles of our distinguished educators</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-5 reveal">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Featured Faculty Members</h2>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <div class="d-flex align-items-start">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop" class="rounded-4 me-4" width="150" alt="Faculty">
                        <div>
                            <h4 class="fw-bold mb-1">Dr. Sarah Mitchell</h4>
                            <p class="text-primary-custom fw-bold mb-2">Professor & Dean, Computer Science</p>
                            <p class="text-muted small mb-2">Ph.D. from MIT | 20+ years of experience</p>
                            <p class="text-muted small">Specializes in AI, Machine Learning, and Data Science. Published 100+ research papers in top-tier journals.</p>
                        </div>
                    </div>
                </div>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <div class="d-flex align-items-start">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop" class="rounded-4 me-4" width="150" alt="Faculty">
                        <div>
                            <h4 class="fw-bold mb-1">Prof. James Anderson</h4>
                            <p class="text-primary-custom fw-bold mb-2">Associate Professor, Engineering</p>
                            <p class="text-muted small mb-2">Ph.D. from Stanford | 15+ years of experience</p>
                            <p class="text-muted small">Expert in robotics, automation, and mechanical engineering design with industry partnerships.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
                    <h5 class="fw-bold mb-3">Quick Facts</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="fas fa-users text-primary-custom me-2"></i> 500+ Faculty Members</li>
                        <li class="mb-3"><i class="fas fa-graduation-cap text-success me-2"></i> 85% with PhDs</li>
                        <li class="mb-3"><i class="fas fa-globe text-warning me-2"></i> From 40+ Countries</li>
                        <li class="mb-3"><i class="fas fa-award text-danger me-2"></i> 50+ Award Winners</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
