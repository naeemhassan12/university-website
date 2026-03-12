@extends('layouts.app')

@section('title', 'Advanced Labs - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1581093458791-9d42e3c7e117?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Advanced Labs</h1>
        <p class="lead animate__animated animate__fadeInUp">State-of-the-art facilities empowering hands-on learning</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            @php
            $labs = [
                ['name' => 'Artificial Intelligence Lab', 'icon' => 'fa-robot', 'desc' => 'Equipped with high-performance GPU clusters for deep learning and AI research.'],
                ['name' => 'Cybersecurity Lab', 'icon' => 'fa-shield-alt', 'desc' => 'A controlled environment for penetration testing and threat analysis.'],
                ['name' => 'Robotics & Automation Lab', 'icon' => 'fa-cogs', 'desc' => 'Industrial-grade robotic arms, 3D printers, and IoT prototyping stations.'],
                ['name' => 'Biomedical Research Lab', 'icon' => 'fa-microscope', 'desc' => 'Advanced microscopy, gene sequencing equipment, and wet lab facilities.'],
                ['name' => 'Physics & Electronics Lab', 'icon' => 'fa-atom', 'desc' => 'Precision instruments for circuit design, microwave research.'],
                ['name' => 'Chemistry Lab', 'icon' => 'fa-flask', 'desc' => 'Modern analytical equipment including spectrophotometers and chromatographs.'],
            ];
            @endphp
            @foreach($labs as $lab)
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 hover-lift">
                    <i class="fas {{ $lab['icon'] }} text-primary-custom display-5 mb-3"></i>
                    <h5 class="fw-bold">{{ $lab['name'] }}</h5>
                    <p class="small text-muted mb-0">{{ $lab['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
