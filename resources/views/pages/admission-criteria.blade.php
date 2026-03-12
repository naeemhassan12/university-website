@extends('layouts.app')

@section('title', 'Admission Criteria - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1523240715639-99f840e6988c?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Admission Criteria</h1>
        <p class="lead animate__animated animate__fadeInUp">Your pathway to joining Meridian Global University</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-5 reveal">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">General Requirements</h2>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold text-primary-custom mb-3"><i class="fas fa-graduation-cap me-2"></i> Undergraduate Programs (BS)</h5>
                    <ul class="mb-0">
                        <li class="mb-2">Minimum 50% marks in Intermediate (FSc/FA/ICS) or equivalent (A-Level/DAE)</li>
                        <li class="mb-2">Valid CNIC or B-Form</li>
                        <li class="mb-2">Entry test score (Meridian Admission Test or equivalent)</li>
                        <li class="mb-2">Interview (for selected programs)</li>
                    </ul>
                </div>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold text-success mb-3"><i class="fas fa-user-graduate me-2"></i> Graduate Programs (MS/MBA)</h5>
                    <ul class="mb-0">
                        <li class="mb-2">Bachelor's degree with minimum CGPA 2.5/4.0 or 60% marks</li>
                        <li class="mb-2">GAT General or GRE score (where applicable)</li>
                        <li class="mb-2">Statement of Purpose</li>
                        <li class="mb-2">Two letters of recommendation</li>
                    </ul>
                </div>
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold text-warning mb-3"><i class="fas fa-stethoscope me-2"></i> Medical Programs (MBBS/BDS)</h5>
                    <ul class="mb-0">
                        <li class="mb-2">Minimum 60% in FSc (Pre-Medical) or A-Level equivalent</li>
                        <li class="mb-2">Valid MDCAT score</li>
                        <li class="mb-2">Medical fitness certificate</li>
                        <li class="mb-2">Character certificate from previous institution</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-light mb-4">
                    <h5 class="fw-bold mb-3">How to Apply</h5>
                    <div class="d-flex align-items-start mb-3">
                        <span class="badge bg-primary-custom rounded-pill me-3 p-2" style="background-color: #0b2f7ef9 !important;">1</span>
                        <div>
                            <h6 class="fw-bold mb-0">Fill Application</h6>
                            <small class="text-muted">Complete the online form</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <span class="badge bg-primary-custom rounded-pill me-3 p-2" style="background-color: #0b2f7ef9 !important;">2</span>
                        <div>
                            <h6 class="fw-bold mb-0">Submit Documents</h6>
                            <small class="text-muted">Upload required documents</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <span class="badge bg-primary-custom rounded-pill me-3 p-2" style="background-color: #0b2f7ef9 !important;">3</span>
                        <div>
                            <h6 class="fw-bold mb-0">Entry Test</h6>
                            <small class="text-muted">Appear for the admission test</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <span class="badge bg-success rounded-pill me-3 p-2">4</span>
                        <div>
                            <h6 class="fw-bold mb-0">Get Admitted!</h6>
                            <small class="text-muted">Receive your offer letter</small>
                        </div>
                    </div>
                </div>
                <a href="#" data-bs-toggle="modal" data-bs-target="#admissionModal" class="btn btn-primary-custom btn-lg w-100 rounded-pill fw-bold">
                    Apply Now <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
