@extends('layouts.app')

@section('title', 'Campus Life - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Campus Life</h1>
        <p class="lead animate__animated animate__fadeInUp">A world-class campus designed for learning & living</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-lift">
                    <img src="https://images.unsplash.com/photo-1562774053-701939374585?q=80&w=600&auto=format&fit=crop" class="card-img-top" alt="Library">
                    <div class="card-body p-4">
                        <h5 class="fw-bold">Central Library</h5>
                        <p class="small text-muted">Our state-of-the-art library houses over 500,000 volumes and provides 24/7 access to digital resources.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-lift">
                    <img src="https://images.unsplash.com/photo-1567521464027-f127ff144326?q=80&w=600&auto=format&fit=crop" class="card-img-top" alt="Cafeteria">
                    <div class="card-body p-4">
                        <h5 class="fw-bold">Dining & Cafeterias</h5>
                        <p class="small text-muted">Multiple dining options across campus serving diverse cuisines to satisfy every palate.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-lift">
                    <img src="https://images.unsplash.com/photo-1540575861501-7cf05a4b125a?q=80&w=600&auto=format&fit=crop" class="card-img-top" alt="Auditorium">
                    <div class="card-body p-4">
                        <h5 class="fw-bold">Auditorium & Halls</h5>
                        <p class="small text-muted">Modern auditoriums and event halls for seminars, conferences, and cultural performances.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
