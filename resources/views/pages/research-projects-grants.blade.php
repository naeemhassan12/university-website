@extends('layouts.app')

@section('title', 'Research Projects & Grants - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1532094349884-543bc11b234d?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Projects & Grants</h1>
        <p class="lead animate__animated animate__fadeInUp">Funding excellence and fueling innovation</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 mb-5 reveal">
            <div class="col-md-3 text-center">
                <div class="p-4 bg-light rounded-4">
                    <h2 class="fw-bold text-primary-custom">$45M</h2>
                    <p class="text-muted mb-0">Annual Funding</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="p-4 bg-light rounded-4">
                    <h2 class="fw-bold text-success">200+</h2>
                    <p class="text-muted mb-0">Active Projects</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="p-4 bg-light rounded-4">
                    <h2 class="fw-bold text-warning">50+</h2>
                    <p class="text-muted mb-0">Industry Partners</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="p-4 bg-light rounded-4">
                    <h2 class="fw-bold text-info">75+</h2>
                    <p class="text-muted mb-0">External Grants</p>
                </div>
            </div>
        </div>
        <div class="reveal">
            <h2 class="fw-bold mb-4">Featured Projects</h2>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 hover-lift">
                <h5 class="fw-bold">AI-Powered Early Diagnosis of Cardiovascular Disease</h5>
                <p class="small text-primary-custom fw-bold mb-1">PI: Dr. Sarah Mitchell | Funded by: National Health Foundation</p>
                <p class="small text-muted mb-0">Grant: $1.2M | Duration: 2024-2027</p>
            </div>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 hover-lift">
                <h5 class="fw-bold">Sustainable Smart Grid Solutions for Urban Areas</h5>
                <p class="small text-primary-custom fw-bold mb-1">PI: Prof. James Anderson | Funded by: Green Energy Initiative</p>
                <p class="small text-muted mb-0">Grant: $800K | Duration: 2025-2028</p>
            </div>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 hover-lift">
                <h5 class="fw-bold">Blockchain-Based Supply Chain Transparency</h5>
                <p class="small text-primary-custom fw-bold mb-1">PI: Dr. Maria Garcia | Funded by: Tech Innovation Fund</p>
                <p class="small text-muted mb-0">Grant: $500K | Duration: 2025-2027</p>
            </div>
        </div>
    </div>
</section>
@endsection
