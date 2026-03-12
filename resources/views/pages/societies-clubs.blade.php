@extends('layouts.app')

@section('title', 'Societies & Clubs - Meridian Global University')

@section('content')
<section class="page-header position-relative overflow-hidden" style="min-height: 40vh; display: flex; align-items: center; background: url('https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(11, 47, 126, 0.85);"></div>
    <div class="container position-relative z-1 text-white text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Societies & Clubs</h1>
        <p class="lead animate__animated animate__fadeInUp">Find your passion, build your community</p>
    </div>
</section>

<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-4 reveal">
            @php
            $clubs = [
                ['name' => 'Tech & Innovation Society', 'icon' => 'fa-laptop-code', 'color' => 'primary', 'members' => '200+'],
                ['name' => 'Debate & Public Speaking', 'icon' => 'fa-microphone', 'color' => 'success', 'members' => '150+'],
                ['name' => 'Arts & Drama Club', 'icon' => 'fa-theater-masks', 'color' => 'warning', 'members' => '120+'],
                ['name' => 'Community Service', 'icon' => 'fa-hands-helping', 'color' => 'danger', 'members' => '180+'],
                ['name' => 'Photography Club', 'icon' => 'fa-camera', 'color' => 'info', 'members' => '100+'],
                ['name' => 'Music & Band Society', 'icon' => 'fa-music', 'color' => 'secondary', 'members' => '90+'],
            ];
            @endphp
            @foreach($clubs as $club)
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 rounded-4 p-4 hover-lift text-center">
                    <div class="icon-circle bg-{{ $club['color'] }} text-white mb-3 mx-auto" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas {{ $club['icon'] }} fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">{{ $club['name'] }}</h5>
                    <p class="small text-muted mb-2">{{ $club['members'] }} Active Members</p>
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-pill">Join Now</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
