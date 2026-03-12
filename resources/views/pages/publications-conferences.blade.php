@extends('layouts.app')

@section('title', 'Publications & Conferences - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Publications & Conferences</h1>
        <p class="lead animate__animated animate__fadeInUp">Sharing knowledge with the global academic community</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-5 reveal">
            <div class="col-lg-7">
                <h2 class="fw-bold mb-4">Upcoming Conferences</h2>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 border-start border-4 border-primary">
                    <h5 class="fw-bold mb-1">International Conference on AI & Ethics 2026</h5>
                    <p class="small text-muted"><i class="far fa-calendar me-1"></i> May 15-17, 2026 | <i class="fas fa-map-marker-alt me-1"></i> Main Auditorium</p>
                    <p class="small text-muted mb-0">Keynote speakers from MIT, Stanford, and Oxford discussing responsible AI development.</p>
                </div>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 border-start border-4 border-success">
                    <h5 class="fw-bold mb-1">Global Sustainability Summit</h5>
                    <p class="small text-muted"><i class="far fa-calendar me-1"></i> July 8-10, 2026 | <i class="fas fa-map-marker-alt me-1"></i> Conference Center</p>
                    <p class="small text-muted mb-0">Focusing on clean energy, climate policy, and sustainable development goals.</p>
                </div>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 border-start border-4 border-warning">
                    <h5 class="fw-bold mb-1">Healthcare Innovation Symposium</h5>
                    <p class="small text-muted"><i class="far fa-calendar me-1"></i> September 20-22, 2026 | <i class="fas fa-map-marker-alt me-1"></i> Medical Campus</p>
                    <p class="small text-muted mb-0">Latest advances in telemedicine, genomics, and public health strategies.</p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
                    <h5 class="fw-bold mb-3">Publication Metrics</h5>
                    <div class="mb-3 pb-3 border-bottom text-center">
                        <h2 class="fw-bold text-primary-custom">1,200+</h2>
                        <p class="text-muted mb-0">Total Publications</p>
                    </div>
                    <div class="mb-3 pb-3 border-bottom text-center">
                        <h2 class="fw-bold text-success">45,000+</h2>
                        <p class="text-muted mb-0">Total Citations</p>
                    </div>
                    <div class="text-center">
                        <h2 class="fw-bold text-warning">30+</h2>
                        <p class="text-muted mb-0">Conferences Hosted</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
