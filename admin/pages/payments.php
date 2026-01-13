<?php 
$basePath = '..'; 
include '../inc/header.php'; 
include '../inc/sidebar.php'; 
include '../inc/db.php';

// Handle Actions (Approve/Reject)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = ($_GET['action'] == 'approve') ? 'approved' : 'rejected';
    $conn->query("UPDATE payments SET status='$status' WHERE id=$id");
    echo "<script>window.location.href='payments.php';</script>";
}

// Fetch Payments
$result = $conn->query("SELECT * FROM payments ORDER BY submitted_at DESC");
?>

<main class="main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Payment Review</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Roll No</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Proof</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['roll_no']); ?></td>
                                <td class="fw-bold">$<?php echo number_format($row['amount']); ?></td>
                                <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                                <td>
                                    <?php if($row['proof_image']): ?>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewProof('<?php echo $row['proof_image']; ?>')">
                                            <i class="fas fa-image"></i> View
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted">No Proof</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                        $badge = 'bg-warning text-dark';
                                        if($row['status'] == 'approved') $badge = 'bg-success';
                                        if($row['status'] == 'rejected') $badge = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badge; ?>"><?php echo ucfirst($row['status']); ?></span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($row['submitted_at'])); ?></td>
                                <td>
                                    <?php if($row['status'] == 'pending'): ?>
                                    <a href="?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success" title="Approve"><i class="fas fa-check"></i></a>
                                    <a href="?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" title="Reject"><i class="fas fa-times"></i></a>
                                    <?php else: ?>
                                    <span class="text-muted small">Completed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">No payment records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Proof Modal -->
<div class="modal fade" id="proofModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Payment Proof</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="proofImg" src="" class="img-fluid rounded border" alt="Proof">
            </div>
        </div>
    </div>
</div>

<script>
function viewProof(src) {
    document.getElementById('proofImg').src = '../../uploads/' + src;
    new bootstrap.Modal(document.getElementById('proofModal')).show();
}
</script>

<?php include '../inc/footer.php'; ?>
