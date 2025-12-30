<?php
/*
 * HNDIT Web Programming - Quiz
 * File: basic_info.php
 * Question 1: Variables and Output
 * Objective: Declare and display personal information variables
 */

// Variable declaration with personal information
$name = "Amali";           // Student name
$course = "HNDIT";         // Course name
$age = 22;                 // Student age
$isStudent = true;         // Student status (boolean)

// Display all values using echo
echo "<h2>Question 1: Basic Information</h2>";
echo "Name: $name<br>";
echo "Course: $course<br>";
echo "Age: $age<br>";
echo "Student: " . ($isStudent ? "Yes" : "No") . "<br>"; // Convert boolean to readable text

// Additional display using different methods
echo "<hr>";
echo "<h3>Alternative Display Methods:</h3>";
echo "Name: " . $name . "<br>";        // Concatenation method
print "Course: $course<br>";            // Using print statement
printf("Age: %d<br>", $age);           // Using printf for formatted output
?>