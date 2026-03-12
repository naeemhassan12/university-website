@extends('layouts.app')

@section('title', 'Meridian Global University - Excellence in Education')

@section('content')
<!-- Redesigned Home Page Overview -->

<!-- Hero Section -->
<header class="hero-section position-relative overflow-hidden" style="min-height: 90vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-primary-custom opacity-75" style="background-color: #0b2f7ef9 !important;"></div>
    <div class="container position-relative z-1 text-white">
        <div class="row">
            <div class="col-lg-8">
                <div class="d-flex align-items-center mb-4 animate__animated animate__fadeInDown">
                    <div class="bg-white p-2 rounded-circle me-3" style="width: 60px; height: 60px;">
                         <img src="{{ asset('assets/image/logo.png') }}" alt="Logo" class="img-fluid" onerror="this.src='https://cdn-icons-png.flaticon.com/512/2991/2991148.png'">
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold ls-2 text-uppercase text-white">Meridian Global University</h5>
                        <p class="small mb-0 text-white">Inspiring Excellence, Transforming Futures</p>
                    </div>
                </div>
                <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInLeft text-white">Empowering the Next Generation of Global Leaders</h1>
                <p class="lead mb-5 animate__animated animate__fadeInUp animate__delay-1s text-white" style="max-width: 600px;">
                    Ranked among the top 5% of universities worldwide, Meridian offers a cutting-edge curriculum, world-class faculty, and a vibrant campus life designed for your success.
                </p>
                <div class="d-flex gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#admissionModal" class="btn btn-apply btn-lg rounded-pill px-5 shadow-lg">Apply Now</a>
                    <a href="{{ url('/admission-criteria') }}" class="btn btn-outline-light btn-lg rounded-pill px-5">Admission Criteria</a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Impact Highlights -->
