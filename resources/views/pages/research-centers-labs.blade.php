@extends('layouts.app')

@section('title', 'Research Centers & Labs - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1532094349884-543bc11b234d?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Research Centers & Laboratories</h1>
        <p class="lead animate__animated animate__fadeInUp">World-class facilities driving breakthrough discoveries</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            @php
            $centers = [
                ['name' => 'Center for AI & Machine Learning', 'icon' => 'fa-brain', 'desc' => 'GPU clusters, neural network labs, and NLP research facilities.'],
                ['name' => 'Biotechnology Research Center', 'icon' => 'fa-dna', 'desc' => 'Gene sequencing, molecular biology, and pharmaceutical research.'],
                ['name' => 'Clean Energy Lab', 'icon' => 'fa-solar-panel', 'desc' => 'Solar, wind, and hydrogen fuel cell research facilities.'],
                ['name' => 'Cybersecurity Operations Center', 'icon' => 'fa-shield-alt', 'desc' => 'Threat simulation, cryptography, and digital forensics lab.'],
                ['name' => 'Materials Science Lab', 'icon' => 'fa-atom', 'desc' => 'Advanced materials testing, nanotechnology, and polymer research.'],
                ['name' => 'Data Analytics Hub', 'icon' => 'fa-chart-bar', 'desc' => 'Big data processing, visualization, and statistical analysis center.'],
            ];
            @endphp
            @foreach($centers as $center)
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 hover-lift">
                    <i class="fas {{ $center['icon'] }} text-primary-custom display-5 mb-3"></i>
                    <h5 class="fw-bold">{{ $center['name'] }}</h5>
                    <p class="small text-muted mb-0">{{ $center['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
