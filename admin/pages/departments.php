<?php 
$basePath = '..'; 
include '../inc/header.php'; 
include '../inc/sidebar.php'; 
include '../inc/db.php';

// Handle Add Department
$msg = "";
$msgClass = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_dept'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $head = $conn->real_escape_string($_POST['head']);
    $desc = $conn->real_escape_string($_POST['description']);
    
    $sql = "INSERT INTO departments (name, head_of_dept, description) VALUES ('$name', '$head', '$desc')";
    if ($conn->query($sql) === TRUE) {
        $msg = "Department created successfully!";
        $msgClass = "alert-success";
    } else {
        $msg = "Error: " . $conn->error;
        $msgClass = "alert-danger";
    }
}

// Pagination Logic
$itemsPerPage = 6;
$totalItems = $conn->query("SELECT COUNT(*) FROM departments")->fetch_row()[0];
$totalPages = ceil($totalItems / $itemsPerPage);
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;
if ($currentPage > $totalPages && $totalPages > 0) $currentPage = $totalPages;
if ($totalPages == 0) $totalPages = 1;

$offset = ($currentPage - 1) * $itemsPerPage;
$offset = ($offset < 0) ? 0 : $offset;

// Fetch Departments
$result = $conn->query("SELECT * FROM departments LIMIT $offset, $itemsPerPage");
?>

<main class="main-content">
    
    <?php if($msg): ?>
    <div class="alert <?php echo $msgClass; ?> alert-dismissible fade show" role="alert">
        <?php echo $msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Departments</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addDeptModal">
                <i class="fas fa-plus me-1"></i> Add Department
            </button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <?php if ($result->num_rows > 0): ?>
            <?php while($dept = $result->fetch_assoc()): ?>
            <?php 
                // Random icon and color for visual appeal since we don't store them in DB yet
                $icons = ['laptop-code', 'atom', 'flask', 'book-open', 'users'];
                $colors = ['primary', 'success', 'warning', 'info', 'danger'];
                $randIndex = rand(0, 4);
                $dept['icon'] = $icons[$randIndex];
                $dept['color'] = $colors[$randIndex];
                
                // Get Faculty Count for this dept
                $deptId = $dept['id'];
                $facultyCount = $conn->query("SELECT COUNT(*) FROM faculty WHERE department_id = $deptId")->fetch_row()[0];
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="fs-2 text-<?php echo $dept['color']; ?>">
                                <i class="fas fa-<?php echo $dept['icon']; ?>"></i>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-link text-muted p-0" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item text-danger" href="#">Delete</a></li>
                                </ul>
                            </div>
                        </div>
                        <h5 class="card-title"><?php echo htmlspecialchars($dept['name']); ?></h5>
                        <p class="card-text text-muted small"><?php echo substr(htmlspecialchars($dept['description']), 0, 80) . '...'; ?></p>
                        <div class="mt-3">
                            <small class="text-muted"><i class="fas fa-user-tie me-1"></i> Head: <?php echo htmlspecialchars($dept['head_of_dept']); ?></small><br>
                            <small class="text-muted"><i class="fas fa-users me-1"></i> Faculty: <?php echo $facultyCount; ?></small>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <button class="btn btn-sm btn-outline-primary w-100" 
                                onclick="viewDetails('<?php echo htmlspecialchars(addslashes($dept['name'])); ?>', '<?php echo htmlspecialchars(addslashes($dept['head_of_dept'])); ?>', '<?php echo $facultyCount; ?>', '<?php echo htmlspecialchars(addslashes($dept['description'])); ?>')">
                            View Details
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No departments found. Add one to get started!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <nav aria-label="Department pagination">
        <ul class="pagination justify-content-center">
            <li class="page-item <?php echo ($currentPage <= 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $currentPage - 1; ?>">Previous</a>
            </li>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?php echo ($currentPage == $i) ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
            <?php endfor; ?>
            <li class="page-item <?php echo ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $currentPage + 1; ?>">Next</a>
            </li>
        </ul>
    </nav>
</main>

<!-- Add Department Modal -->
<div class="modal fade" id="addDeptModal" tabindex="-1" aria-labelledby="addDeptModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDeptModalLabel">Add New Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="add_dept" value="1">
                    <div class="mb-3">
                        <label for="deptName" class="form-label">Department Name</label>
                        <input type="text" class="form-control" name="name" id="deptName" required>
                    </div>
                    <div class="mb-3">
                        <label for="deptHead" class="form-label">Head of Department</label>
                        <input type="text" class="form-control" name="head" id="deptHead" placeholder="Search faculty...">
                    </div>
                    <div class="mb-3">
                        <label for="deptDescription" class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="deptDescription" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Department</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="viewDeptModal" tabindex="-1" aria-labelledby="viewDeptModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewDeptModalLabel">Department Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 id="viewDeptName" class="mb-3"></h4>
                <div class="mb-2">
                    <strong>Head of Department:</strong> <span id="viewDeptHead"></span>
                </div>
                <div class="mb-2">
                    <strong>Faculty Members:</strong> <span id="viewDeptFaculty"></span>
                </div>
                <div class="mb-3">
                    <strong>Description:</strong>
                    <p id="viewDeptDesc" class="text-muted"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewDetails(name, head, faculty, desc) {
    document.getElementById('viewDeptName').innerText = name;
    document.getElementById('viewDeptHead').innerText = head;
    document.getElementById('viewDeptFaculty').innerText = faculty;
    document.getElementById('viewDeptDesc').innerText = desc;
    
    var myModal = new bootstrap.Modal(document.getElementById('viewDeptModal'));
    myModal.show();
}
</script>

<?php include '../inc/footer.php'; ?>
