@extends('layouts.app')

@section('title', 'Fee Structure - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Fee Structure</h1>
        <p class="lead animate__animated animate__fadeInUp">Transparent and affordable education for all</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="table-responsive reveal">
            <table class="table table-hover shadow-sm rounded-4 overflow-hidden">
                <thead class="text-white" style="background-color: #0b2f7ef9;">
                    <tr>
                        <th class="p-3">Program</th>
                        <th class="p-3">Duration</th>
                        <th class="p-3">Semester Fee</th>
                        <th class="p-3">Annual Fee</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="p-3">BS Computer Science</td><td>4 Years</td><td>$2,500</td><td>$5,000</td></tr>
                    <tr><td class="p-3">BS Software Engineering</td><td>4 Years</td><td>$2,500</td><td>$5,000</td></tr>
                    <tr><td class="p-3">BS Artificial Intelligence</td><td>4 Years</td><td>$2,800</td><td>$5,600</td></tr>
                    <tr><td class="p-3">BS Electrical Engineering</td><td>4 Years</td><td>$3,000</td><td>$6,000</td></tr>
                    <tr><td class="p-3">BBA</td><td>4 Years</td><td>$2,200</td><td>$4,400</td></tr>
                    <tr><td class="p-3">MBBS</td><td>5 Years</td><td>$5,000</td><td>$10,000</td></tr>
                    <tr><td class="p-3">MBA</td><td>2 Years</td><td>$3,500</td><td>$7,000</td></tr>
                </tbody>
            </table>
        </div>
        <div class="alert alert-info mt-4 rounded-4">
            <i class="fas fa-info-circle me-2"></i> Fees are subject to change. Additional charges may apply for lab fees, event funds, and examination fees. Contact the finance office for the latest updates.
        </div>
    </div>
</section>
@endsection
