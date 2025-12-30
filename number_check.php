<?php
/*
 * HNDIT Web Programming - Quiz
 * File: number_check.php
 * Question 3: Number Check
 * Objective: Check if a number is positive, negative, or zero
 */

// Store a number in a variable
$num = -15;  // Change this value to test different cases

echo "<h2>Question 3: Number Check</h2>";
echo "Number to check: <strong>$num</strong><br>";
echo "Type: " . gettype($num) . "<br>";
echo "<hr>";

// Check whether the number is positive, negative, or zero
if($num > 0){
    echo "<div style='color: blue; font-weight: bold;'>Result: Positive Number</div>";
    echo "<p>The number $num is greater than zero.</p>";
} elseif($num < 0){
    echo "<div style='color: orange; font-weight: bold;'>Result: Negative Number</div>";
    echo "<p>The number $num is less than zero.</p>";
} else {
    echo "<div style='color: green; font-weight: bold;'>Result: Zero</div>";
    echo "<p>The number is exactly zero.</p>";
}

// Additional: Check if number is even or odd (for positive numbers)
echo "<hr>";
echo "<h3>Additional Analysis:</h3>";
if ($num > 0 && is_int($num)) {
    if ($num % 2 == 0) {
        echo "$num is an even number.";
    } else {
        echo "$num is an odd number.";
    }
} elseif ($num < 0 && is_int($num)) {
    echo "$num is a negative " . (abs($num) % 2 == 0 ? "even" : "odd") . " number.";
}
?>