<?php
/*
 * HNDIT Web Programming - Quiz
 * File: process.php
 * Question 4: Read Values from Keyboard (HTML Form)
 * Objective: Process form data from form.html
 */

echo "<!DOCTYPE html>";
echo "<html lang='en'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Form Processing Result</title>";
echo "<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    
    .container {
        background-color: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        padding: 40px;
        width: 100%;
        max-width: 600px;
    }
    
    h2 {
        color: #333;
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
    }
    
    .result-box {
        background-color: #f8f9fa;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 25px;
        border-left: 5px solid #4a6cf7;
    }
    
    .info-item {
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
        display: flex;
    }
    
    .label {
        font-weight: 600;
        color: #555;
        min-width: 120px;
    }
    
    .value {
        color: #333;
        font-weight: 500;
    }
    
    .success-msg {
        background-color: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        margin-top: 20px;
        font-weight: 500;
    }
    
    .btn-group {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }
    
    .btn {
        padding: 12px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        text-align: center;
        flex: 1;
        transition: transform 0.3s;
    }
    
    .btn:hover {
        transform: translateY(-3px);
    }
    
    .btn-primary {
        background: linear-gradient(to right, #4a6cf7, #6a11cb);
        color: white;
    }
    
    .btn-secondary {
        background: #6c757d;
        color: white;
    }
</style>";
echo "</head>";
echo "<body>";

echo "<div class='container'>";
echo "<h2>Form Processing Result</h2>";

// Check if form data was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data using $_POST superglobal
    $name = $_POST['name'];
    $age = $_POST['age'];
    
    // Sanitize the input (basic sanitization)
    $name = htmlspecialchars(trim($name));
    $age = intval($age); // Convert age to integer
    
    echo "<div class='result-box'>";
    echo "<h3>Submitted Information:</h3>";
    
    echo "<div class='info-item'>";
    echo "<div class='label'>Name:</div>";
    echo "<div class='value'>$name</div>";
    echo "</div>";
    
    echo "<div class='info-item'>";
    echo "<div class='label'>Age:</div>";
    echo "<div class='value'>$age</div>";
    echo "</div>";
    
    echo "<div class='info-item'>";
    echo "<div class='label'>Student Status:</div>";
    echo "<div class='value'>" . ($age <= 25 ? "Likely a student" : "May not be a student") . "</div>";
    echo "</div>";
    
    echo "</div>";
    
    echo "<div class='success-msg'>";
    echo "Form data successfully processed! This demonstrates how PHP reads values from HTML forms.";
    echo "</div>";
} else {
    echo "<div class='result-box'>";
    echo "<h3>Error: No Form Data Received</h3>";
    echo "<p>Please go back and fill out the form.</p>";
    echo "</div>";
}

echo "<div class='btn-group'>";
echo "<a href='form.html' class='btn btn-primary'>← Go Back to Form</a>";
echo "<a href='index.php' class='btn btn-secondary'>Main Menu</a>";
echo "</div>";

echo "</div>"; // Close container
echo "</body>";
echo "</html>";
?>