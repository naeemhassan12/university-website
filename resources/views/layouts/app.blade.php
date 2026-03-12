<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Meridian Global University - Excellence in Education')</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/image/favicon.png') }}" type="image/png">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @yield('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">
        <img src="{{ asset('assets/image/logo.png') }}" alt="Meridian Global University" height="100" class="logo-animate">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Academics
          </a>
          <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="{{ url('/departments') }}">All Departments</a></li>
            <li><a class="dropdown-item" href="{{ url('/career-alumni') }}">Career & Alumni</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ url('/research') }}">Research Hub</a></li>
            <li><a class="dropdown-item" href="{{ url('/labs') }}">Advanced Labs</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="facultyDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Faculty
          </a>
          <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="facultyDropdown">
            <li><a class="dropdown-item" href="{{ url('/faculty') }}">Faculty Overview</a></li>
            <li><a class="dropdown-item" href="{{ url('/faculty-directory') }}">Faculty Directory</a></li>
            <li><a class="dropdown-item" href="{{ url('/faculty-profiles') }}">Faculty Profiles</a></li>
            <li><a class="dropdown-item" href="{{ url('/research-publications') }}">Research & Publications</a></li>
            <li><a class="dropdown-item" href="{{ url('/visiting-adjunct-faculty') }}">Visiting & Adjunct Faculty</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="studentDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Student Life
          </a>
          <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="studentDropdown">
            <li><a class="dropdown-item" href="{{ url('/students') }}">Student Life Overview</a></li>
            <li><a class="dropdown-item" href="{{ url('/campus-life') }}">Campus Life</a></li>
            <li><a class="dropdown-item" href="{{ url('/societies-clubs') }}">Societies & Clubs</a></li>
            <li><a class="dropdown-item" href="{{ url('/sports-recreation') }}">Sports & Recreation</a></li>
            <li><a class="dropdown-item" href="{{ url('/hostel-accommodation') }}">Hostel & Accommodation</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="financeDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Finance
          </a>
          <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="financeDropdown">
            <li><a class="dropdown-item" href="{{ url('/finance') }}">Finance Overview</a></li>
            <li><a class="dropdown-item" href="{{ url('/fee-structure') }}">Fee Structure</a></li>
            <li><a class="dropdown-item" href="{{ url('/scholarships-aid') }}">Scholarships & Aid</a></li>
            <li><a class="dropdown-item" href="{{ url('/payment-methods') }}">Payment Methods</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="researchDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Research
          </a>
          <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="researchDropdown">
            <li><a class="dropdown-item" href="{{ url('/research') }}">Research Overview</a></li>
            <li><a class="dropdown-item" href="{{ url('/research-centers-labs') }}">Centers & Laboratories</a></li>
            <li><a class="dropdown-item" href="{{ url('/research-projects-grants') }}">Projects & Grants</a></li>
            <li><a class="dropdown-item" href="{{ url('/publications-conferences') }}">Publications & Conferences</a></li>
            <li><a class="dropdown-item" href="{{ url('/innovation-patents-industry') }}">Innovation & Patents</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-apply" href="#" data-bs-toggle="modal" data-bs-target="#admissionModal">Apply Now</a></li>
      </ul>
    </div>
  </div>
</nav>

@yield('content')

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <!-- About -->
            <div class="col-lg-4 col-md-6 footer-widget">
                <div class="mb-4">
                    <img src="{{ asset('assets/image/logo.png') }}" alt="Meridian Global University" height="90" class="bg-white rounded p-1">
                </div>
                <p class="text-white-50">
                    Meridian Global University is a premier institution dedicated to academic excellence, 
                    innovative research, and holistic student development. We are shaping 
                    the leaders of tomorrow.
                </p>
                <div class="mt-4">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-linkedin-in fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 footer-widget">
                <h4>Quick Links</h4>
                <ul class="footer-links p-0">
                    <li><a href="{{ url('/') }}"><i class="fas fa-chevron-right me-2 text-warning"></i>Home</a></li>
                    <li><a href="{{ url('/departments') }}"><i class="fas fa-chevron-right me-2 text-warning"></i>Academics</a></li>
                    <li><a href="{{ url('/faculty') }}"><i class="fas fa-chevron-right me-2 text-warning"></i>Faculty</a></li>
                    <li><a href="{{ url('/labs') }}"><i class="fas fa-chevron-right me-2 text-warning"></i>Research</a></li>
                    <li><a href="{{ url('/contact') }}"><i class="fas fa-chevron-right me-2 text-warning"></i>Contact</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-3 col-md-6 footer-widget">
                <h4>Contact Us</h4>
                <ul class="list-unstyled text-white-50">
                    <li class="mb-3"><i class="fas fa-map-marker-alt me-2 text-warning"></i> 123 University Ave, Education City, ED 54321</li>
                    <li class="mb-3"><i class="fas fa-phone me-2 text-warning"></i> +1 (555) 123-4567</li>
                    <li class="mb-3"><i class="fas fa-envelope me-2 text-warning"></i> info@abc.edu</li>
                    <li><i class="fas fa-clock me-2 text-warning"></i> Mon - Fri: 8:00 AM - 5:00 PM</li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-3 col-md-6 footer-widget">
                <h4>Newsletter</h4>
                <p class="text-white-50 mb-3">Subscribe to get the latest university news and updates.</p>
                <form action="#" class="mt-3">
                    <div class="input-group">
                        <input type="email" class="form-control border-0" placeholder="Your Email">
                        <button class="btn btn-warning text-dark fw-bold"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; {{ date('Y') }} Meridian Global University. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-white-50 small me-3">Privacy Policy</a>
                    <a href="#" class="text-white-50 small">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Admission Modal -->
@include('inc.admission_modal')

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="{{ asset('assets/js/main.js') }}"></script>
@yield('scripts')
</body>
</html>
