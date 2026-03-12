@extends('layouts.app')

@section('title', 'Finance Overview - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Finance & Accounts</h1>
        <p class="lead animate__animated animate__fadeInUp">Transparent and accessible financial services</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Financial Services</h2>
                <p class="text-muted mb-4">The Finance Department at Meridian Global University is dedicated to providing transparent, efficient, and student-friendly financial services. We offer multiple payment options, flexible installment plans, and comprehensive scholarship and aid programs.</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="{{ url('/fee-structure') }}" class="card border-0 shadow-sm rounded-4 p-4 text-decoration-none hover-lift h-100">
                            <i class="fas fa-file-invoice-dollar text-primary-custom display-5 mb-3"></i>
                            <h5 class="fw-bold text-dark">Fee Structure</h5>
                            <p class="small text-muted mb-0">View detailed fee breakdowns for all programs.</p>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ url('/scholarships-aid') }}" class="card border-0 shadow-sm rounded-4 p-4 text-decoration-none hover-lift h-100">
                            <i class="fas fa-hand-holding-usd text-success display-5 mb-3"></i>
                            <h5 class="fw-bold text-dark">Scholarships & Aid</h5>
                            <p class="small text-muted mb-0">Explore financial support opportunities.</p>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ url('/payment-methods') }}" class="card border-0 shadow-sm rounded-4 p-4 text-decoration-none hover-lift h-100">
                            <i class="fas fa-credit-card text-warning display-5 mb-3"></i>
                            <h5 class="fw-bold text-dark">Payment Methods</h5>
                            <p class="small text-muted mb-0">Multiple convenient payment options.</p>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 hover-lift h-100">
                            <i class="fas fa-headset text-info display-5 mb-3"></i>
                            <h5 class="fw-bold">Finance Help Desk</h5>
                            <p class="small text-muted mb-0">Contact us at finance@meridian.edu for any queries.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
                    <h5 class="fw-bold mb-3">Important Dates</h5>
                    <div class="mb-3 pb-3 border-bottom">
                        <small class="text-muted">Fee Submission Deadline</small>
                        <h6 class="fw-bold mb-0">March 31, 2026</h6>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <small class="text-muted">Scholarship Application</small>
                        <h6 class="fw-bold mb-0">April 15, 2026</h6>
                    </div>
                    <div>
                        <small class="text-muted">Installment Plan Registration</small>
                        <h6 class="fw-bold mb-0">Open Year-round</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
