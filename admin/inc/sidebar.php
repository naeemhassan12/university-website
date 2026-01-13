<div class="sidebar" id="sidebar">
    <div class="d-flex flex-column h-100">
        <a href="<?php echo $basePath; ?>/index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none px-4">
            <span class="fs-4">Uni Admin</span>
        </a>
        <hr class="text-white">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="<?php echo $basePath; ?>/index.php" class="nav-link active" aria-current="page">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="<?php echo $basePath; ?>/pages/users.php" class="nav-link text-white">
                    <i class="fas fa-users"></i>
                    Users
                </a>
            </li>
            <li>
                <a href="<?php echo $basePath; ?>/pages/departments.php" class="nav-link text-white">
                    <i class="fas fa-building"></i>
                    Departments
                </a>
            </li>
            <li>
                <a href="<?php echo $basePath; ?>/pages/faculty.php" class="nav-link text-white">
                    <i class="fas fa-chalkboard-teacher"></i>
                    Faculty
                </a>
            </li>
            <li>
                <a href="<?php echo $basePath; ?>/pages/payments.php" class="nav-link text-white">
                    <i class="fas fa-credit-card"></i>
                    Payments
                </a>
            </li>
            <li>
                <a href="<?php echo $basePath; ?>/pages/applications.php" class="nav-link text-white">
                    <i class="fas fa-file-alt"></i>
                    Applications
                </a>
            </li>
        </ul>
        <hr class="text-white">
        <div class="px-4 pb-3">
            <a href="<?php echo $basePath; ?>/../index.php" class="text-white text-decoration-none small">
                <i class="fas fa-external-link-alt me-2"></i> View Website
            </a>
        </div>
    </div>
</div>