<section class="section-padding bg-light position-relative" style="margin-top: -80px; z-index: 10;">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-lg h-100 rounded-4 overflow-hidden text-center p-4 hover-lift bg-white">
                    <div class="icon-circle bg-primary-custom text-white mb-3 mx-auto shadow-sm" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background-color: #0b2f7ef9 !important;">
                        <i class="fas fa-graduation-cap fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">85+ Programs</h5>
                    <p class="small text-muted mb-0">Diverse undergraduate and graduate programs tailored for careers.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-lg h-100 rounded-4 overflow-hidden text-center p-4 hover-lift bg-white">
                    <div class="icon-circle bg-success text-white mb-3 mx-auto shadow-sm" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-bullhorn fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Admissions Open</h5>
                    <p class="small text-muted mb-0">Fall 2026 intake is now live. Secure your future today.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-lg h-100 rounded-4 overflow-hidden text-center p-4 hover-lift bg-white">
                    <div class="icon-circle bg-warning text-white mb-3 mx-auto shadow-sm" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-hand-holding-usd fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Scholarships</h5>
                    <p class="small text-muted mb-0">Up to 100% merit-based awards for exceptional students.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-lg h-100 rounded-4 overflow-hidden text-center p-4 hover-lift bg-white">
                    <div class="icon-circle bg-info text-white mb-3 mx-auto shadow-sm" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-microscope fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Research Impact</h5>
                    <p class="small text-muted mb-0">$45M annual funding driving global innovation.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VC Message Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 reveal">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=1000&auto=format&fit=crop" alt="Vice Chancellor" class="img-fluid rounded-4 shadow-xl" onerror="this.src='https://cdn-icons-png.flaticon.com/512/2991/2991148.png'">
                    <div class="bg-primary-custom text-white p-4 rounded shadow position-absolute bottom-0 end-0 me-n3 mb-n3 d-none d-md-block" style="background-color: #0b2f7ef9 !important;">
                        <h6 class="fw-bold mb-0">Prof. Elizabeth Morgan</h6>
                        <p class="small mb-0 opacity-75">Vice Chancellor</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 reveal">
                <h6 class="text-secondary-custom text-uppercase fw-bold mb-2 ls-2">Leadership Message</h6>
                <h2 class="display-5 fw-bold mb-4">A Welcome Note</h2>
                <p class="lead text-muted mb-4 font-italic">"Education is the most powerful weapon which you can use to change the world. At Meridian, we provide the platform for you to become that change."</p>
                <p class="text-muted mb-5">
                    Our commitment to academic excellence and social responsibility has made us a beacon of hope for thousands of students globally. We invite you to join our community of thinkers, creators, and innovators.
                </p>
                <a href="{{ url('/about') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold">Read Full Message <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- News & Events -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5 reveal">
            <div>
                <h6 class="text-secondary-custom text-uppercase fw-bold ls-2">Stay Updated</h6>
                <h2 class="display-6 fw-bold">News & Events</h2>
            </div>
            <a href="#" class="text-primary-custom fw-bold text-decoration-none d-none d-md-block">View All News <i class="fas fa-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4 reveal">
            <!-- News Item 1 -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-lift">
                    <img src="https://images.unsplash.com/photo-1540575861501-7cf05a4b125a?q=80&w=800&auto=format&fit=crop" class="card-img-top" alt="News" onerror="this.src='https://cdn-icons-png.flaticon.com/512/2232/2232688.png'">
                    <div class="card-body p-4">
                        <span class="badge bg-primary-custom mb-3" style="background-color: #0b2f7ef9 !important;">Academic</span>
                        <h5 class="fw-bold mb-3">Global AI Summit hosted at North Ridge Campus</h5>
                        <p class="small text-muted mb-4">Over 50 international speakers gathered to discuss the ethics of Artificial Intelligence.</p>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-muted"><i class="far fa-calendar-alt me-2"></i> March 12, 2026</span>
                            <a href="#" class="btn btn-link link-primary p-0 fw-bold small text-decoration-none">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- News Item 2 -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-lift">
                    <img src="https://images.unsplash.com/photo-1523287562758-66c7fc58967f?q=80&w=800&auto=format&fit=crop" class="card-img-top" alt="Campus News" onerror="this.src='https://cdn-icons-png.flaticon.com/512/2232/2232688.png'">
                    <div class="card-body p-4">
                        <span class="badge bg-success mb-3">Achievement</span>
                        <h5 class="fw-bold mb-3">Meridian Robotics Team Wins National Championship</h5>
                        <p class="small text-muted mb-4">Our students took home the first prize for their innovative agricultural drone design.</p>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-muted"><i class="far fa-calendar-alt me-2"></i> Feb 28, 2026</span>
                            <a href="#" class="btn btn-link link-primary p-0 fw-bold small text-decoration-none">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- News Item 3 -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-lift">
                    <img src="https://images.unsplash.com/photo-1523240715639-99f840e6988c?q=80&w=800&auto=format&fit=crop" class="card-img-top" alt="Admission News" onerror="this.src='https://cdn-icons-png.flaticon.com/512/2232/2232688.png'">
                    <div class="card-body p-4">
                        <span class="badge bg-warning text-dark mb-3">Admissions</span>
                        <h5 class="fw-bold mb-3">Fall 2026 Prospectus is Now Available Online</h5>
                        <p class="small text-muted mb-4">Download the latest guide to explore new programs and scholarship opportunities.</p>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-muted"><i class="far fa-calendar-alt me-2"></i> Feb 15, 2026</span>
                            <a href="#" class="btn btn-link link-primary p-0 fw-bold small text-decoration-none">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Student Testimonials -->
