<?php
/**
 * Professional Faculty Page
 * Purpose: Showcase faculty members with international academic standards and functional pagination/filtering.
 */

// Include data
if(file_exists('user/data/faculty_list.php')){
    include 'user/data/faculty_list.php';
} else {
    $faculty_list = [];
}

// Get filter parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$dept_filter = isset($_GET['dept']) ? $_GET['dept'] : '';
$role_filter = isset($_GET['role']) ? $_GET['role'] : '';

// Filter the main faculty list (Permanent)
$filtered_faculty = array_filter($faculty_list, function($f) use ($search, $dept_filter, $role_filter) {
    if ($f['type'] !== 'Permanent') return false;
    
    $matches_search = empty($search) || 
                      stripos($f['name'], $search) !== false || 
                      stripos($f['qualification'], $search) !== false ||
                      stripos($f['research_interests'], $search) !== false;
    
    $matches_dept = empty($dept_filter) || $f['department_code'] === $dept_filter;
    $matches_role = empty($role_filter) || stripos($f['designation'], $role_filter) !== false;
    
    return $matches_search && $matches_dept && $matches_role;
});

// Pagination Logic
$items_per_page = 12;
$total_items = count($filtered_faculty);
$total_pages = ceil($total_items / $items_per_page);
$current_page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
if ($current_page < 1) $current_page = 1;
if ($current_page > $total_pages && $total_pages > 0) $current_page = $total_pages;

$offset = ($current_page - 1) * $items_per_page;
$paginated_faculty = array_slice($filtered_faculty, $offset, $items_per_page);

// Separate Visiting Faculty (not paginated for now, or could be)
$visiting_faculty = array_filter($faculty_list, function($f) { return $f['type'] === 'Visiting'; });

// Departments for filter
$dept_list = array_unique(array_column($faculty_list, 'department', 'department_code'));
?>

<!-- Faculty Header -->
<header class="section-padding bg-primary-custom text-white text-center position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1920&auto=format&fit=crop') center/cover;"></div>
    <div class="container position-relative z-1 text-white">
        <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInDown text-white">Our Faculty</h1>
        <p class="lead mb-0 animate__animated animate__fadeInUp text-white">World-class educators and researchers dedicated to academic excellence and global impact.</p>
    </div>
</header>

<!-- Faculty at a Glance (Stats) -->
<section class="py-5 bg-white shadow-sm position-relative" style="margin-top: -50px; z-index: 10;">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-3">
                    <h3 class="fw-bold text-primary-custom mb-1">150+</h3>
                    <p class="small text-muted mb-0 uppercase ls-1">PhD Scholars</p>
                </div>
            </div>
            <div class="col-md-3 border-start">
                <div class="p-3">
                    <h3 class="fw-bold text-primary-custom mb-1">500+</h3>
                    <p class="small text-muted mb-0 uppercase ls-1">Annual Publications</p>
                </div>
            </div>
            <div class="col-md-3 border-start">
                <div class="p-3">
                    <h3 class="fw-bold text-primary-custom mb-1">20+</h3>
                    <p class="small text-muted mb-0 uppercase ls-1">Patent Filings</p>
                </div>
            </div>
            <div class="col-md-3 border-start">
                <div class="p-3">
                    <h3 class="fw-bold text-primary-custom mb-1">$5M+</h3>
                    <p class="small text-muted mb-0 uppercase ls-1">Research Funding</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search & Filters -->
