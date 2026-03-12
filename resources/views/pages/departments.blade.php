@extends('layouts.app')

@section('title', 'Departments - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Our Departments</h1>
        <p class="lead animate__animated animate__fadeInUp">Explore our diverse range of academic departments</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            @php
            $departments = [
                ['name' => 'Computer Science & IT', 'icon' => 'fa-laptop-code', 'color' => 'primary', 'desc' => 'Cutting-edge programs in AI, cybersecurity, data science, and software engineering.'],
                ['name' => 'Engineering', 'icon' => 'fa-cogs', 'color' => 'success', 'desc' => 'Mechanical, electrical, civil, and environmental engineering programs.'],
                ['name' => 'Business & Management', 'icon' => 'fa-chart-line', 'color' => 'warning', 'desc' => 'MBA, finance, marketing, and entrepreneurship courses for future leaders.'],
                ['name' => 'Medical Sciences', 'icon' => 'fa-heartbeat', 'color' => 'danger', 'desc' => 'Comprehensive medical and health sciences programs with modern facilities.'],
                ['name' => 'Arts & Humanities', 'icon' => 'fa-palette', 'color' => 'info', 'desc' => 'Programs in literature, philosophy, history, and fine arts.'],
                ['name' => 'Natural Sciences', 'icon' => 'fa-flask', 'color' => 'secondary', 'desc' => 'Physics, chemistry, biology, and mathematics programs.'],
            ];
            @endphp
            @foreach($departments as $dept)
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-lift p-4">
                    <div class="icon-circle bg-{{ $dept['color'] }} text-white mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas {{ $dept['icon'] }} fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-2">{{ $dept['name'] }}</h5>
                    <p class="small text-muted mb-3">{{ $dept['desc'] }}</p>
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-pill">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
