<?php
/**
 * Examination & Results Page
 * Purpose: Provide student support regarding exams, schedules, and results.
 */
?>

<!-- Header -->
<header class="section-padding bg-primary-custom text-white text-center position-relative">
    <div class="container position-relative z-1 text-white">
        <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown text-white">Examination & Results</h1>
        <p class="lead mb-0 animate__animated animate__fadeInUp text-white">Comprehensive Information for Students on Assessments & Academic Performance.</p>
    </div>
</header>

<section class="section-padding pb-0">
    <div class="container">
        <div class="row g-4">
            <!-- Examination Rules -->
            <div class="col-lg-6 reveal">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h4 class="fw-bold text-primary-custom mb-0"><i class="fas fa-gavel me-2"></i> Examination Rules</h4>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-4">Integrity and discipline are the hallmarks of Meridian's assessment process. Please adhere to the following guidelines:</p>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item px-0 border-0"><i class="fas fa-check text-success me-2"></i> Students must carry their University ID Cards at all times.</li>
                            <li class="list-group-item px-0 border-0"><i class="fas fa-check text-success me-2"></i> Entry is prohibited 15 minutes after the exam starts.</li>
                            <li class="list-group-item px-0 border-0"><i class="fas fa-check text-success me-2"></i> Mobile phones and smart devices are strictly prohibited.</li>
                            <li class="list-group-item px-0 border-0"><i class="fas fa-check text-success me-2"></i> Any form of plagiarism or cheating will result in immediate disqualification.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Grading System -->
            <div class="col-lg-6 reveal">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h4 class="fw-bold text-primary-custom mb-0"><i class="fas fa-chart-line me-2"></i> Grading System</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless align-middle small mb-0">
                                <thead class="text-muted border-bottom">
                                    <tr>
                                        <th>Grade</th>
                                        <th>Percentage</th>
                                        <th>GPA</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold">A+</td>
                                        <td>90-100</td>
                                        <td>4.00</td>
                                        <td>Outstanding</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">A</td>
                                        <td>80-89</td>
                                        <td>3.70 - 4.00</td>
                                        <td>Excellent</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">B</td>
                                        <td>70-79</td>
                                        <td>3.00 - 3.40</td>
                                        <td>Good</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">C</td>
                                        <td>60-69</td>
                                        <td>2.00 - 2.50</td>
                                        <td>Satisfactory</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-danger">F</td>
                                        <td>Below 50</td>
                                        <td>0.00</td>
                                        <td class="text-danger">Fail</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Date Sheets & Results (Action Center) -->
<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <!-- Date Sheets -->
            <div class="col-md-6 reveal">
                <div class="bg-primary-custom p-5 rounded-4 text-white h-100">
                    <h3 class="fw-bold mb-3">Examination Schedules</h3>
                    <p class="opacity-75 mb-4">Stay updated with the latest date sheets for Mid-terms and Finals. Download your respective schedule below.</p>
                    <div class="d-grid gap-2">
                        <a href="#" class="btn btn-white-custom rounded-pill text-start p-3"><i class="fas fa-file-pdf me-2"></i> Fall 2026 Mid-Term Date Sheet</a>
                        <a href="#" class="btn btn-white-custom rounded-pill text-start p-3"><i class="fas fa-file-pdf me-2"></i> Annual Lab Exam Schedule</a>
                    </div>
                </div>
            </div>

            <!-- Online Results -->
            <div class="col-md-6 reveal">
                <div class="bg-light p-5 rounded-4 h-100 border border-2 border-primary-custom border-opacity-10">
                    <h3 class="fw-bold text-primary-custom mb-3">Online Results Portal</h3>
                    <p class="text-muted mb-4">Enter your credentials to access your academic transcripts and semester results instantly.</p>
                    <form onsubmit="return false;">
                        <div class="input-group mb-3 shadow-sm rounded-pill overflow-hidden">
                            <span class="input-group-text bg-white border-0 ps-4"><i class="fas fa-user-graduate text-muted"></i></span>
                            <input type="text" class="form-control border-0 py-3" placeholder="Enter Registration No.">
                            <button class="btn btn-primary-custom px-4" type="button">Check Result</button>
                        </div>
                        <p class="small text-muted mb-0"><i class="fas fa-info-circle me-1"></i> For results prior to 2024, please visit the Controller Office.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Academic Policies & Verification Info -->
<section class="section-padding pt-0">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7 reveal">
                <h2 class="fw-bold mb-4">Academic Policies</h2>
                <div class="accordion accordion-flush" id="policyAccordion">
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                Re-checking & Re-valuation Policy
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#policyAccordion">
                            <div class="accordion-body text-muted small">
                                Students can apply for re-checking within 10 days of the result announcement. The process involves verifying totals and ensuring no questions were left unmarked. A formal application must be submitted to the Controller of Examinations.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                Attendance & Eligibility
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#policyAccordion">
                            <div class="accordion-body text-muted small">
                                A minimum of 75% attendance is mandatory to appear in final examinations. Shortage of attendance will lead to the student being barred from the examination hall.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                Transcript Issuance
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#policyAccordion">
                            <div class="accordion-body text-muted small">
                                Official transcripts are issued upon request following clearance from all departments. Standard processing time is 7-10 working days.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 reveal">
                <div class="card border-0 shadow-lg bg-primary-custom text-white rounded-4 p-5">
                    <h4 class="fw-bold mb-3">Degree Verification</h4>
                    <p class="small opacity-75 mb-4">We provide safe and instant online verification for employers and international institutions.</p>
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-circle bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Scan QR Code</h6>
                            <p class="small mb-0 opacity-75">Printed on every transcript.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Web Verification</h6>
                            <p class="small mb-0 opacity-75">verify.meridian.edu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footnote -->
<section class="py-5 bg-light border-top">
    <div class="container text-center">
        <p class="text-muted small mb-0">For any further queries, please reach out to the <strong>Office of the Controller of Examinations</strong> at <a href="mailto:exams@meridian.edu" class="text-primary-custom">exams@meridian.edu</a></p>
    </div>
</section>

<style>
.bg-primary-custom { background: #1f3e66 !important; }
.text-primary-custom { color: #1f3e66 !important; }
.btn-white-custom { 
    color: #fff; 
    border: 1px solid rgba(255,255,255,0.3); 
    background: rgba(255,255,255,0.05); 
    transition: all 0.3s ease; 
}
.btn-white-custom:hover { 
    background: #fff; 
    color: #1f3e66; 
}
.accordion-button:not(.collapsed) {
    color: #1f3e66;
    background-color: transparent;
    box-shadow: none;
}
.ls-2 { letter-spacing: 2px; }
</style>