<section class="section-padding pb-0">
    <div class="container">
        <div class="card p-4 border-0 shadow-sm rounded-4">
            <form action="index.php" method="GET" class="row g-3">
                <input type="hidden" name="page" value="faculty">
                <div class="col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, research..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-lg-3">
                    <select class="form-select" name="dept">
                        <option value="">All Departments</option>
                        <?php foreach($dept_list as $code => $name): ?>
                            <option value="<?php echo $code; ?>" <?php echo $dept_filter === $code ? 'selected' : ''; ?>><?php echo $name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-3">
                    <select class="form-select" name="role">
                        <option value="">All Designations</option>
                        <option value="Professor" <?php echo $role_filter === 'Professor' ? 'selected' : ''; ?>>Professor</option>
                        <option value="Associate Professor" <?php echo $role_filter === 'Associate Professor' ? 'selected' : ''; ?>>Associate Professor</option>
                        <option value="Assistant Professor" <?php echo $role_filter === 'Assistant Professor' ? 'selected' : ''; ?>>Assistant Professor</option>
                        <option value="Lecturer" <?php echo $role_filter === 'Lecturer' ? 'selected' : ''; ?>>Lecturer</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom w-100 rounded-pill">Filter</button>
                        <a href="index.php?page=faculty" class="btn btn-outline-secondary rounded-pill"><i class="fas fa-undo"></i></a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Faculty Section -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h6 class="text-secondary-custom text-uppercase fw-bold ls-2">Academic Leadership</h6>
            <h2 class="display-6 fw-bold">Governing Faculty</h2>
        </div>
        
        <div class="row g-4 reveal">
            <?php if (empty($paginated_faculty)): ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-user-slash display-4 text-muted mb-3"></i>
                    <h4>No faculty found matching your criteria.</h4>
                    <p class="text-muted">Try adjusting your filters or search terms.</p>
                </div>
            <?php else: ?>
                <?php foreach($paginated_faculty as $faculty): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="faculty-card card h-100 border-0 shadow-sm overflow-hidden rounded-4">
                        <div class="position-relative overflow-hidden">
                            <img src="<?php echo $faculty['image']; ?>" class="card-img-top transition-scale" alt="<?php echo $faculty['name']; ?>" style="height: 320px; object-fit: cover;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($faculty['name']); ?>&background=002147&color=fff&size=512';">
                            <div class="faculty-overlay d-flex align-items-center justify-content-center">
                                <div class="text-center">
                                    <a href="<?php echo $faculty['scholar_link']; ?>" target="_blank" class="btn btn-light btn-sm rounded-circle mx-1"><i class="fas fa-graduation-cap"></i></a>
                                    <a href="mailto:<?php echo $faculty['email']; ?>" class="btn btn-light btn-sm rounded-circle mx-1"><i class="fas fa-envelope"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4 text-center">
                            <h5 class="fw-bold mb-1"><?php echo $faculty['name']; ?></h5>
                            <p class="text-muted small mb-2"><?php echo $faculty['designation']; ?></p>
                            <p class="small text-primary-custom fw-semibold mb-3"><?php echo $faculty['department']; ?></p>
                            <button class="btn btn-outline-primary btn-sm rounded-pill w-100 view-profile-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#facultyModal"
                                    data-faculty='<?php echo json_encode($faculty); ?>'>View Profile</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Pagination Links -->
        <?php if ($total_pages > 1): ?>
        <div class="row mt-5">
            <div class="col-12">
                <nav aria-label="Faculty navigation">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link rounded-circle mx-1" href="index.php?page=faculty&p=<?php echo $current_page - 1; ?><?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?><?php echo !empty($dept_filter) ? '&dept='.$dept_filter : ''; ?><?php echo !empty($role_filter) ? '&role='.$role_filter : ''; ?>"><i class="fas fa-chevron-left"></i></a>
                        </li>
                        
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                <a class="page-link rounded-circle mx-1" href="index.php?page=faculty&p=<?php echo $i; ?><?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?><?php echo !empty($dept_filter) ? '&dept='.$dept_filter : ''; ?><?php echo !empty($role_filter) ? '&role='.$role_filter : ''; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>">
                            <a class="page-link rounded-circle mx-1" href="index.php?page=faculty&p=<?php echo $current_page + 1; ?><?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?><?php echo !empty($dept_filter) ? '&dept='.$dept_filter : ''; ?><?php echo !empty($role_filter) ? '&role='.$role_filter : ''; ?>"><i class="fas fa-chevron-right"></i></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <?php endif; ?>

        <!-- Visiting Faculty (Optional - could keep separate or integrate) -->
        <?php if (!empty($visiting_faculty) && empty($search) && empty($dept_filter) && empty($role_filter)): ?>
        <div class="text-center mt-5 mb-5 reveal">
            <h6 class="text-secondary-custom text-uppercase fw-bold ls-2">Global contributing</h6>
            <h2 class="display-6 fw-bold">Visiting & Adjunct</h2>
        </div>

        <div class="row g-4 reveal">
            <?php foreach(array_slice($visiting_faculty, 0, 4) as $faculty): ?>
            <div class="col-lg-3 col-md-6">
                <div class="faculty-card card h-100 border-0 shadow-sm overflow-hidden rounded-4 bg-light border-start border-4 border-primary">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?php echo $faculty['image']; ?>" class="rounded-circle me-3" width="60" height="60" style="object-fit: cover;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($faculty['name']); ?>&background=002147&color=fff';">
                            <div>
                                <h6 class="fw-bold mb-0"><?php echo $faculty['name']; ?></h6>
                                <p class="small text-muted mb-0"><?php echo $faculty['designation']; ?></p>
                            </div>
                        </div>
                        <p class="small text-primary-custom mb-3"><?php echo $faculty['department']; ?></p>
                        <button class="btn btn-link p-0 text-decoration-none small fw-bold view-profile-btn" 
                                data-bs-toggle="modal" 
                                data-bs-target="#facultyModal"
                                data-faculty='<?php echo json_encode($faculty); ?>'>Quick Profile <i class="fas fa-chevron-right ms-1"></i></button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Profile Modal -->
