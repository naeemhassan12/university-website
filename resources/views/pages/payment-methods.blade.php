@extends('layouts.app')

@section('title', 'Payment Methods - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Payment Methods</h1>
        <p class="lead animate__animated animate__fadeInUp">Multiple convenient ways to pay your fees</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center hover-lift">
                    <i class="fas fa-university text-primary-custom display-4 mb-3"></i>
                    <h5 class="fw-bold">Bank Transfer</h5>
                    <p class="small text-muted">Direct deposit to our official university bank account with any major bank.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center hover-lift">
                    <i class="fas fa-credit-card text-success display-4 mb-3"></i>
                    <h5 class="fw-bold">Online Payment</h5>
                    <p class="small text-muted">Pay securely through our student portal using debit/credit cards.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center hover-lift">
                    <i class="fas fa-money-check-alt text-warning display-4 mb-3"></i>
                    <h5 class="fw-bold">Installment Plan</h5>
                    <p class="small text-muted">Split your fees into easy monthly installments with zero interest.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
