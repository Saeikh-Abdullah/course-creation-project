<?php
session_start();
require 'db.php';  // Include the database connection

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the form is submitted
if (isset($_POST['upload_csv'])) {
    $course_id = $_POST['course_id'];
    $file = $_FILES['csv_file']['tmp_name'];

    // Check if the file is uploaded
    if ($file && is_uploaded_file($file)) {
        // Open the CSV file for reading
        if (($handle = fopen($file, "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Ensure that the row contains exactly two columns (student_id, cgpa)
                if (count($data) == 2) {
                    $student_id = $data[0];  // student_id from CSV
                    $cgpa = $data[1];        // cgpa from CSV

                    // Validate CGPA: Check if it's numeric and between 0 and 4
                    if (is_numeric($cgpa) && $cgpa >= 0 && $cgpa <= 4) {
                        // Debug: Check the data being read from the CSV
                        echo "Student ID: " . $student_id . " | CGPA: " . $cgpa . "<br>";

                        // Insert the student into the course enrollment table
                        $query = "INSERT INTO course_enrollments (course_id, student_user_id, cgpa) VALUES (?, ?, ?)";
                        $stmt = $conn->prepare($query);
                        $stmt->bind_param("iis", $course_id, $student_id, $cgpa);
                        $stmt->execute();

                        if ($stmt->affected_rows > 0) {
                            echo "Student enrolled successfully!<br>";
                        } else {
                            echo "Error enrolling student: " . $stmt->error . "<br>";
                        }
                    } else {
                        echo "Invalid CGPA value for student ID: " . $student_id . "<br>";
                    }
                } else {
                    echo "Invalid CSV format. Each row should contain student_id and cgpa.<br>";
                }
            }
            fclose($handle);
            echo "CSV processing completed!";
        } else {
            echo "Error opening the CSV file.";
        }
    } else {
        echo "No file uploaded or invalid file.";
    }
}
?>

<!-- Form to upload CSV -->
<form method="POST" enctype="multipart/form-data">
    Select CSV File: <input type="file" name="csv_file" required><br>
    <input type="hidden" name="course_id" value="1"> <!-- Example course ID -->
    <button type="submit" name="upload_csv">Upload CSV</button>
</form>