<section class="section-padding bg-primary-custom text-white overflow-hidden" style="background-color: #0b2f7ef9 !important;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h6 class="text-secondary-custom text-uppercase fw-bold ls-2">Voices of Meridian</h6>
            <h2 class="display-6 fw-bold">Student Success Stories</h2>
        </div>

        <div class="row g-4 reveal">
            <div class="col-lg-4">
                <div class="p-5 bg-white bg-opacity-10 rounded-4 h-100 position-relative border border-white border-opacity-10">
                    <i class="fas fa-quote-left display-4 position-absolute top-0 end-0 m-4 opacity-10"></i>
                    <p class="mb-4">"The research opportunities at Meridian are unparalleled. Working in the AI lab on real-world projects paved the way for my career at Google."</p>
                    <div class="d-flex align-items-center mt-auto">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop" class="rounded-circle me-3 border border-3 border-white border-opacity-25" width="60" alt="Student">
                        <div>
                            <h6 class="fw-bold mb-0">James Wilson</h6>
                            <p class="small mb-0 opacity-75">Computer Science, Class of '24</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-5 bg-white bg-opacity-10 rounded-4 h-100 position-relative border border-white border-opacity-10">
                    <i class="fas fa-quote-left display-4 position-absolute top-0 end-0 m-4 opacity-10"></i>
                    <p class="mb-4">"I received a 100% merit scholarship which allowed me to focus entirely on my studies. The support system here is incredible."</p>
                    <div class="d-flex align-items-center mt-auto">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=200&auto=format&fit=crop" class="rounded-circle me-3 border border-3 border-white border-opacity-25" width="60" alt="Student">
                        <div>
                            <h6 class="fw-bold mb-0">Sarah Jenkins</h6>
                            <p class="small mb-0 opacity-75">Business Admin, Class of '25</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-5 bg-white bg-opacity-10 rounded-4 h-100 position-relative border border-white border-opacity-10">
                    <i class="fas fa-quote-left display-4 position-absolute top-0 end-0 m-4 opacity-10"></i>
                    <p class="mb-4">"The diversity on campus is inspiring. I've made friends from over 20 different countries while working on global health initiatives."</p>
                    <div class="d-flex align-items-center mt-auto">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop" class="rounded-circle me-3 border border-3 border-white border-opacity-25" width="60" alt="Student">
                        <div>
                            <h6 class="fw-bold mb-0">David Chen</h6>
                            <p class="small mb-0 opacity-75">Public Health, Class of '23</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Action Hub -->
<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="row g-4 justify-content-center text-center">
            <div class="col-md-3">
                <a href="#" data-bs-toggle="modal" data-bs-target="#admissionModal" class="d-block p-4 text-decoration-none transition-hover rounded-4">
                    <i class="fas fa-paper-plane text-primary-custom display-6 mb-3"></i>
                    <h6 class="fw-bold text-dark">Apply Now</h6>
                    <p class="small text-muted mb-0">Start your journey today</p>
                </a>
            </div>
            <div class="col-md-3 border-start">
                <a href="#" class="d-block p-4 text-decoration-none transition-hover rounded-4">
                    <i class="fas fa-file-download text-primary-custom display-6 mb-3"></i>
                    <h6 class="fw-bold text-dark">Download Prospectus</h6>
                    <p class="small text-muted mb-0">Explore our 2026 guide</p>
                </a>
            </div>
            <div class="col-md-3 border-start">
                <a href="{{ url('/contact') }}" class="d-block p-4 text-decoration-none transition-hover rounded-4">
                    <i class="fas fa-headset text-primary-custom display-6 mb-3"></i>
                    <h6 class="fw-bold text-dark">Help Desk</h6>
                    <p class="small text-muted mb-0">Talk to our counselors</p>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@section('styles')
<style>
.ls-2 { letter-spacing: 2px; }
.transition-hover { transition: all 0.3s ease; }
.transition-hover:hover { background: #f8f9fa; transform: translateY(-5px); }
.hero-section::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 15vh;
    background: linear-gradient(to top, rgba(248,249,250,1), transparent);
    z-index: 2;
}
.shadow-xl { box-shadow: 0 2rem 5rem rgba(0,0,0,.175)!important; }
</style>
@endsection
