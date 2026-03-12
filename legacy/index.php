<?php
include "admin/inc/db.php";

$appMsg = "";
$appMsgClass = "";

// Handle Admission Application
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_application'])) {
    $name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $program = $conn->real_escape_string($_POST['selected_program']);
    
    $sql = "INSERT INTO applications (full_name, email, phone, program, status) 
            VALUES ('$name', '$email', '$phone', '$program', 'pending')";
    
    if ($conn->query($sql) === TRUE) {
        $appMsg = "Success! Your application ID is APP-" . date('Y') . "-" . $conn->insert_id;
        $appMsgClass = "success";
    } else {
        $appMsg = "Error: " . $conn->error;
        $appMsgClass = "danger";
    }
}
?>
<?php

$page = $_GET['page'] ?? 'home';

include "user/inc/header.php";
include "user/inc/navbar.php";

switch($page){

    case 'departments':
        include "user/pages/departments.php";
        break;

    case 'academics':
        include "user/pages/academics.php";
        break;

    case 'career-alumni':
        include "user/pages/career_alumni.php";
        break;

    case 'faculty':
        include "user/pages/faculty.php";
        break;

    case 'faculty-directory':
        include "user/pages/faculty_directory.php";
        break;

    case 'faculty-profiles':
        include "user/pages/faculty_profiles.php";
        break;

    case 'research-publications':
        include "user/pages/research_publications.php";
        break;

    case 'visiting-adjunct-faculty':
        include "user/pages/visiting_adjunct_faculty.php";
        break;

    case 'students':
        include "user/pages/students.php";
        break;

    case 'campus-life':
        include "user/pages/campus_life.php";
        break;

    case 'societies-clubs':
        include "user/pages/societies_clubs.php";
        break;

    case 'sports-recreation':
        include "user/pages/sports_recreation.php";
        break;

    case 'hostel-accommodation':
        include "user/pages/hostel_accommodation.php";
        break;

    case 'staff':
        include "user/pages/staff.php";
        break;

    case 'research':
        include "user/pages/research.php";
        break;

    case 'research-centers-labs':
        include "user/pages/research_centers_labs.php";
        break;

    case 'research-projects-grants':
        include "user/pages/research_projects_grants.php";
        break;

    case 'publications-conferences':
        include "user/pages/publications_conferences.php";
        break;

    case 'innovation-patents-industry':
        include "user/pages/innovation_patents_industry.php";
        break;

    case 'labs':
        include "user/pages/labs.php";
        break;

    case 'finance':
        include "user/pages/finance.php";
        break;

    case 'fee-structure':
        include "user/pages/fee_structure.php";
        break;

    case 'scholarships-aid':
        include "user/pages/scholarships_aid.php";
        break;

    case 'payment-methods':
        include "user/pages/payment_methods.php";
        break;

    case 'contact':
        include "user/pages/contact.php";
        break;

    case 'examinations':
        include "user/pages/examinations.php";
        break;

    case 'admission-criteria':
        include "user/pages/admission_criteria.php";
        break;

    case 'about':
        include "user/pages/about.php";
        break;

    default:
        include "user/inc/section.php";
        break;
}


include "user/inc/admission_modal.php";
include "user/inc/footer.php";
?>
