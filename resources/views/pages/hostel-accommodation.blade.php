@extends('layouts.app')

@section('title', 'Hostel & Accommodation - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1555854877-bab0e564b8d5?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Hostel & Accommodation</h1>
        <p class="lead animate__animated animate__fadeInUp">A home away from home for our students</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Comfortable Living Spaces</h2>
                <p class="text-muted mb-4">Our on-campus hostels provide a safe, comfortable, and supportive living environment. Each hostel is equipped with modern amenities and supervised by experienced wardens.</p>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-wifi text-primary-custom me-2"></i> High-speed Wi-Fi throughout</li>
                    <li class="mb-3"><i class="fas fa-utensils text-success me-2"></i> Mess hall with nutritious meals</li>
                    <li class="mb-3"><i class="fas fa-shield-alt text-warning me-2"></i> 24/7 security & CCTV</li>
                    <li class="mb-3"><i class="fas fa-book text-info me-2"></i> Study rooms & common areas</li>
                    <li class="mb-3"><i class="fas fa-first-aid text-danger me-2"></i> On-site medical facility</li>
                    <li class="mb-3"><i class="fas fa-tshirt text-secondary me-2"></i> Laundry services</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
                    <h4 class="fw-bold mb-4">Room Options</h4>
                    <div class="card border-0 shadow-sm rounded-3 p-3 mb-3 bg-white">
                        <h6 class="fw-bold mb-1">Single Occupancy</h6>
                        <p class="small text-muted mb-0">Private room with attached bathroom & study desk</p>
                    </div>
                    <div class="card border-0 shadow-sm rounded-3 p-3 mb-3 bg-white">
                        <h6 class="fw-bold mb-1">Double Sharing</h6>
                        <p class="small text-muted mb-0">Shared room with individual beds & storage</p>
                    </div>
                    <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                        <h6 class="fw-bold mb-1">Premium Suite</h6>
                        <p class="small text-muted mb-0">Fully furnished with AC, mini-fridge & private bath</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