<div class="modal fade" id="facultyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-lg-4 bg-primary-custom text-white p-5 d-flex flex-column align-items-center text-center">
                        <img src="" id="modFacultyImg" class="rounded-circle border border-5 border-white border-opacity-25 mb-4 shadow-lg" width="200" height="200" style="object-fit: cover;" onerror="this.src='https://ui-avatars.com/api/?name=Faculty&background=ffffff&color=002147&size=512';">
                        <h3 class="fw-bold mb-1 text-white" id="modFacultyName">Dr. Name</h3>
                        <p class="mb-4 opacity-75" id="modFacultyDesig">Designation</p>
                        <div class="d-flex gap-3 mb-5">
                            <a href="#" id="modScholarLink" target="_blank" class="btn btn-outline-light btn-sm rounded-circle"><i class="fas fa-graduation-cap"></i></a>
                            <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="fab fa-researchgate"></i></a>
                            <a href="#" id="modEmailLink" class="btn btn-outline-light btn-sm rounded-circle"><i class="fas fa-envelope"></i></a>
                        </div>
                        <a href="#" id="modCvLink" class="btn btn-secondary-custom rounded-pill px-4 py-2 w-100"><i class="fas fa-file-download me-2"></i> Download CV</a>
                    </div>
                    <div class="col-lg-8 p-5">
                        <button type="button" class="btn-close position-absolute top-0 end-0 m-4" data-bs-dismiss="modal" aria-label="Close"></button>
                        
                        <div class="mb-5">
                            <h5 class="fw-bold text-primary-custom border-bottom pb-2 mb-3">Academic Biography</h5>
                            <p class="text-muted" id="modFacultyBio">Biography text...</p>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary-custom mb-3"><i class="fas fa-book-reader me-2"></i> Qualification</h6>
                                <p class="small text-muted mb-0" id="modFacultyQual">PhD in CS</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary-custom mb-3"><i class="fas fa-briefcase me-2"></i> Experience</h6>
                                <p class="small text-muted mb-0" id="modFacultyExp">15 Years</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary-custom mb-3"><i class="fas fa-chalkboard-teacher me-2"></i> Courses Taught</h6>
                                <p class="small text-muted mb-0" id="modFacultyCourses">Algorithms, AI</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary-custom mb-3"><i class="fas fa-microscope me-2"></i> Research Interests</h6>
                                <p class="small text-muted mb-0" id="modFacultyResearch">NLP, Robotics</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <h5 class="fw-bold text-primary-custom border-bottom pb-2 mb-3">Publications & Achievements</h5>
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-light p-2 rounded me-3 text-primary-custom"><i class="fas fa-file-alt"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">Recent Publications</h6>
                                    <p class="small text-muted mb-0" id="modFacultyPubs">30+ International Papers</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <div class="bg-light p-2 rounded me-3 text-primary-custom"><i class="fas fa-award"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">Awards & Recognition</h6>
                                    <p class="small text-muted mb-0" id="modFacultyAwards">Best Researcher 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.faculty-card { transition: all 0.3s ease; }
.faculty-card:hover { transform: translateY(-10px); }
.transition-scale { transition: transform 0.5s ease; }
.faculty-card:hover .transition-scale { transform: scale(1.1); }
.faculty-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 33, 71, 0.7);
    opacity: 0;
    transition: opacity 0.3s ease;
}
.faculty-card:hover .faculty-overlay { opacity: 1; }
.uppercase { text-transform: uppercase; }
.ls-1 { letter-spacing: 1px; }
.btn-primary-custom { background: var(--primary-color); color: white; }
.btn-primary-custom:hover { background: var(--accent-color); color: white; }
.pagination .page-link {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    border: 1px solid #dee2e6;
}
.pagination .active .page-link {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal Logic
    const facultyModal = document.getElementById('facultyModal');
    facultyModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const faculty = JSON.parse(button.getAttribute('data-faculty'));

        document.getElementById('modFacultyImg').src = faculty.image;
        document.getElementById('modFacultyName').textContent = faculty.name;
        document.getElementById('modFacultyDesig').textContent = faculty.designation + ' | ' + faculty.department;
        document.getElementById('modFacultyBio').textContent = faculty.biography;
        document.getElementById('modFacultyQual').textContent = faculty.qualification;
        document.getElementById('modFacultyExp').textContent = faculty.experience;
        document.getElementById('modFacultyCourses').textContent = faculty.courses;
        document.getElementById('modFacultyResearch').textContent = faculty.research_interests;
        document.getElementById('modFacultyPubs').textContent = faculty.publications;
        document.getElementById('modFacultyAwards').textContent = faculty.awards;
        document.getElementById('modScholarLink').href = faculty.scholar_link;
        document.getElementById('modEmailLink').href = 'mailto:' + faculty.email;
        document.getElementById('modCvLink').href = faculty.cv_link;
    });
});
</script>
