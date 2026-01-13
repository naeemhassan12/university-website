<?php
include 'inc/db.php';

$sqlFile = 'text.txt';

if (file_exists($sqlFile)) {
    $sql = file_get_contents($sqlFile);
    
    // Execute multi query
    if ($conn->multi_query($sql)) {
        do {
            // Store first result set
            if ($result = $conn->store_result()) {
                $result->free();
            }
            // Check if there are more results
            if (!$conn->more_results()) {
                break;
            }
        } while ($conn->next_result());
        
        echo "<div style='font-family: sans-serif; padding: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px;'>";
        echo "<strong>Success!</strong> Database tables created successfully from text.txt.";
        echo "<br><br><a href='index.php' style='text-decoration: none; background: #155724; color: white; padding: 10px 20px; border-radius: 4px;'>Go to Dashboard</a>";
        echo "</div>";
    } else {
        echo "Error executing SQL: " . $conn->error;
    }
} else {
    echo "SQL file (text.txt) not found.";
}

$conn->close();
?>
