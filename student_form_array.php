<?php
/*
 * HNDIT Web Programming - Quiz
 * File: student_form_array.php
 * Question 8: Student Form with Array Processing
 * Objective: Get student name and 3 marks using a form,
 *            store marks in an array, calculate total and average
 */

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process the form data
    processStudentData();
} else {
    // Display the input form
    displayStudentForm();
}

/**
 * Function to display the student marks input form
 */
function displayStudentForm() {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Question 8: Student Marks Form with Array</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            
            body {
                background: linear-gradient(135deg, #6e8efb, #a777e3);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            
            .container {
                background-color: white;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
                padding: 40px;
                width: 100%;
                max-width: 600px;
            }
            
            h1 {
                color: #333;
                text-align: center;
                margin-bottom: 10px;
            }
            
            .subtitle {
                color: #666;
                text-align: center;
                margin-bottom: 30px;
                font-size: 16px;
            }
            
            .form-group {
                margin-bottom: 25px;
            }
            
            label {
                display: block;
                margin-bottom: 8px;
                color: #444;
                font-weight: 600;
            }
            
            input[type="text"],
            input[type="number"] {
                width: 100%;
                padding: 12px;
                border: 2px solid #ddd;
                border-radius: 8px;
                font-size: 16px;
                transition: border-color 0.3s;
            }
            
            input[type="text"]:focus,
            input[type="number"]:focus {
                border-color: #6e8efb;
                outline: none;
            }
            
            .marks-container {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 15px;
                margin-top: 10px;
            }
            
            .mark-input {
                background-color: #f8f9fa;
                padding: 15px;
                border-radius: 8px;
                text-align: center;
            }
            
            .mark-input label {
                font-size: 14px;
                color: #666;
                margin-bottom: 8px;
            }
            
            .submit-btn {
                background: linear-gradient(to right, #6e8efb, #a777e3);
                color: white;
                border: none;
                padding: 15px 30px;
                border-radius: 8px;
                font-size: 18px;
                font-weight: 600;
                cursor: pointer;
                width: 100%;
                transition: transform 0.3s, box-shadow 0.3s;
                margin-top: 20px;
            }
            
            .submit-btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 5px 15px rgba(110, 142, 251, 0.4);
            }
            
            .instructions {
                background-color: #f0f7ff;
                border-left: 4px solid #6e8efb;
                padding: 15px;
                border-radius: 8px;
                margin-top: 25px;
                font-size: 14px;
                color: #555;
            }
            
            .back-link {
                display: block;
                text-align: center;
                margin-top: 20px;
                color: #6e8efb;
                text-decoration: none;
                font-weight: 500;
            }
            
            .back-link:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Question 8: Student Marks Form</h1>
            <p class="subtitle">HNDIT Web Programming - Array Processing</p>
            
            <form method="post" action="student_form_array.php">
                <div class="form-group">
                    <label for="name">Student Name:</label>
                    <input type="text" name="name" id="name" 
                           placeholder="Enter student name" required>
                </div>
                
                <div class="form-group">
                    <label>Enter Marks for 3 Subjects (0-100):</label>
                    <div class="marks-container">
                        <div class="mark-input">
                            <label for="math">Mathematics</label>
                            <input type="number" name="marks[]" id="math" 
                                   min="0" max="100" placeholder="Math" required>
                        </div>
                        
                        <div class="mark-input">
                            <label for="programming">Programming</label>
                            <input type="number" name="marks[]" id="programming" 
                                   min="0" max="100" placeholder="Programming" required>
                        </div>
                        
                        <div class="mark-input">
                            <label for="web">Web Development</label>
                            <input type="number" name="marks[]" id="web" 
                                   min="0" max="100" placeholder="Web Dev" required>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">Calculate Results</button>
            </form>
            
            <div class="instructions">
                <strong>How this works:</strong><br>
                1. Enter student name and marks for 3 subjects<br>
                2. PHP stores marks in an array using name="marks[]"<br>
                3. PHP calculates total and average using array functions<br>
                4. Results are displayed with pass/fail status
            </div>
            
            <a href="index.php" class="back-link">← Back to Main Menu</a>
        </div>
    </body>
    </html>
    <?php
}

/**
 * Function to process the submitted student data
 */
function processStudentData() {
    // Get student name from form (with sanitization)
    $name = htmlspecialchars(trim($_POST['name']));
    
    // Get marks array from form
    // Note: Using $_POST['marks'] creates an array automatically
    $marks = $_POST['marks'];
    
    // Validate that we have exactly 3 marks
    if (count($marks) != 3) {
        die("Error: Please enter exactly 3 marks.");
    }
    
    // Calculate total marks using array_sum()
    $total = array_sum($marks);
    
    // Calculate average marks
    $average = $total / count($marks);
    
    // Determine pass/fail status
    $status = $average >= 50 ? "PASS" : "FAIL";
    $statusColor = $average >= 50 ? "#28a745" : "#dc3545";
    
    // Determine grade
    $grade = getGrade($average);
    
    // Display results
    displayResults($name, $marks, $total, $average, $status, $statusColor, $grade);
}

/**
 * Function to determine grade based on average
 */
function getGrade($average) {
    if ($average >= 75) return "A (Distinction)";
    if ($average >= 65) return "B (Merit)";
    if ($average >= 50) return "C (Pass)";
    return "F (Fail)";
}

/**
 * Function to display the results
 */
function displayResults($name, $marks, $total, $average, $status, $statusColor, $grade) {
    // Define subject names
    $subjects = ["Mathematics", "Programming", "Web Development"];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Student Results - Array Processing</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            
            body {
                background: linear-gradient(135deg, #a777e3, #6e8efb);
                min-height: 100vh;
                padding: 40px 20px;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            
            .container {
                max-width: 800px;
                width: 100%;
                background-color: white;
                border-radius: 15px;
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
                padding: 40px;
            }
            
            h1 {
                color: #333;
                text-align: center;
                margin-bottom: 30px;
                font-size: 32px;
            }
            
            .result-card {
                background-color: #f8f9fa;
                border-radius: 12px;
                padding: 30px;
                margin-bottom: 30px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            }
            
            .student-info {
                text-align: center;
                margin-bottom: 30px;
                padding-bottom: 20px;
                border-bottom: 2px solid #e9ecef;
            }
            
            .student-name {
                font-size: 28px;
                font-weight: 600;
                color: #333;
                margin-bottom: 10px;
            }
            
            .student-id {
                color: #666;
                font-size: 16px;
            }
            
            .marks-table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
                background-color: white;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            }
            
            .marks-table th {
                background-color: #6e8efb;
                color: white;
                padding: 15px;
                text-align: left;
                font-weight: 600;
            }
            
            .marks-table td {
                padding: 15px;
                border-bottom: 1px solid #e9ecef;
            }
            
            .marks-table tr:nth-child(even) {
                background-color: #f8f9fa;
            }
            
            .marks-table tr:last-child td {
                border-bottom: none;
            }
            
            .summary-box {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
                margin: 30px 0;
            }
            
            .summary-item {
                background-color: white;
                padding: 20px;
                border-radius: 10px;
                text-align: center;
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            }
            
            .summary-label {
                font-size: 14px;
                color: #666;
                margin-bottom: 10px;
            }
            
            .summary-value {
                font-size: 28px;
                font-weight: 700;
                color: #6e8efb;
            }
            
            .result-box {
                background-color: <?php echo $status == "PASS" ? '#d4edda' : '#f8d7da'; ?>;
                border: 2px solid <?php echo $status == "PASS" ? '#c3e6cb' : '#f5c6cb'; ?>;
                color: <?php echo $statusColor; ?>;
                padding: 25px;
                border-radius: 10px;
                text-align: center;
                margin-top: 20px;
                font-size: 24px;
                font-weight: 600;
            }
            
            .array-info {
                background-color: #f0f7ff;
                border-left: 4px solid #6e8efb;
                padding: 20px;
                border-radius: 8px;
                margin-top: 30px;
            }
            
            .array-title {
                font-weight: 600;
                margin-bottom: 10px;
                color: #333;
            }
            
            pre {
                background-color: white;
                padding: 15px;
                border-radius: 5px;
                overflow-x: auto;
                font-family: 'Courier New', monospace;
                font-size: 14px;
            }
            
            .btn-group {
                display: flex;
                gap: 15px;
                margin-top: 30px;
            }
            
            .btn {
                flex: 1;
                padding: 12px 25px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                text-align: center;
                transition: transform 0.3s;
                border: none;
                cursor: pointer;
                font-size: 16px;
            }
            
            .btn-primary {
                background: linear-gradient(to right, #6e8efb, #a777e3);
                color: white;
            }
            
            .btn-secondary {
                background: #6c757d;
                color: white;
            }
            
            .btn:hover {
                transform: translateY(-3px);
            }
            
            @media (max-width: 600px) {
                .summary-box {
                    grid-template-columns: 1fr;
                }
                
                .btn-group {
                    flex-direction: column;
                }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Student Results - Array Processing</h1>
            
            <div class="result-card">
                <div class="student-info">
                    <div class="student-name"><?php echo $name; ?></div>
                    <div class="student-id">Student ID: HNDIT<?php echo rand(1000, 9999); ?></div>
                </div>
                
                <h3>Marks Breakdown:</h3>
                <table class="marks-table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Marks</th>
                            <th>Out of</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($marks as $index => $mark): ?>
                        <tr>
                            <td><?php echo $subjects[$index]; ?></td>
                            <td><strong><?php echo $mark; ?></strong></td>
                            <td>100</td>
                            <td>
                                <?php 
                                if ($mark >= 50) {
                                    echo '<span style="color: #28a745;">✓ Pass</span>';
                                } else {
                                    echo '<span style="color: #dc3545;">✗ Fail</span>';
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="summary-box">
                    <div class="summary-item">
                        <div class="summary-label">Total Marks</div>
                        <div class="summary-value"><?php echo $total; ?></div>
                        <div class="summary-label">/300</div>
                    </div>
                    
                    <div class="summary-item">
                        <div class="summary-label">Average</div>
                        <div class="summary-value"><?php echo number_format($average, 2); ?></div>
                        <div class="summary-label">/100</div>
                    </div>
                    
                    <div class="summary-item">
                        <div class="summary-label">Grade</div>
                        <div class="summary-value" style="font-size: 22px;"><?php echo $grade; ?></div>
                        <div class="summary-label">Performance</div>
                    </div>
                </div>
                
                <div class="result-box">
                    FINAL RESULT: <?php echo $status; ?>
                </div>
            </div>
            
            <div class="array-info">
                <div class="array-title">📊 PHP Array Processing Details:</div>
                <pre>
// 1. MARKS ARRAY CREATED FROM FORM INPUT
$marks = [<?php echo implode(', ', $marks); ?>];

// 2. ARRAY FUNCTIONS USED:
// array_sum(\$marks) = <?php echo $total; ?> 
// count(\$marks) = <?php echo count($marks); ?> 
// implode(", ", \$marks) = "<?php echo implode(', ', $marks); ?>"

// 3. CALCULATIONS:
// Total = array_sum(\$marks) = <?php echo $total; ?>
// Average = Total / count(\$marks) = <?php echo $total; ?> / <?php echo count($marks); ?> = <?php echo number_format($average, 2); ?>

// 4. RESULT DETERMINATION:
// Pass if Average >= 50: <?php echo number_format($average, 2); ?> >= 50 = <?php echo $average >= 50 ? 'TRUE' : 'FALSE'; ?>
                </pre>
            </div>
            
            <div class="btn-group">
                <button onclick="window.location.href='student_form_array.php'" class="btn btn-primary">
                    ← Enter New Student Data
                </button>
                <a href="index.php" class="btn btn-secondary">Main Menu</a>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>