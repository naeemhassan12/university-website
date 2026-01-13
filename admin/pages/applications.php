<?php 
$basePath = '..'; 
include '../inc/header.php'; 
include '../inc/sidebar.php'; 
include '../inc/db.php';

// Handle Actions (Accept/Reject)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = ($_GET['action'] == 'accept') ? 'accepted' : 'rejected';
    $conn->query("UPDATE applications SET status='$status' WHERE id=$id");
    header("Location: applications.php");
    exit();
}

// Fetch Applications
$result = $conn->query("SELECT * FROM applications ORDER BY applied_at DESC");
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Admissions Applications</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Program</th>
                            <th>Status</th>
                            <th>Applied At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['program']); ?></td>
                                <td>
                                    <?php 
                                        $badge = 'bg-warning text-dark';
                                        if($row['status'] == 'accepted') $badge = 'bg-success';
                                        if($row['status'] == 'rejected') $badge = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badge; ?>"><?php echo ucfirst($row['status']); ?></span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($row['applied_at'])); ?></td>
                                <td>
                                    <?php if($row['status'] == 'pending'): ?>
                                    <a href="?action=accept&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success" title="Accept"><i class="fas fa-check"></i> Accept</a>
                                    <a href="?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" title="Reject"><i class="fas fa-times"></i> Reject</a>
                                    <?php else: ?>
                                    <span class="text-muted small">Processed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">No applications found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include '../inc/footer.php'; ?>
