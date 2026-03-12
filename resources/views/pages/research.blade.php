@extends('layouts.app')

@section('title', 'Research Hub - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1532094349884-543bc11b234d?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Research Hub</h1>
        <p class="lead animate__animated animate__fadeInUp">Driving Innovation Through Groundbreaking Research</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 mb-5 reveal">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Our Research Excellence</h2>
                <p class="text-muted">At Meridian Global University, research is at the heart of everything we do. Our faculty and students are engaged in cutting-edge research that addresses some of the world's most pressing challenges – from climate change and public health to artificial intelligence and sustainable energy.</p>
                <p class="text-muted">With $45M in annual research funding and partnerships with leading institutions worldwide, we are making a real impact on global knowledge and innovation.</p>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center bg-light">
                    <h3 class="fw-bold text-primary-custom">$45M</h3>
                    <p class="text-muted mb-2">Annual Research Funding</p>
                    <h3 class="fw-bold text-success">200+</h3>
                    <p class="text-muted mb-2">Active Research Projects</p>
                    <h3 class="fw-bold text-warning">15</h3>
                    <p class="text-muted mb-0">Research Centers</p>
                </div>
            </div>
        </div>
        <div class="row g-4 reveal">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 hover-lift">
                    <i class="fas fa-brain text-primary-custom display-5 mb-3"></i>
                    <h5 class="fw-bold">Artificial Intelligence</h5>
                    <p class="small text-muted">Our AI research lab focuses on machine learning, NLP, and ethical AI development.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 hover-lift">
                    <i class="fas fa-leaf text-success display-5 mb-3"></i>
                    <h5 class="fw-bold">Sustainability</h5>
                    <p class="small text-muted">Research in renewable energy, climate science, and environmental conservation.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 hover-lift">
                    <i class="fas fa-dna text-danger display-5 mb-3"></i>
                    <h5 class="fw-bold">Biomedical Sciences</h5>
                    <p class="small text-muted">Advancing healthcare through genomics, drug discovery and medical innovation.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
