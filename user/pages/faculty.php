<?php
// Include data
if(file_exists('user/data/faculty_list.php')){
    include 'user/data/faculty_list.php';
} else {
    $faculty_list = []; // Fallback
}

// Pagination Logic
$items_per_page = 12;
$total_items = count($faculty_list);
$total_pages = ceil($total_items / $items_per_page);
$current_page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
if ($current_page < 1) $current_page = 1;
if ($current_page > $total_pages) $current_page = $total_pages;

$offset = ($current_page - 1) * $items_per_page;
$current_items = array_slice($faculty_list, $offset, $items_per_page);

// Department filter (optional simple implementation or placeholder)
// For now, we are displaying all, simple pagination
?>

<!-- Faculty Header -->
<header class="section-padding bg-primary-custom text-white text-center">
    <div class="container text-white">
        <h1 class="display-4 fw-bold text-white">Our Faculty</h1>
        <p class="lead text-white">Meet the dedicated researchers and educators shaping tomorrow's leaders.</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Faculty</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Faculty Grid -->
<section class="section-padding">
    <div class="container">
        
        <!-- Filters (Visual only for now, as requested main feature is pagination + load) -->
        <div class="card p-4 mb-5 shadow-sm border-0">
            <div class="row g-3">
                <div class="col-md-4">
                    <select class="form-select" id="departmentFilter" disabled>
                        <option value="">All Departments</option>
                        <option value="cs">Computer Science</option>
                        <option value="se">Software Engineering</option>
                        <option value="bba">Business Admin</option>
                        <option value="med">Medical</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="designationFilter" disabled>
                        <option value="">All Designations</option>
                        <option value="professor">Professor</option>
                        <option value="associate">Associate Professor</option>
                        <option value="assistant">Assistant Professor</option>
                        <option value="lecturer">Lecturer</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Search Faculty Name (Coming Soon)" disabled>
                </div>
            </div>
        </div>

        <!-- Faculty Grid -->
        <div class="row g-4 reveal">
            <?php foreach($current_items as $faculty): ?>
            <div class="col-lg-4 col-md-6">
                <!-- Data attributes for JS Modal -->
                <div class="card h-100 border-0 shadow-sm text-center">
                    <img src="<?php echo $faculty['image']; ?>" class="card-img-top" alt="<?php echo $faculty['name']; ?>" style="height: 300px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold faculty-name"><?php echo $faculty['name']; ?></h5>
                        <p class="text-muted small mb-1"><?php echo $faculty['designation']; ?></p>
                        <span class="badge bg-primary-custom mb-3"><?php echo $faculty['department']; ?></span>
                        <br>
                        <button class="btn btn-outline-primary btn-sm rounded-pill view-profile-btn" 
                            data-bs-toggle="modal" 
                            data-bs-target="#facultyModal"
                            data-id="<?php echo $faculty['id']; ?>"
                            data-name="<?php echo htmlspecialchars($faculty['name']); ?>"
                            data-image="<?php echo $faculty['image']; ?>"
                            data-dept="<?php echo htmlspecialchars($faculty['department']); ?>"
                            data-desig="<?php echo htmlspecialchars($faculty['designation']); ?>"
                            data-bio="<?php echo htmlspecialchars($faculty['biography']); ?>"
                            data-email="<?php echo htmlspecialchars($faculty['email']); ?>"
                            data-research="<?php echo htmlspecialchars($faculty['research_interests']); ?>"
                        >View Profile</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div class="row mt-5">
            <div class="col-12">
                <nav aria-label="Faculty navigation">
                    <ul class="pagination justify-content-center">
                        <!-- Prev -->
                        <li class="page-item <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=faculty&p=<?php echo $current_page - 1; ?>">Previous</a>
                        </li>
                        
                        <!-- Page Numbers -->
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=faculty&p=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <!-- Next -->
                        <li class="page-item <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=faculty&p=<?php echo $current_page + 1; ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

    </div>
</section>

<!-- Dynamic Single Modal -->
<div class="modal fade" id="facultyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="modalFacultyName">Faculty Profile</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-4 text-center">
                         <img src="" id="modalFacultyImage" class="img-fluid rounded mb-3" alt="Faculty Image">
                         <h5 class="fw-bold" id="modalFacultyNameDisplay">Dr. Name</h5>
                         <p class="text-muted"><span id="modalFacultyDesig">Professor</span>, <span id="modalFacultyDept">CS</span></p>
                    </div>
                    <div class="col-md-8">
                        <h6 class="text-primary-custom fw-bold border-bottom pb-2">Biography</h6>
                        <p id="modalFacultyBio">Biography text goes here.</p>
                        
                        <h6 class="text-primary-custom fw-bold border-bottom pb-2 mt-4">Research Interests</h6>
                        <ul>
                            <li id="modalFacultyResearch">Interest 1</li>
                        </ul>

                        <h6 class="text-primary-custom fw-bold border-bottom pb-2 mt-4">Contact</h6>
                        <p><i class="fas fa-envelope me-2"></i> <span id="modalFacultyEmail">email@abc.edu</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var facultyModal = document.getElementById('facultyModal');
    facultyModal.addEventListener('show.bs.modal', function (event) {
        // Button that triggered the modal
        var button = event.relatedTarget;
        
        // Extract info from data-* attributes
        var name = button.getAttribute('data-name');
        var image = button.getAttribute('data-image');
        var dept = button.getAttribute('data-dept');
        var desig = button.getAttribute('data-desig');
        var bio = button.getAttribute('data-bio');
        var email = button.getAttribute('data-email');
        var research = button.getAttribute('data-research');

        // Update the modal's content.
        document.getElementById('modalFacultyName').textContent = name;
        document.getElementById('modalFacultyNameDisplay').textContent = name;
        document.getElementById('modalFacultyImage').src = image;
        document.getElementById('modalFacultyDept').textContent = dept;
        document.getElementById('modalFacultyDesig').textContent = desig;
        document.getElementById('modalFacultyBio').textContent = bio;
        document.getElementById('modalFacultyEmail').textContent = email;
        document.getElementById('modalFacultyResearch').textContent = research;
    });
});
</script>