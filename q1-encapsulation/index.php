<?php
declare(strict_types=1);

/*
 * Name: DORIS AGYEI
 * Student ID: 22487766
 * Question: 1 - Encapsulation
 */

require_once __DIR__ . '/StudentRecord.php';

// Create student record
$student = new StudentRecord("22487766", "Doris Agyei");

echo "STUDENT ACADEMIC RECORD\n";
echo "-----------------------------\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Add valid scores
echo "Add DCIT 201: "
    . ($student->addScore("DCIT 201", 85.0) ? "Success" : "Failed") . "\n";

echo "Add DCIT 203: "
    . ($student->addScore("DCIT 203", 76.0) ? "Success" : "Failed") . "\n";

echo "Add MATH 121: "
    . ($student->addScore("MATH 121", 68.0) ? "Success" : "Failed") . "\n";

// Invalid score above 100
echo "Score above 100: "
    . ($student->addScore("DCIT 205", 110.0) ? "Accepted" : "Rejected") . "\n";

// Duplicate course
echo "Duplicate course: "
    . ($student->addScore("DCIT 201", 90.0) ? "Accepted" : "Rejected") . "\n";

// Invalid course code
echo "Invalid course code: "
    . ($student->addScore("dcit201", 70.0) ? "Accepted" : "Rejected") . "\n";

// Display results
echo "\nCOURSE RESULTS\n";
echo "-----------------------------\n";

echo "DCIT 201: " . $student->getScore("DCIT 201")
    . " | Grade: " . $student->getGrade("DCIT 201") . "\n";

echo "DCIT 203: " . $student->getScore("DCIT 203")
    . " | Grade: " . $student->getGrade("DCIT 203") . "\n";

echo "MATH 121: " . $student->getScore("MATH 121")
    . " | Grade: " . $student->getGrade("MATH 121") . "\n";

echo "Missing course grade: "
    . $student->getGrade("DCIT 299") . "\n";

echo "\nCourse Count: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

// Test empty name
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

// Test private scores access
try {
    $scores = $student->scores;
} catch (Error $e) {
    echo "Private scores access rejected: " . $e->getMessage() . "\n";
}

// Test readonly student ID
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly student ID change rejected: " . $e->getMessage() . "\n";
}

// Test invalid student ID
try {
    $invalidStudent = new StudentRecord("123", "Invalid Student");
} catch (InvalidArgumentException $e) {
    echo "Invalid student ID rejected: " . $e->getMessage() . "\n";
}