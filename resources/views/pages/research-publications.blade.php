@extends('layouts.app')

@section('title', 'Research & Publications - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Research & Publications</h1>
        <p class="lead animate__animated animate__fadeInUp">Explore our faculty's contributions to global knowledge</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Recent Publications</h2>
                @php
                $publications = [
                    ['title' => 'Advances in Neural Network Architecture for Edge Computing', 'author' => 'Dr. Sarah Mitchell et al.', 'journal' => 'IEEE Transactions on AI', 'year' => '2026'],
                    ['title' => 'Sustainable Engineering Practices in Developing Nations', 'author' => 'Prof. James Anderson', 'journal' => 'Journal of Engineering', 'year' => '2025'],
                    ['title' => 'The Impact of Digital Transformation on SME Growth', 'author' => 'Dr. Maria Garcia', 'journal' => 'Business Review Quarterly', 'year' => '2025'],
                    ['title' => 'Novel Drug Delivery Systems Using Nanotechnology', 'author' => 'Dr. Robert Chen', 'journal' => 'Nature Medicine', 'year' => '2026'],
                ];
                @endphp
                @foreach($publications as $pub)
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 hover-lift">
                    <h5 class="fw-bold mb-2">{{ $pub['title'] }}</h5>
                    <p class="small text-primary-custom fw-bold mb-1">{{ $pub['author'] }}</p>
                    <p class="small text-muted mb-0"><i class="fas fa-book me-1"></i> {{ $pub['journal'] }} | <i class="far fa-calendar me-1"></i> {{ $pub['year'] }}</p>
                </div>
                @endforeach
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
                    <h5 class="fw-bold mb-3">Publication Stats</h5>
                    <div class="text-center mb-3">
                        <h2 class="fw-bold text-primary-custom">1,200+</h2>
                        <p class="text-muted">Total Publications</p>
                    </div>
                    <hr>
                    <div class="text-center mb-3">
                        <h2 class="fw-bold text-success">45,000+</h2>
                        <p class="text-muted">Total Citations</p>
                    </div>
                    <hr>
                    <div class="text-center">
                        <h2 class="fw-bold text-warning">150+</h2>
                        <p class="text-muted mb-0">International Collaborations</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
