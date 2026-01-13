<?php 
$basePath = '.'; 
include 'inc/db.php';

// Handle Announcement Post
$msg = "";
$msgClass = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_announcement'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $target = $conn->real_escape_string($_POST['target']);
    
    $sql = "INSERT INTO announcements (title, content, target_audience) VALUES ('$title', '$content', '$target')";
    if ($conn->query($sql) === TRUE) {
        $msg = "Announcement posted successfully!";
        $msgClass = "alert-success";
    } else {
        $msg = "Error: " . $conn->error;
        $msgClass = "alert-danger";
    }
}

// Fetch Stats
$stats = [];
$stats['users'] = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$stats['departments'] = $conn->query("SELECT COUNT(*) FROM departments")->fetch_row()[0];
$stats['faculty'] = $conn->query("SELECT COUNT(*) FROM faculty")->fetch_row()[0];
$stats['applications'] = $conn->query("SELECT COUNT(*) FROM applications WHERE status='pending'")->fetch_row()[0]; 

// Fetch Recent Activity (Announcements)
$recentAnnouncements = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 2");

// Fetch Recent Users
$recentUsers = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 2");

// Fetch Recent Applications
$recentApps = $conn->query("SELECT * FROM applications ORDER BY applied_at DESC LIMIT 2");

// Fetch Recent Payments
$recentPayments = $conn->query("SELECT * FROM payments ORDER BY submitted_at DESC LIMIT 2");

?>
<?php include 'inc/header.php'; ?>
<?php include 'inc/sidebar.php'; ?>

<main class="main-content">
    
    <?php if($msg): ?>
    <div class="alert <?php echo $msgClass; ?> alert-dismissible fade show" role="alert">
        <?php echo $msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#shareModal">Share</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#exportModal">Export</button>
            </div>
            <div class="dropdown">
                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" id="dropdownCalendar" data-bs-toggle="dropdown" aria-expanded="false">
                    <span data-feather="calendar"></span>
                    This week
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownCalendar">
                    <li><a class="dropdown-item" href="#">Today</a></li>
                    <li><a class="dropdown-item" href="#">This Week</a></li>
                    <li><a class="dropdown-item" href="#">This Month</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#">Custom Range</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 border-start border-4 border-primary h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Users</p>
                            <h4 class="mb-0"><?php echo number_format($stats['users']); ?></h4>
                        </div>
                        <div class="text-primary fs-1">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 border-start border-4 border-success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Departments</p>
                            <h4 class="mb-0"><?php echo number_format($stats['departments']); ?></h4>
                        </div>
                        <div class="text-success fs-1">
                            <i class="fas fa-building"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 border-start border-4 border-warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Faculty</p>
                            <h4 class="mb-0"><?php echo number_format($stats['faculty']); ?></h4>
                        </div>
                        <div class="text-warning fs-1">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 border-start border-4 border-info h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">New Applications</p>
                            <h4 class="mb-0"><?php echo number_format($stats['applications']); ?></h4>
                        </div>
                        <div class="text-info fs-1">
                            <i class="fas fa-file-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Recent Activity</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if ($recentApps->num_rows > 0): ?>
                            <?php while($row = $recentApps->fetch_assoc()): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0 text-info">New Admission Application</h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['full_name']); ?> applied for <?php echo $row['program']; ?></small>
                                </div>
                                <span class="text-muted small"><?php echo date('M d, H:i', strtotime($row['applied_at'])); ?></span>
                            </div>
                            <?php endwhile; ?>
                        <?php endif; ?>

                        <?php if ($recentPayments->num_rows > 0): ?>
                            <?php while($row = $recentPayments->fetch_assoc()): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0 text-success">New Payment Proof Received</h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['student_name']); ?> ($<?php echo number_format($row['amount']); ?>)</small>
                                </div>
                                <span class="text-muted small"><?php echo date('M d, H:i', strtotime($row['submitted_at'])); ?></span>
                            </div>
                            <?php endwhile; ?>
                        <?php endif; ?>

                        <?php if ($recentUsers->num_rows > 0): ?>
                            <?php while($row = $recentUsers->fetch_assoc()): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">New User Registration</h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['full_name']); ?> as <?php echo ucfirst($row['role']); ?></small>
                                </div>
                                <span class="text-muted small"><?php echo date('M d, H:i', strtotime($row['created_at'])); ?></span>
                            </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                        
                        <?php if ($recentAnnouncements->num_rows > 0): ?>
                            <?php while($row = $recentAnnouncements->fetch_assoc()): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">Announcement: <?php echo htmlspecialchars($row['title']); ?></h6>
                                    <small class="text-muted">Target: <?php echo ucfirst($row['target_audience']); ?></small>
                                </div>
                                <span class="text-muted small"><?php echo date('M d, H:i', strtotime($row['created_at'])); ?></span>
                            </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                        
                        <?php if ($recentUsers->num_rows == 0 && $recentAnnouncements->num_rows == 0 && $recentApps->num_rows == 0 && $recentPayments->num_rows == 0): ?>
                            <div class="list-group-item text-center text-muted">No recent activity</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="fas fa-plus me-2"></i>Add New User</button>
                        <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#postAnnouncementModal"><i class="fas fa-bullhorn me-2"></i>Post Announcement</button>
                        <button class="btn btn-outline-secondary" type="button"><i class="fas fa-cog me-2"></i>Settings</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Add User Modal (Reused) -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
             <!-- Note: This form should submit to users.php or handle via AJAX. For now pointing to users.php -->
            <form action="pages/users.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="add_user" value="1">
                    <div class="mb-3">
                        <label for="userName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="full_name" id="userName" required>
                    </div>
                    <div class="mb-3">
                        <label for="userEmail" class="form-label">Email address</label>
                        <input type="email" class="form-control" name="email" id="userEmail" required>
                    </div>
                    <div class="mb-3">
                        <label for="userRole" class="form-label">Role</label>
                        <select class="form-select" name="role" id="userRole">
                            <option value="student">Student</option>
                            <option value="faculty">Faculty</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="userPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" id="userPassword" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Post Announcement Modal -->
