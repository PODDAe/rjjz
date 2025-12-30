<?php
/*
 * HNDIT Web Programming - Quiz
 * File: result.php
 * Question 2: Marks and Result
 * Objective: Calculate total, average and determine pass/fail status
 */

// Store marks for three subjects
$subject1 = 65;   // Marks for subject 1
$subject2 = 75;   // Marks for subject 2
$subject3 = 40;   // Marks for subject 3

// Calculate total marks
$total = $subject1 + $subject2 + $subject3;

// Calculate average marks
$average = $total / 3;

// Display the results
echo "<h2>Question 2: Marks and Result</h2>";
echo "Subject 1: $subject1<br>";
echo "Subject 2: $subject2<br>";
echo "Subject 3: $subject3<br>";
echo "<hr>";
echo "Total: $total<br>";
echo "Average: " . number_format($average, 2) . "<br>"; // Format to 2 decimal places

// Determine pass/fail based on average
if($average >= 50){
    echo "Result: <span style='color: green; font-weight: bold;'>Pass</span>";
} else {
    echo "Result: <span style='color: red; font-weight: bold;'>Fail</span>";
}

// Additional: Grade calculation
echo "<hr>";
echo "<h3>Grade Analysis:</h3>";
if ($average >= 75) {
    echo "Grade: A (Distinction)";
} elseif ($average >= 65) {
    echo "Grade: B (Merit)";
} elseif ($average >= 50) {
    echo "Grade: C (Pass)";
} else {
    echo "Grade: F (Fail)";
}
?>