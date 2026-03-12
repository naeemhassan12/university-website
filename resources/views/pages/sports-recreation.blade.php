@extends('layouts.app')

@section('title', 'Sports & Recreation - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1461896836934-bd45ba688509?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Sports & Recreation</h1>
        <p class="lead animate__animated animate__fadeInUp">Stay active, stay healthy, stay competitive</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Athletic Excellence</h2>
                <p class="text-muted mb-4">Meridian offers world-class sports facilities and competitive athletic programs. Whether you're a serious athlete or enjoy recreational activities, there's something for everyone.</p>
                <div class="row g-3">
                    @php
                    $sports = ['Cricket', 'Football', 'Basketball', 'Tennis', 'Swimming', 'Table Tennis', 'Badminton', 'Athletics'];
                    @endphp
                    @foreach($sports as $sport)
                    <div class="col-6">
                        <div class="d-flex align-items-center p-2 bg-light rounded-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span class="fw-bold small">{{ $sport }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1461896836934-bd45ba688509?q=80&w=1000&auto=format&fit=crop" alt="Sports" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>
@endsection
