<?php
// DB is already included in root index.php
?>

<!-- Header Section -->
<header class="section-padding bg-primary-custom text-white text-center position-relative">
    <div class="container position-relative z-1 text-white">
        <h1 class="display-4 fw-bold mb-3 text-white">Research Centers & Laboratories</h1>
        <p class="lead text-white opacity-75">Advanced infrastructure supporting interdisciplinary innovation and discovery.</p>
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-white opacity-75">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php?page=research" class="text-white opacity-75">Research</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Centers & Labs</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Overview Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80" alt="Advanced Laboratory" class="img-fluid rounded-4 shadow-lg">
                    <div class="position-absolute top-0 start-0 bg-secondary-custom text-primary-custom p-3 rounded-4 m-4 fw-bold shadow-sm d-none d-md-block">
                        Innovation Hub
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ps-lg-4">
                    <h6 class="text-secondary-custom text-uppercase fw-bold ls-2 mb-3">Infrastructure for Discovery</h6>
                    <h2 class="display-6 fw-bold text-primary-custom mb-4">Overview</h2>
                    <p class="lead text-muted">This page presents the university’s dedicated research centers and laboratories established to support advanced research and innovation across multiple disciplines.</p>
                    <p class="text-muted">Our facilities are equipped with state-of-the-art technology, providing a conducive environment for both faculty and students to push the boundaries of knowledge and address complex global challenges.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Focus Areas & Objectives -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-primary-custom">Focus Areas & Objectives</h2>
            <p class="text-muted">Strategically aligned research initiatives for maximum impact</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow transition-all bg-white rounded-4 border-top border-4 border-primary">
                    <div class="bg-light text-primary-custom rounded-pill p-3 d-inline-block mb-3">
                        <i class="fas fa-microchip fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Interdisciplinary Research</h5>
                    <p class="small text-muted mb-0">Promoting collaboration across different academic departments to tackle multifaceted problems from various perspectives.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow transition-all bg-white rounded-4 border-top border-4 border-primary">
                    <div class="bg-light text-primary-custom rounded-pill p-3 d-inline-block mb-3">
                        <i class="fas fa-flask fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Innovation Infrastructure</h5>
                    <p class="small text-muted mb-0">Providing the necessary tools, equipment, and space for researchers to transform ideas into tangible innovations.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 hover-shadow transition-all bg-white rounded-4 border-top border-4 border-primary">
                    <div class="bg-light text-primary-custom rounded-pill p-3 d-inline-block mb-3">
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Postgraduate Support</h5>
                    <p class="small text-muted mb-0">Dedicated resources and mentorship for MS and PhD students to conduct high-quality doctoral research.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content Details Section -->
<section class="section-padding bg-dark text-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h2 class="display-6 fw-bold mb-4 text-white">Key Features</h2>
                <div class="accordion accordion-flush custom-accordion" id="researchAccordion">
                    <div class="accordion-item bg-transparent text-white border-bottom border-secondary border-opacity-25">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent text-white shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                <i class="fas fa-list-ul me-3 text-secondary-custom"></i> List of Centers & Labs
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#researchAccordion">
                            <div class="accordion-body opacity-75 small">
                                Comprehensive directory of all active research units, specialized laboratories, and innovation centers operating within the university.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent text-white border-bottom border-secondary border-opacity-25">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent text-white shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                <i class="fas fa-tools me-3 text-secondary-custom"></i> Facilities & Equipment
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#researchAccordion">
                            <div class="accordion-body opacity-75 small">
                                Access to high-end analytical instruments, computing clusters, and specialized experimental setups available for internal and external researchers.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent text-white border-bottom border-secondary border-opacity-25">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent text-white shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                <i class="fas fa-users me-3 text-secondary-custom"></i> Associated Researchers
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#researchAccordion">
                            <div class="accordion-body opacity-75 small">
                                Profiles of principal investigators, research fellows, and lab managers who lead the scientific inquiries within each center.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent text-white border-bottom border-secondary border-opacity-25">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent text-white shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                <i class="fas fa-handshake me-3 text-secondary-custom"></i> National & International Collaborations
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#researchAccordion">
                            <div class="accordion-body opacity-75 small">
                                Joint ventures and MoUs with global research institutes and industrial partners to foster knowledge exchange and large-scale projects.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ps-lg-5">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="p-4 rounded-4 bg-primary-custom border border-secondary border-opacity-25">
                                <h4 class="fw-bold mb-3 text-secondary-custom">Our Vision</h4>
                                <p class="mb-0 opacity-75">To be a globally recognized center of excellence in research and innovation, contributing to the socio-economic development of the nation.</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <img src="https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=600&q=80" class="img-fluid rounded-4 shadow-sm" alt="Researcher at Work">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding text-center">
    <div class="container">
        <h2 class="display-6 fw-bold text-primary-custom mb-4">Interested in Research Collaboration?</h2>
        <p class="lead text-muted mb-5 mx-auto" style="max-width: 700px;">We welcome partnerships with industry and academia to drive innovation. Explore our facilities or get in touch with our research team.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="index.php?page=research" class="btn btn-primary-custom btn-lg rounded-pill px-5 fw-bold">Research Overview</a>
            <a href="index.php?page=contact" class="btn btn-secondary-custom btn-lg rounded-pill px-5 fw-bold">Contact Us</a>
        </div>
    </div>
</section>

<style>
.bg-primary-custom { background-color: #002147; }
.text-primary-custom { color: #002147 !important; }
.text-secondary-custom { color: #fdc800 !important; }
.btn-primary-custom { background-color: #002147; border-color: #002147; color: #fff; }
.btn-primary-custom:hover { background-color: #003366; color: #fff; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
.btn-secondary-custom { background-color: #fdc800; border-color: #fdc800; color: #002147; }
.btn-secondary-custom:hover { background-color: #e6b800; color: #002147; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
.ls-2 { letter-spacing: 2px; }
.hover-shadow:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important; }
.transition-all { transition: all 0.3s ease; }
.rounded-4 { border-radius: 1rem !important; }

.custom-accordion .accordion-button:not(.collapsed) {
    background-color: transparent !important;
    color: #fdc800 !important;
}
.custom-accordion .accordion-button::after {
    filter: invert(1);
}
</style>