<div class="modal fade" id="postAnnouncementModal" tabindex="-1" aria-labelledby="postAnnouncementModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="postAnnouncementModalLabel">Post Announcement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="post_announcement" value="1">
                    <div class="mb-3">
                        <label for="announcementTitle" class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" id="announcementTitle" placeholder="Announcement Title" required>
                    </div>
                    <div class="mb-3">
                        <label for="announcementContent" class="form-label">Content</label>
                        <textarea class="form-control" name="content" id="announcementContent" rows="4" placeholder="Write your announcement here..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="announcementTarget" class="form-label">Target Audience</label>
                        <select class="form-select" name="target" id="announcementTarget">
                            <option value="all">All Users</option>
                            <option value="students">Students Only</option>
                            <option value="faculty">Faculty Only</option>
                        </select>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="sendEmail">
                        <label class="form-check-label" for="sendEmail">
                            Send copy via Email
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Post Announcement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Share Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="shareModalLabel">Share Dashboard Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Share the current dashboard status with other administrators.</p>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" value="https://uni.edu/admin/report/<?php echo date('Y-m-d'); ?>" readonly>
                    <button class="btn btn-outline-secondary" type="button" id="button-addon2">Copy</button>
                </div>
                <div class="d-flex justify-content-center gap-3 fs-3">
                    <a href="#" class="text-primary"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-info"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-primary"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-success"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportModalLabel">Export Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Select the format to export the dashboard data.</p>
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1"><i class="fas fa-file-pdf text-danger me-2"></i>PDF Document</h5>
                            <small>Best for printing</small>
                        </div>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1"><i class="fas fa-file-excel text-success me-2"></i>Excel Spreadsheet</h5>
                            <small>Best for analysis</small>
                        </div>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1"><i class="fas fa-file-csv text-primary me-2"></i>CSV File</h5>
                            <small>Raw data</small>
                        </div>
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
