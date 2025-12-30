<?php
/*
 * HNDIT Web Programming - Quiz
 * File: array_2d.php
 * Question 7: Multidimensional Array
 * Objective: Store and display marks of students using a 2D array
 */

echo "<!DOCTYPE html>";
echo "<html lang='en'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Multidimensional Array - Student Marks</title>";
echo "<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 40px 20px;
    }
    
    .container {
        max-width: 1000px;
        margin: 0 auto;
        background-color: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        padding: 40px;
    }
    
    h2 {
        color: #333;
        text-align: center;
        margin-bottom: 30px;
        font-size: 32px;
    }
    
    h3 {
        color: #444;
        margin-top: 30px;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .student-card {
        background-color: #f8f9fa;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .student-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e9ecef;
    }
    
    .student-name {
        font-size: 24px;
        font-weight: 600;
        color: #333;
    }
    
    .student-id {
        background-color: #4a6cf7;
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: 500;
    }
    
    .marks-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    
    .marks-table th {
        background-color: #4a6cf7;
        color: white;
        padding: 15px;
        text-align: left;
    }
    
    .marks-table td {
        padding: 15px;
        border-bottom: 1px solid #e9ecef;
    }
    
    .marks-table tr:nth-child(even) {
        background-color: #f8f9fa;
    }
    
    .total-row {
        font-weight: 600;
        background-color: #e7f4e4 !important;
    }
    
    .subject-badge {
        display: inline-block;
        padding: 5px 12px;
        background-color: #e9ecef;
        border-radius: 20px;
        margin-right: 10px;
        font-weight: 500;
    }
    
    .btn {
        display: inline-block;
        padding: 12px 25px;
        background: linear-gradient(to right, #4a6cf7, #6a11cb);
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        margin-top: 20px;
        transition: transform 0.3s;
    }
    
    .btn:hover {
        transform: translateY(-3px);
    }
</style>";
echo "</head>";
echo "<body>";

echo "<div class='container'>";
echo "<h2>Question 7: Multidimensional Array - Student Marks</h2>";

// Create a 2D array to store marks of two students for three subjects
$students = [
    // Student 1 marks: Math, Programming, Web Development
    [70, 80, 90],
    
    // Student 2 marks: Math, Programming, Web Development
    [65, 75, 85]
];

// Define subject names
$subjects = ["Mathematics", "Programming", "Web Development"];

// Display marks of all students
for ($i = 0; $i < count($students); $i++) {
    $studentNum = $i + 1;
    
    echo "<div class='student-card'>";
    echo "<div class='student-header'>";
    echo "<div class='student-name'>Student $studentNum</div>";
    echo "<div class='student-id'>ID: HNDIT" . (1000 + $studentNum) . "</div>";
    echo "</div>";
    
    echo "<h3>Subject Marks:</h3>";
    echo "<table class='marks-table'>";
    echo "<thead><tr><th>Subject</th><th>Marks</th><th>Grade</th><th>Status</th></tr></thead>";
    echo "<tbody>";
    
    $total = 0;
    foreach ($students[$i] as $index => $marks) {
        $subjectName = $subjects[$index];
        $total += $marks;
        
        // Determine grade
        if ($marks >= 75) {
            $grade = "A";
            $status = "Excellent";
            $statusColor = "color: green;";
        } elseif ($marks >= 65) {
            $grade = "B";
            $status = "Good";
            $statusColor = "color: #4a6cf7;";
        } elseif ($marks >= 50) {
            $grade = "C";
            $status = "Pass";
            $statusColor = "color: orange;";
        } else {
            $grade = "F";
            $status = "Fail";
            $statusColor = "color: red;";
        }
        
        echo "<tr>";
        echo "<td><span class='subject-badge'>$subjectName</span></td>";
        echo "<td><strong>$marks</strong>/100</td>";
        echo "<td><strong>$grade</strong></td>";
        echo "<td style='$statusColor; font-weight: 500;'>$status</td>";
        echo "</tr>";
    }
    
    // Calculate average
    $average = $total / count($students[$i]);
    
    echo "<tr class='total-row'>";
    echo "<td><strong>Total</strong></td>";
    echo "<td colspan='3'><strong>$total</strong>/300</td>";
    echo "</tr>";
    
    echo "<tr class='total-row'>";
    echo "<td><strong>Average</strong></td>";
    echo "<td colspan='3'><strong>" . number_format($average, 2) . "</strong></td>";
    echo "</tr>";
    
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
}

echo "<h3>Array Structure:</h3>";
echo "<p>The multidimensional array used in this program:</p>";
echo "<pre style='background-color: #f8f9fa; padding: 20px; border-radius: 8px; overflow-x: auto;'>";
echo "\$students = [\n";
echo "    // Student 1: [Math, Programming, Web Development]\n";
echo "    [" . implode(", ", $students[0]) . "],\n";
echo "    \n";
echo "    // Student 2: [Math, Programming, Web Development]\n";
echo "    [" . implode(", ", $students[1]) . "]\n";
echo "];";
echo "</pre>";

echo "<a href='index.php' class='btn'>← Back to Main Menu</a>";
echo "</div>";
echo "</body>";
echo "</html>";
?>