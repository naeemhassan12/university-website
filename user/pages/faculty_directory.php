<?php
// DB is already included in root index.php
// Include faculty list data
if(file_exists('user/data/faculty_list.php')){
    include 'user/data/faculty_list.php';
} else {
    $faculty_list = [];
}

// Get filter parameters for search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$dept_filter = isset($_GET['dept']) ? $_GET['dept'] : '';

// Filter logic
$filtered_directory = array_filter($faculty_list, function($f) use ($search, $dept_filter) {
    $matches_search = empty($search) || 
                      stripos($f['name'], $search) !== false || 
                      stripos($f['research_interests'], $search) !== false ||
                      stripos($f['qualification'], $search) !== false;
    
    $matches_dept = empty($dept_filter) || $f['department_code'] === $dept_filter;
    
    return $matches_search && $matches_dept;
});

// Departments for filter
$dept_list = array_unique(array_column($faculty_list, 'department', 'department_code'));
?>

<!-- Header Section -->
<header class="section-padding bg-primary-custom text-white text-center position-relative">
    <div class="container position-relative z-1 text-white">
        <h1 class="display-4 fw-bold mb-3 text-white">Faculty Directory</h1>
        <p class="lead text-white opacity-75">A comprehensive and organized listing of all academic staff members across Meridian Global University.</p>
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-white opacity-75">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php?page=faculty" class="text-white opacity-75">Faculty</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Directory</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Overview Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="pe-lg-4">
                    <h2 class="display-6 fw-bold text-primary-custom mb-4">Overview</h2>
                    <p class="lead text-muted">The Faculty Directory provides a comprehensive and organized listing of all academic staff members across the university. It enables students, researchers, and visitors to easily identify faculty members by department, designation, and area of expertise.</p>
                    
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary-custom text-white rounded-circle p-2 me-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h6 class="fw-bold mb-0">Easy Access</h6>
                            </div>
                            <p class="small text-muted mb-0">Facilitate quick identifying of academic staff across all departments.</p>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary-custom text-white rounded-circle p-2 me-3">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <h6 class="fw-bold mb-0">Transparency</h6>
                            </div>
                            <p class="small text-muted mb-0">Maintain global institutional credibility and professional transparency.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg p-4 bg-primary-custom text-white rounded-4">
                    <h4 class="fw-bold mb-4">Key Information</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-baseline">
                            <i class="fas fa-check-circle text-secondary-custom me-2"></i>
                            <span>Professional photograph and full name</span>
                        </li>
                        <li class="mb-3 d-flex align-items-baseline">
                            <i class="fas fa-check-circle text-secondary-custom me-2"></i>
                            <span>Department and faculty affiliation</span>
                        </li>
                        <li class="mb-3 d-flex align-items-baseline">
                            <i class="fas fa-check-circle text-secondary-custom me-2"></i>
                            <span>Academic designation and qualifications</span>
                        </li>
                        <li class="mb-3 d-flex align-items-baseline">
                            <i class="fas fa-check-circle text-secondary-custom me-2"></i>
                            <span>Specializations and research interests</span>
                        </li>
                        <li class="d-flex align-items-baseline">
                            <i class="fas fa-check-circle text-secondary-custom me-2"></i>
                            <span>Official university contact details</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search & Table Section -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-primary-custom">Academic Staff Directory</h2>
            <p class="text-muted">Use the search and filter options to find faculty members</p>
        </div>

        <!-- Filter Bar -->
        <div class="card border-0 shadow-sm p-4 mb-5 rounded-4 bg-white">
            <form action="index.php" method="GET" class="row g-3 align-items-center">
                <input type="hidden" name="page" value="faculty-directory">
                <div class="col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 py-2" placeholder="Search by name, specialization, or qualification..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>
                <div class="col-lg-4">
                    <select class="form-select py-2" name="dept">
                        <option value="">All Departments</option>
                        <?php foreach($dept_list as $code => $name): ?>
                            <option value="<?= $code ?>" <?= $dept_filter === $code ? 'selected' : '' ?>><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom flex-grow-1 rounded-pill py-2 fw-bold">Apply Filters</button>
                        <a href="index.php?page=faculty-directory" class="btn btn-outline-secondary rounded-pill py-2"><i class="fas fa-sync-alt"></i></a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Directory Table -->
        <div class="card border-0 shadow-lg overflow-hidden rounded-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-primary-custom text-white">
                        <tr>
                            <th class="p-4 border-0">Faculty Profile</th>
                            <th class="p-4 border-0">Position & Dept</th>
                            <th class="p-4 border-0">Qualifications</th>
                            <th class="p-4 border-0">Specialization</th>
                            <th class="p-4 border-0 text-center">Contact</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($filtered_directory)): ?>
                            <tr>
                                <td colspan="5" class="py-5 text-center">
                                    <i class="fas fa-folder-open display-4 text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">No faculty members found matching your search.</h5>
                                    <p class="text-muted small">Try different keywords or clear the filters.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($filtered_directory as $faculty): ?>
                            <tr>
                                <td class="p-4">
                                    <div class="d-flex align-items-center">
                                        <div class="position-relative">
                                            <img src="<?= $faculty['image'] ?>" alt="<?= $faculty['name'] ?>" class="rounded-circle border border-2 border-white shadow-sm" style="width: 60px; height: 60px; object-fit: cover;" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($faculty['name']) ?>&background=002147&color=fff'">
                                            <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle" style="width: 12px; height: 12px; padding: 0;" title="Active Faculty"></span>
                                        </div>
                                        <div class="ms-3">
                                            <h6 class="fw-bold mb-0 text-primary-custom"><?= $faculty['name'] ?></h6>
                                            <p class="small text-muted mb-0"><?= $faculty['type'] ?> Staff</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <p class="mb-1 fw-bold"><?= $faculty['designation'] ?></p>
                                    <span class="badge bg-light text-primary-custom border border-primary-subtle fw-normal py-1 px-3 rounded-pill"><?= $faculty['department'] ?></span>
                                </td>
                                <td class="p-4">
                                    <p class="small mb-0 text-muted"><i class="fas fa-graduation-cap text-primary-custom me-2"></i><?= $faculty['qualification'] ?></p>
                                </td>
                                <td class="p-4">
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="small bg-secondary-custom text-primary-custom px-2 py-1 rounded"><?= $faculty['research_interests'] ?></span>
                                    </div>
                                </td>
                                <td class="p-4 text-center">
                                    <a href="mailto:<?= $faculty['email'] ?>" class="btn btn-outline-primary btn-sm rounded-circle p-2 d-inline-flex align-items-center justify-content-center" title="<?= $faculty['email'] ?>" style="width: 35px; height: 35px;">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                    <button class="btn btn-primary-custom btn-sm rounded-pill px-3 ms-2" onclick="window.location.href='index.php?page=faculty&search=<?= urlencode($faculty['name']) ?>'">Profile</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Results Summary -->
        <div class="mt-4 text-center">
            <p class="text-muted small">Showing <?= count($filtered_directory) ?> academic staff members in the directory.</p>
        </div>
    </div>
</section>

<!-- Purpose CTA -->
<section class="section-padding bg-primary-custom text-white">
    <div class="container text-center">
        <h2 class="display-6 fw-bold mb-4 text-white">Institutional Communication</h2>
        <p class="lead mb-5 opacity-75 mx-auto" style="max-width: 700px;">The directory exists to facilitate easy access to academic staff and support academic communication and collaboration worldwide.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="index.php?page=contact" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary-custom">Office of Registrar</a>
            <a href="index.php?page=research" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold">Research Portal</a>
        </div>
    </div>
</section>

<style>
.bg-secondary-custom { background-color: #fdc800; }
.text-primary-custom { color: #002147 !important; }
.btn-primary-custom { background-color: #002147; border-color: #002147; color: white; transition: all 0.3s ease; }
.btn-primary-custom:hover { background-color: #003366; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,33,71,0.2); }
.table-hover tbody tr:hover { background-color: rgba(253, 200, 0, 0.03); transition: background-color 0.2s; }
.hover-shadow:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important; }
.rounded-4 { border-radius: 1rem !important; }
.breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.5); }
</style>
