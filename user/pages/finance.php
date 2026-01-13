<?php
// DB is already included in root index.php

$msg = "";
$msgClass = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_payment'])) {
    $student_name = $conn->real_escape_string($_POST['student_name']);
    $roll_no = $conn->real_escape_string($_POST['roll_no']);
    $amount = (float)$_POST['amount'];
    $method = $conn->real_escape_string($_POST['method']);
    
    // File Upload - Path relative to root index.php
    $target_dir = "uploads/";
    $file_name = time() . "_" . basename($_FILES["proof_image"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["proof_image"]["tmp_name"]);
    if($check !== false) {
        if (move_uploaded_file($_FILES["proof_image"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO payments (student_name, roll_no, amount, payment_method, proof_image, status) 
                    VALUES ('$student_name', '$roll_no', $amount, '$method', '$file_name', 'pending')";
            
            if ($conn->query($sql) === TRUE) {
                $msg = "Payment submitted successfully! Admin will verify your proof shortly.";
                $msgClass = "alert-success";
            } else {
                $msg = "Database error: " . $conn->error;
                $msgClass = "alert-danger";
            }
        } else {
            $msg = "Sorry, there was an error uploading your file.";
            $msgClass = "alert-danger";
        }
    } else {
        $msg = "File is not an image.";
        $msgClass = "alert-danger";
    }
}
?>

<!-- Finance Header -->
<header class="section-padding bg-primary-custom text-white text-center">
    <div class="container text-white">
        <h1 class="display-4 fw-bold text-white">Student Finance</h1>
        <p class="lead text-white">Transparent tuition fees and financial aid opportunities associated with Meridian Global University.</p>
        
        <?php if($msg): ?>
        <div class="alert <?php echo $msgClass; ?> alert-dismissible fade show mt-3 mx-auto" style="max-width: 600px;" role="alert">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Finance</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Tuition Fees -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold text-primary-custom">Tuition & Fees Structure</h2>
            <p class="text-muted">Academic Year 2026-2027</p>
        </div>

        <div class="card border-0 shadow-lg overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-primary-custom text-white">
                        <tr>
                            <th class="p-3">Program</th>
                            <th class="p-3">Tuition per Semester</th>
                            <th class="p-3">Lab Charges</th>
                            <th class="p-3">Total per Semester</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="p-3 fw-bold">Computer Science</td>
                            <td class="p-3">$1,200</td>
                            <td class="p-3">$150</td>
                            <td class="p-3 fw-bold text-primary-custom">$1,350</td>
                        </tr>
                        <tr>
                            <td class="p-3 fw-bold">Business Administration (BBA)</td>
                            <td class="p-3">$1,100</td>
                            <td class="p-3">$50</td>
                            <td class="p-3 fw-bold text-primary-custom">$1,150</td>
                        </tr>
                        <tr>
                            <td class="p-3 fw-bold">Software Engineering</td>
                            <td class="p-3">$1,250</td>
                            <td class="p-3">$150</td>
                            <td class="p-3 fw-bold text-primary-custom">$1,400</td>
                        </tr>
                        <tr>
                            <td class="p-3 fw-bold">Medical Sciences</td>
                            <td class="p-3">$1,500</td>
                            <td class="p-3">$300</td>
                            <td class="p-3 fw-bold text-primary-custom">$1,800</td>
                        </tr>
                        <tr>
                            <td class="p-3 fw-bold">Electrical Engineering</td>
                            <td class="p-3">$1,250</td>
                            <td class="p-3">$200</td>
                            <td class="p-3 fw-bold text-primary-custom">$1,450</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="bg-light p-3 text-end">
                <small class="text-muted">* One-time admission fee of $500 applies to all new students.</small>
            </div>
        </div>
    </div>
</section>

<!-- Financial Aid -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80" alt="Financial Aid" class="img-fluid rounded shadow-lg">
            </div>
            <div class="col-lg-7 ps-lg-5">
                <h2 class="display-6 fw-bold text-primary-custom mb-4">Scholarships & Financial Aid</h2>
                <p class="lead mb-4">We believe financial barriers should not prevent talented students from achieving their potential.</p>
                
                <div class="accordion" id="aidAccordion">
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#aid1">
                                Merit-Based Scholarships
                            </button>
                        </h2>
                        <div id="aid1" class="accordion-collapse collapse show" data-bs-parent="#aidAccordion">
                            <div class="accordion-body text-muted">
                                Up to 50% waiver for students with outstanding academic records (GPA 3.8+).
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#aid2">
                                Need-Based Financial Aid
                            </button>
                        </h2>
                        <div id="aid2" class="accordion-collapse collapse" data-bs-parent="#aidAccordion">
                            <div class="accordion-body text-muted">
                                Support for students demonstrating significant financial need. Requires valid proof of income.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#aid3">
                                Sports Scholarships
                            </button>
                        </h2>
                        <div id="aid3" class="accordion-collapse collapse" data-bs-parent="#aidAccordion">
                            <div class="accordion-body text-muted">
                                Full or partial tuition waivers for national-level athletes representing the university.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Secure Payment Gateway -->
<section class="section-padding">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">Fee Payment Methods</h2>
        <div class="row justify-content-center g-4 mb-5 reveal">
             <div class="col-md-3 col-6">
                 <div class="p-4 border rounded h-100 d-flex flex-column align-items-center justify-content-center hover-shadow bg-white">
                     <i class="fas fa-university fa-3x text-primary-custom mb-3"></i>
                     <h6 class="fw-bold">1Link / KuickPay</h6>
                     <p class="text-muted small">Pay via any bank app using 1Bill</p>
                 </div>
             </div>
             <div class="col-md-3 col-6">
                 <div class="p-4 border rounded h-100 d-flex flex-column align-items-center justify-content-center hover-shadow bg-white">
                     <i class="fas fa-credit-card fa-3x text-primary-custom mb-3"></i>
                     <h6 class="fw-bold">Debit/Credit Card</h6>
                     <p class="text-muted small">Visa, Mastercard, UnionPay</p>
                 </div>
             </div>
             <div class="col-md-3 col-6">
                 <div class="p-4 border rounded h-100 d-flex flex-column align-items-center justify-content-center hover-shadow bg-white">
                     <i class="fas fa-mobile-alt fa-3x text-primary-custom mb-3"></i>
                     <h6 class="fw-bold">Mobile Wallets</h6>
                     <p class="text-muted small">EasyPaisa, JazzCash, Nayapay</p>
                 </div>
             </div>
        </div>

        <div class="bg-primary-custom text-white p-5 rounded position-relative overflow-hidden shadow-lg">
             <!-- Abstract Shape -->
             <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background: radial-gradient(circle at top right, #fff 0%, transparent 40%);"></div>
             
             <h3 class="fw-bold mb-3 position-relative" style="z-index: 2;">Pay Your Fees Online</h3>
             <p class="opacity-75 mb-4 max-w-600 mx-auto position-relative" style="z-index: 2;">Fast, secure, and convenient. Use our integrated payment portal to clear your dues instantly using your preferred local payment method.</p>
             <button class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary-custom shadow-sm position-relative" style="z-index: 2;" data-bs-toggle="modal" data-bs-target="#paymentModal">
                 <i class="fas fa-lock me-2"></i> Pay Online Now
             </button>
             <div class="mt-4 small opacity-75 position-relative" style="z-index: 2;">
                 <i class="fas fa-shield-alt me-1"></i> SSL Encrypted & Secured by 1Link
             </div>
        </div>
    </div>
</section>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary-custom text-white border-0">
                <div class="d-flex align-items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/1Link_Logo.svg/1200px-1Link_Logo.svg.png" alt="1Link" height="24" class="bg-white rounded px-1 me-3"> 
                    <h5 class="modal-title fw-bold">Secure Payment Portal</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="submit_payment" value="1">
                    <div class="row g-0">
                        <!-- Sidebar (Student Info) -->
                        <div class="col-md-4 bg-light p-4 border-end">
                            <h6 class="fw-bold text-uppercase text-muted mb-3 small">Student Details</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input type="text" class="form-control form-control-sm" name="student_name" placeholder="Full Name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Registration / Roll No</label>
                                <input type="text" class="form-control form-control-sm" name="roll_no" placeholder="e.g. 2023-CS-101" required>
                            </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Program</label>
                            <select class="form-select form-select-sm" id="programSelect" onchange="updateFees()">
                                <option value="cs" selected>Computer Science</option>
                                <option value="se">Software Engineering</option>
                                <option value="bba">Business Admin (BBA)</option>
                                <option value="med">Medical Sciences</option>
                                <option value="ee">Electrical Engineering</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Semester</label>
                            <select class="form-select form-select-sm">
                                <option>Spring 2026</option>
                                <option>Fall 2025</option>
                            </select>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small">Tuition Fee</span>
                            <span class="small fw-bold" id="displayTuition">$1,200</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small">Lab/Other Charges</span>
                            <span class="small fw-bold" id="displayLab">$150</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small">Exam Fee</span>
                            <span class="small fw-bold">$50</span>
                        </div>
                            <div class="d-flex justify-content-between text-primary-custom fw-bold fs-5 mt-3 pt-3 border-top">
                                <span>Total Payable</span>
                                <span id="displayTotal">$1,400</span>
                                <input type="hidden" name="amount" id="hiddenTotal" value="1400">
                            </div>

                            <div class="mt-4">
                                <label class="form-label small fw-bold text-primary">UPLOAD PROOF IMAGE</label>
                                <input type="file" class="form-control form-control-sm" name="proof_image" accept="image/*" required>
                                <div class="form-text mt-2" style="font-size: 0.7rem;">Upload screenshot of your bank transfer or deposit slip.</div>
                            </div>
                        </div>

                        <!-- Main (Payment Methods) -->
                        <div class="col-md-8 p-4">
                            <h6 class="fw-bold text-uppercase text-muted mb-3 small">Select Payment Method</h6>
                            
                            <input type="hidden" name="method" id="selectedMethod" value="Card">
                            
                            <ul class="nav nav-pills nav-fill mb-4 gap-2" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active border small" id="pills-card-tab" data-bs-toggle="pill" data-bs-target="#pills-card" type="button" role="tab"><i class="fas fa-credit-card me-1"></i> Card</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link border small" id="pills-mobile-tab" data-bs-toggle="pill" data-bs-target="#pills-mobile" type="button" role="tab"><i class="fas fa-mobile-alt me-1"></i> Mobile Wallet</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link border small" id="pills-bank-tab" data-bs-toggle="pill" data-bs-target="#pills-bank" type="button" role="tab"><i class="fas fa-university me-1"></i> 1Bill / Bank</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="pills-tabContent">
                            
                            <!-- Credit Card Tab -->
                            <div class="tab-pane fade show active" id="pills-card" role="tabpanel">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small">Card Number</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-credit-card text-muted"></i></span>
                                            <input type="text" class="form-control border-start-0" placeholder="0000 0000 0000 0000">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small">Expiry Date</label>
                                        <input type="text" class="form-control form-control-sm" placeholder="MM/YY">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small">CVV</label>
                                        <input type="password" class="form-control form-control-sm" placeholder="123">
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-primary-custom w-100 py-2">Confirm & Submit Proof</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile Wallet Tab -->
                            <div class="tab-pane fade" id="pills-mobile" role="tabpanel">
                                <div class="text-center mb-4">
                                    <div class="btn-group w-100" role="group">
                                        <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" checked>
                                        <label class="btn btn-outline-success" for="btnradio1">EasyPaisa</label>

                                        <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                                        <label class="btn btn-outline-danger" for="btnradio2">JazzCash</label>
                                        
                                        <input type="radio" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
                                        <label class="btn btn-outline-warning" for="btnradio3">NayaPay</label>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small">Mobile Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white">+92</span>
                                        <input type="text" class="form-control" placeholder="300 1234567">
                                    </div>
                                    <div class="form-text small">You will receive a prompt on your mobile to authorize the payment.</div>
                                </div>
                                <button type="submit" class="btn btn-primary-custom w-100 py-2">Submit Proof</button>
                            </div>

                            <!-- 1Bill/Bank Tab -->
                            <div class="tab-pane fade" id="pills-bank" role="tabpanel">
                                <div class="text-center p-3 border border-dashed rounded bg-light mb-3">
                                    <p class="mb-1 small text-muted">Your Consumer ID for 1Bill</p>
                                    <h4 class="fw-bold letter-spacing-1 text-dark" id="consumerId">100567-2023-CS</h4>
                                </div>
                                <div class="small text-muted mb-4">
                                    <ol class="ps-3 mb-0">
                                        <li>Login to your Bank App (HBL, UBL, Meezan, etc.)</li>
                                        <li>Select <strong>Bill Payment</strong> > <strong>1Bill / Education</strong>.</li>
                                        <li>Enter the Consumer ID above.</li>
                                        <li>Verify amount <strong class="pay-amount">$1,400</strong> and pay.</li>
                                    </ol>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-outline-dark btn-sm" onclick="copyToClipboard()"><i class="fas fa-copy me-2"></i> Copy Consumer ID</button>
                                    <button type="submit" class="btn btn-primary-custom py-2">I Have Paid - Submit Proof</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
            <!-- Success Overlay (Hidden by default) -->
            <div id="paymentSuccess" class="position-absolute top-0 start-0 w-100 h-100 bg-white d-flex align-items-center justify-content-center flex-column d-none rounded">
                <div class="text-center animate__animated animate__zoomIn">
                    <div class="mb-3 text-success">
                        <i class="fas fa-check-circle fa-5x"></i>
                    </div>
                    <h3 class="fw-bold">Payment Successful!</h3>
                    <p class="text-muted">Transaction ID: <span class="fw-mono">TXN-88293021</span></p>
                    <p class="small text-muted mb-4">A receipt has been sent to your student email.</p>
                    <button class="btn btn-primary-custom rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fee Structure Database
const feeStructure = {
    'cs': { tuition: 1200, lab: 150 },
    'se': { tuition: 1250, lab: 150 },
    'bba': { tuition: 1100, lab: 50 },
    'med': { tuition: 1500, lab: 300 },
    'ee': { tuition: 1250, lab: 200 }
};

const examFee = 50;

function updateFees() {
    const program = document.getElementById('programSelect').value;
    const fees = feeStructure[program];
    
    // Calculate Total
    const total = fees.tuition + fees.lab + examFee;
    
    // Update Sidebar
    document.getElementById('displayTuition').innerText = '$' + fees.tuition.toLocaleString();
    document.getElementById('displayLab').innerText = '$' + fees.lab.toLocaleString();
    document.getElementById('displayTotal').innerText = '$' + total.toLocaleString();
    document.getElementById('hiddenTotal').value = total;
    
    // Update Pay Buttons
    const payAmounts = document.querySelectorAll('.pay-amount');
    payAmounts.forEach(el => el.innerText = '$' + total.toLocaleString());
    
    // Update Consumer ID Mock
    document.getElementById('consumerId').innerText = '100567-2023-' + program.toUpperCase();
}

// Track Selected Method
document.querySelectorAll('.nav-link').forEach(tab => {
    tab.addEventListener('shown.bs.tab', function (event) {
        let method = 'Card';
        if(event.target.id === 'pills-mobile-tab') method = 'Mobile Wallet';
        if(event.target.id === 'pills-bank-tab') method = '1Bill / Bank';
        document.getElementById('selectedMethod').value = method;
    });
});

function simulatePayment(method) {
    // Show simple loading state on button
    const btn = event.target.closest('button'); // Ensure we get the button if icon clicked
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
    
    // Simulate API delay
    setTimeout(() => {
        // Show success overlay
        document.getElementById('paymentSuccess').classList.remove('d-none');
        
        // Reset button (for next time)
        btn.disabled = false;
        btn.innerHTML = originalText;
    }, 2000);
}

function copyToClipboard() {
    const text = document.getElementById('consumerId').innerText;
    navigator.clipboard.writeText(text);
    alert('Consumer ID ' + text + ' copied to clipboard!');
}

// Initialize on load
document.addEventListener('DOMContentLoaded', updateFees);
</script>
