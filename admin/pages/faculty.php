<?php 
$basePath = '..'; 
include '../inc/header.php'; 
include '../inc/sidebar.php'; 
include '../inc/db.php';

// Handle Add Faculty
$msg = "";
$msgClass = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_faculty'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $dept_id = (int)$_POST['dept_id'];
    $deg = $conn->real_escape_string($_POST['designation']);
    $bio = $conn->real_escape_string($_POST['bio']);
    
    // Check if email exists
    $check = $conn->query("SELECT id FROM faculty WHERE email = '$email'");
    if ($check->num_rows > 0) {
        $msg = "Error: Email already exists!";
        $msgClass = "alert-danger";
    } else {
        $sql = "INSERT INTO faculty (full_name, email, department_id, designation, bio, image_url) 
                VALUES ('$name', '$email', $dept_id, '$deg', '$bio', 'https://ui-avatars.com/api/?name=$name&background=random')";
        
        if ($conn->query($sql) === TRUE) {
            $msg = "Faculty member added successfully!";
            $msgClass = "alert-success";
        } else {
            $msg = "Error: " . $conn->error;
            $msgClass = "alert-danger";
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM faculty WHERE id=$id");
    header("Location: faculty.php?msg=deleted");
    exit();
}

if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
    $msg = "Faculty member deleted successfully!";
    $msgClass = "alert-success";
}

// Prepare Filter/Sort Query
$whereClause = "1=1";
$search = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $whereClause .= " AND (faculty.full_name LIKE '%$search%' OR faculty.email LIKE '%$search%')";
}

$deptFilter = "";
if (isset($_GET['dept']) && !empty($_GET['dept']) && $_GET['dept'] != 'all') {
    // Note: Filter is by dept ID on backend usually, but our frontend form passes ID now
    $deptFilter = (int)$_GET['dept'];
    if($deptFilter > 0) {
       $whereClause .= " AND faculty.department_id = $deptFilter"; 
    }
}

$orderBy = "faculty.full_name ASC";
if (isset($_GET['sort'])) {
    if($_GET['sort'] == 'name') $orderBy = "faculty.full_name ASC";
    if($_GET['sort'] == 'dept') $orderBy = "departments.name ASC";
    if($_GET['sort'] == 'designation') $orderBy = "faculty.designation ASC";
}

// Fetch Faculty with Dept Name
$sql = "SELECT faculty.*, departments.name as dept_name 
        FROM faculty 
        LEFT JOIN departments ON faculty.department_id = departments.id 
        WHERE $whereClause 
        ORDER BY $orderBy";
$result = $conn->query($sql);

// Fetch Departments for Dropdown
$departments = $conn->query("SELECT * FROM departments ORDER BY name ASC");
?>

<main class="main-content">
    
    <?php if($msg): ?>
    <div class="alert <?php echo $msgClass; ?> alert-dismissible fade show" role="alert">
        <?php echo $msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Faculty Management</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFacultyModal">
                <i class="fas fa-plus me-1"></i> Add Faculty
            </button>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Search & Filter Form -->
            <form method="GET" class="row mb-3 g-2">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" name="search" placeholder="Search faculty..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="dept">
                        <option value="all">All Departments</option>
                         <?php 
                         $departments->data_seek(0); // Reset pointer
                         while($d = $departments->fetch_assoc()): ?>
                            <option value="<?php echo $d['id']; ?>" <?php echo (isset($_GET['dept']) && $_GET['dept'] == $d['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($d['name']); ?>
                            </option>
                         <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="sort">
                        <option value="name" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'name') ? 'selected' : ''; ?>>Sort by Name</option>
                        <option value="dept" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'dept') ? 'selected' : ''; ?>>Sort by Department</option>
                        <option value="designation" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'designation') ? 'selected' : ''; ?>>Sort by Designation</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-secondary w-100">Apply</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead>
                        <tr>
                            <th>Faculty Member</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($faculty = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo $faculty['image_url']; ?>" class="rounded-circle me-3" alt="Avatar" width="40" height="40">
                                        <div>
                                            <div class="fw-bold"><?php echo htmlspecialchars($faculty['full_name']); ?></div>
                                            <div class="text-muted small"><?php echo htmlspecialchars($faculty['email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($faculty['dept_name'] ?? 'Unassigned'); ?></td>
                                <td><?php echo htmlspecialchars($faculty['designation']); ?></td>
                                <td>
                                    <?php 
                                        $badgeClass = 'bg-secondary';
                                        if($faculty['status'] == 'On Duty') $badgeClass = 'bg-success';
                                        if($faculty['status'] == 'On Leave') $badgeClass = 'bg-warning text-dark';
                                        if($faculty['status'] == 'Sabbatical') $badgeClass = 'bg-info text-dark';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $faculty['status']; ?></span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-light text-primary"><i class="fas fa-edit"></i></button>
                                    <a href="?delete=<?php echo $faculty['id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Are you sure you want to delete this faculty member?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-search mb-2 fs-2"></i><br>
                                        No faculty members found.
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Add Faculty Modal -->
<div class="modal fade" id="addFacultyModal" tabindex="-1" aria-labelledby="addFacultyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addFacultyModalLabel">Add New Faculty Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="add_faculty" value="1">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="facultyName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" id="facultyName" required>
                        </div>
                        <div class="col-md-6">
                            <label for="facultyEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="facultyEmail" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="facultyDept" class="form-label">Department</label>
                            <select class="form-select" name="dept_id" id="facultyDept" required>
                                <option selected disabled value="">Choose...</option>
                                <?php 
                                $departments->data_seek(0);
                                while($d = $departments->fetch_assoc()): ?>
                                    <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="facultyDesignation" class="form-label">Designation</label>
                            <input type="text" class="form-control" name="designation" id="facultyDesignation" placeholder="e.g. Professor" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="facultyBio" class="form-label">Short Bio</label>
                        <textarea class="form-control" name="bio" id="facultyBio" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Faculty</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../inc/footer.php'; ?>
