<?php
/*
 * HNDIT Web Programming - Quiz
 * File: index.php
 * Main Menu for accessing all quiz questions
 */

echo "<!DOCTYPE html>";
echo "<html lang='en'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>HNDIT Web Programming - PHP Quiz</title>";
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
        max-width: 1200px;
        margin: 0 auto;
        background-color: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }
    
    .header {
        background: linear-gradient(to right, #4a6cf7, #6a11cb);
        color: white;
        padding: 40px;
        text-align: center;
    }
    
    h1 {
        font-size: 42px;
        margin-bottom: 10px;
        font-weight: 700;
    }
    
    .subtitle {
        font-size: 20px;
        opacity: 0.9;
        margin-bottom: 5px;
    }
    
    .date {
        background-color: rgba(255, 255, 255, 0.2);
        display: inline-block;
        padding: 8px 20px;
        border-radius: 20px;
        margin-top: 15px;
        font-weight: 600;
    }
    
    .content {
        padding: 40px;
    }
    
    .section {
        margin-bottom: 40px;
    }
    
    .section-title {
        font-size: 28px;
        color: #333;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 3px solid #f0f0f0;
    }
    
    .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
    }
    
    .card {
        background-color: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s, box-shadow 0.3s;
        border: 1px solid #f0f0f0;
    }
    
    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }
    
    .card-header {
        background-color: #f8f9fa;
        padding: 20px;
        border-bottom: 1px solid #e9ecef;
    }
    
    .card-title {
        font-size: 20px;
        color: #333;
        margin-bottom: 5px;
        font-weight: 600;
    }
    
    .card-subtitle {
        font-size: 14px;
        color: #666;
    }
    
    .card-body {
        padding: 20px;
    }
    
    .card-description {
        color: #555;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    
    .card-btn {
        display: inline-block;
        padding: 12px 25px;
        background: linear-gradient(to right, #4a6cf7, #6a11cb);
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
        width: 100%;
        text-align: center;
    }
    
    .card-btn:hover {
        background: linear-gradient(to right, #3a5ce5, #5a0bbb);
        box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
    }
    
    .footer {
        background-color: #f8f9fa;
        padding: 30px;
        text-align: center;
        border-top: 1px solid #e9ecef;
        color: #666;
    }
    
    .instructions-box {
        background-color: #f0f7ff;
        border-left: 4px solid #4a6cf7;
        padding: 25px;
        border-radius: 8px;
        margin-top: 30px;
    }
    
    .instructions-title {
        font-weight: 600;
        margin-bottom: 15px;
        color: #333;
        font-size: 18px;
    }
    
    .instructions-list {
        padding-left: 20px;
        color: #555;
    }
    
    .instructions-list li {
        margin-bottom: 10px;
    }
    
    @media (max-width: 768px) {
        .cards-container {
            grid-template-columns: 1fr;
        }
        
        .container {
            border-radius: 15px;
        }
        
        h1 {
            font-size: 32px;
        }
        
        .content {
            padding: 25px;
        }
    }
</style>";
echo "</head>";
echo "<body>";

echo "<div class='container'>";
echo "<div class='header'>";
echo "<h1>HNDIT Web Programming</h1>";
echo "<div class='subtitle'>PHP Programming Quiz - Weeks 1 to 5</div>";
echo "<div class='subtitle'>Lab Assignment</div>";
echo "<div class='date'>Submission Deadline: Today (30.12.2025) Before 4.30 P.M</div>";
echo "</div>";

echo "<div class='content'>";
echo "<div class='section'>";
echo "<h2 class='section-title'>Part A - PHP Basics</h2>";
echo "<div class='cards-container'>";

// Card for Question 1
echo "<div class='card'>";
echo "<div class='card-header'>";
echo "<div class='card-title'>Question 1: Variables and Output</div>";
echo "<div class='card-subtitle'>basic_info.php</div>";
echo "</div>";
echo "<div class='card-body'>";
echo "<p class='card-description'>Declare and display variables for name, course, age, and student status using echo statements.</p>";
echo "<a href='basic_info.php' class='card-btn'>View Solution</a>";
echo "</div>";
echo "</div>";

// Card for Question 2
echo "<div class='card'>";
echo "<div class='card-header'>";
echo "<div class='card-title'>Question 2: Marks and Result</div>";
echo "<div class='card-subtitle'>result.php</div>";
echo "</div>";
echo "<div class='card-body'>";
echo "<p class='card-description'>Store marks for three subjects, calculate total and average, determine pass/fail status.</p>";
echo "<a href='result.php' class='card-btn'>View Solution</a>";
echo "</div>";
echo "</div>";

// Card for Question 3
echo "<div class='card'>";
echo "<div class='card-header'>";
echo "<div class='card-title'>Question 3: Number Check</div>";
echo "<div class='card-subtitle'>number_check.php</div>";
echo "</div>";
echo "<div class='card-body'>";
echo "<p class='card-description'>Check whether a number is positive, negative, or zero using if-elseif-else control structure.</p>";
echo "<a href='number_check.php' class='card-btn'>View Solution</a>";
echo "</div>";
echo "</div>";

echo "</div>";
echo "</div>";

echo "<div class='section'>";
echo "<h2 class='section-title'>Part B - Forms and Arrays</h2>";
echo "<div class='cards-container'>";

// Card for Question 4
echo "<div class='card'>";
echo "<div class='card-header'>";
echo "<div class='card-title'>Question 4: HTML Form Processing</div>";
echo "<div class='card-subtitle'>form.html & process.php</div>";
echo "</div>";
echo "<div class='card-body'>";
echo "<p class='card-description'>Create HTML form to get name and age, process with PHP using \$_POST superglobal.</p>";
echo "<a href='form.html' class='card-btn'>View Solution</a>";
echo "</div>";
echo "</div>";

// Card for Question 7
echo "<div class='card'>";
echo "<div class='card-header'>";
echo "<div class='card-title'>Question 7: Multidimensional Array</div>";
echo "<div class='card-subtitle'>array_2d.php</div>";
echo "</div>";
echo "<div class='card-body'>";
echo "<p class='card-description'>Store marks of two students in a 2D array and display student marks with calculations.</p>";
echo "<a href='array_2d.php' class='card-btn'>View Solution</a>";
echo "</div>";
echo "</div>";

// Card for Question 8
echo "<div class='card'>";
echo "<div class='card-header'>";
echo "<div class='card-title'>Question 8: Form with Array Processing</div>";
echo "<div class='card-subtitle'>student_form_array.php</div>";
echo "</div>";
echo "<div class='card-body'>";
echo "<p class='card-description'>Get student name and marks via form, store in array, calculate total and average.</p>";
echo "<a href='student_form_array.php' class='card-btn'>View Solution</a>";
echo "</div>";
echo "</div>";

echo "</div>";
echo "</div>";

echo "<div class='instructions-box'>";
echo "<div class='instructions-title'>📋 Quiz Instructions:</div>";
echo "<ul class='instructions-list'>";
echo "<li>All files should be placed inside the <strong>htdocs</strong> folder of XAMPP</li>";
echo "<li>Create a folder named: <strong>Lab_Assignment_Weeks1to5_YourName</strong></li>";
echo "<li>Write separate PHP files for each question as shown above</li>";
echo "<li>Add comments to your code explaining each section</li>";
echo "<li>Show output clearly in the browser with proper formatting</li>";
echo "<li>Submit the full folder as a ZIP file before the deadline</li>";
echo "<li><strong>Total Marks: 20</strong></li>";
echo "</ul>";
echo "</div>";

echo "</div>";

echo "<div class='footer'>";
echo "<p>HNDIT Web Programming - PHP Lab Assignment</p>";
echo "<p>Created with proper comments, validation, and user-friendly interfaces</p>";
echo "</div>";

echo "</div>";
echo "</body>";
echo "</html>";
?>