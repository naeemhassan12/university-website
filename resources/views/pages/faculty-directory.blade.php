@extends('layouts.app')

@section('title', 'Faculty Directory - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Faculty Directory</h1>
        <p class="lead animate__animated animate__fadeInUp">Find and connect with our distinguished faculty members</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            @php
            $faculty = [
                ['name' => 'Dr. Sarah Mitchell', 'dept' => 'Computer Science', 'img' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=300&auto=format&fit=crop', 'title' => 'Professor & Dean'],
                ['name' => 'Prof. James Anderson', 'dept' => 'Engineering', 'img' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=300&auto=format&fit=crop', 'title' => 'Associate Professor'],
                ['name' => 'Dr. Maria Garcia', 'dept' => 'Business', 'img' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=300&auto=format&fit=crop', 'title' => 'Professor'],
                ['name' => 'Dr. Robert Chen', 'dept' => 'Medical Sciences', 'img' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=300&auto=format&fit=crop', 'title' => 'Head of Department'],
                ['name' => 'Prof. Emily Brown', 'dept' => 'Arts & Humanities', 'img' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=300&auto=format&fit=crop', 'title' => 'Associate Professor'],
                ['name' => 'Dr. Michael Lee', 'dept' => 'Natural Sciences', 'img' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=300&auto=format&fit=crop', 'title' => 'Research Professor'],
            ];
            @endphp
            @foreach($faculty as $member)
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-lift text-center p-4">
                    <img src="{{ $member['img'] }}" alt="{{ $member['name'] }}" class="rounded-circle mx-auto mb-3 border border-3" style="width: 120px; height: 120px; object-fit: cover;">
                    <h5 class="fw-bold mb-1">{{ $member['name'] }}</h5>
                    <p class="small text-primary-custom fw-bold mb-1">{{ $member['title'] }}</p>
                    <p class="small text-muted mb-3">{{ $member['dept'] }}</p>
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-pill">View Profile</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
