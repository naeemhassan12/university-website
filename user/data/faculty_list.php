<?php
// Mock Data for Faculty (50+ entries)

$faculty_list = [];

$departments = [
    'cs' => 'Computer Science', 
    'se' => 'Software Engineering', 
    'bba' => 'Business Admin', 
    'med' => 'Medical Sciences',
    'ee' => 'Electrical Engineering'
];

$designations = ['Professor', 'Associate Professor', 'Assistant Professor', 'Lecturer'];

$names = [
    'Salman Ahmed', 'Ayesha Khan', 'Kamran Iqbal', 'Emma Watson', 'John Doe', 
    'Fatima Ali', 'Michael Chen', 'Sarah Smith', 'David Johnson', 'Emily Davis',
    'Robert Wilson', 'Linda Martinez', 'William Anderson', 'Elizabeth Thomas', 'Richard Taylor',
    'Barbara Moore', 'Joseph Jackson', 'Susan Martin', 'Thomas Lee', 'Jessica Perez',
    'Charles White', 'Mary Harris', 'Christopher Clark', 'Karen Lewis', 'Daniel Robinson',
    'Nancy Walker', 'Paul Young', 'Lisa Hall', 'Mark Allen', 'Betty King',
    'Donald Wright', 'Margaret Scott', 'George Green', 'Sandra Baker', 'Kenneth Adams',
    'Ashley Nelson', 'Steven Carter', 'Kimberly Mitchell', 'Edward Perez', 'Donna Roberts',
    'Brian Turner', 'Carol Phillips', 'Ronald Campbell', 'Michelle Parker', 'Anthony Evans',
    'Laura Edwards', 'Kevin Collins', 'Jennifer Stewart', 'Jason Sanchez', 'Amy Morris'
];

// Unsplash Image IDs for HD Portraits
$men_images = [
    'photo-1560250097-0b93528c311a', 'photo-1472099645785-5658abf4ff4e', 'photo-1519085360753-af0119f7cbe7',
    'photo-1500648767791-00dcc994a43e', 'photo-1507003211169-0a1dd7228f2d', 'photo-1531427186611-ecfd6d936c79',
    'photo-1506794778202-cad84cf45f1d', 'photo-1519345182560-3f2917c472ef', 'photo-1492562080023-ab3db95bfbce',
    'photo-1539571696357-5a69c17a67c6', 'photo-1542909168-82c3e7fdca5c', 'photo-1566492031773-4f4e44671857',
    'photo-1550525811-e5869dd03032', 'photo-1562788869-4ed32648eb72', 'photo-1506823339395-c93a8d46e3e4'
];

$women_images = [
    'photo-1573496359142-b8d87734a5a2', 'photo-1559839734-2b71ea197ec2', 'photo-1544005313-94ddf0286df2',
    'photo-1598550832205-d41fcd7504df', 'photo-1580489944761-15a19d654956', 'photo-1573497019940-1c28c88b4f3e',
    'photo-1567532939604-b6b5b0db2604', 'photo-1438761681033-6461ffad8d80', 'photo-1551836022-d5d88e9218df',
    'photo-1544717297-fa95b6ee9643', 'photo-1494790108377-be9c29b29330', 'photo-1554151228-14d9def656e4',
    'photo-1487412720507-e7ab37603c6f', 'photo-1508214751196-bcfd4ca60f91', 'photo-1534528741775-53994a69daeb'
];

for ($i = 0; $i < 60; $i++) {
    $dept_key = array_rand($departments);
    $desig = $designations[array_rand($designations)];
    $name = isset($names[$i]) ? $names[$i] : "Faculty Member " . ($i + 1);
    
    // Determine gender for image selection
    $is_woman = in_array(explode(' ', $name)[0], ['Ayesha', 'Emma', 'Fatima', 'Sarah', 'Emily', 'Linda', 'Elizabeth', 'Barbara', 'Susan', 'Jessica', 'Mary', 'Karen', 'Nancy', 'Lisa', 'Betty', 'Margaret', 'Sandra', 'Ashley', 'Kimberly', 'Donna', 'Carol', 'Michelle', 'Laura', 'Jennifer', 'Amy']);
    
    // Select image from respective array (cycling through)
    $img_id = $is_woman ? $women_images[$i % count($women_images)] : $men_images[$i % count($men_images)];
    $image_url = "https://images.unsplash.com/" . $img_id . "?auto=format&fit=crop&w=800&q=80";

    $faculty_type = ($i > 50) ? 'Visiting' : 'Permanent';
    $qualification = ['Ph.D. in Computer Science', 'M.S. in Software Engineering', 'MBA from Harvard', 'Ph.D. in Medical Sciences', 'Ph.D. in AI'][rand(0, 4)];

    $faculty_list[] = [
        'id' => $i + 1,
        'name' => 'Dr. ' . $name,
        'designation' => $desig,
        'department_code' => $dept_key,
        'department' => $departments[$dept_key],
        'image' => $image_url,
        'email' => strtolower(str_replace(' ', '.', $name)) . '@meridian.edu',
        'type' => $faculty_type,
        'qualification' => $qualification,
        'experience' => rand(5, 25) . " years of academic and industrial experience.",
        'courses' => ['Advanced Algorithms', 'Machine Learning', 'Data Structures', 'Strategic Management', 'Anatomy'][rand(0, 4)],
        'biography' => "$name is a dedicated $desig with extensive expertise in " . $departments[$dept_key] . ". They are passionate about mentoring students and conducting high-impact research.",
        'research_interests' => ['Artificial Intelligence', 'Data Science', 'Machine Learning', 'Cloud Computing', 'IoT'][rand(0, 4)],
        'publications' => rand(10, 50) . "+ International Journal Papers",
        'awards' => "Best Researcher Award 202" . rand(1, 5),
        'scholar_link' => "https://scholar.google.com",
        'cv_link' => "#"
    ];
}

// Manually ensure the first few match the static design for verify
$faculty_list[0]['name'] = 'Dr. Salman Ahmed';
$faculty_list[0]['department_code'] = 'cs';
$faculty_list[0]['department'] = 'Computer Science';
$faculty_list[0]['designation'] = 'Professor';
$faculty_list[0]['image'] = 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80';

// Helper function to filter (optional usage in view)
function filterFaculty($faculty, $dept, $role) {
    if (!$dept && !$role) return $faculty;
    
    return array_filter($faculty, function($f) use ($dept, $role) {
        $matchDept = $dept ? $f['department_code'] === $dept : true;
        $matchRole = $role ? strpos(strtolower($f['designation']), strtolower($role)) !== false : true;
        return $matchDept && $matchRole;
    });
}
?>
