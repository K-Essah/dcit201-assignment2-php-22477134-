<?php

declare(strict_types=1);

require_once 'StudentRecord.php';

$student = new StudentRecord("12345678", "Yaw Frimpong");
echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Student Name: " . $student->getName() . PHP_EOL;


// Add valid scores
echo PHP_EOL . "Adding scores:" . PHP_EOL;
var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 202", 76));
var_dump($student->addScore("DCIT 203", 68));
var_dump($student->addScore("DCIT 204", 42));


// Test invalid scores
echo PHP_EOL . "Testing invalid scores:" . PHP_EOL;

// Score above 100
var_dump($student->addScore("DCIT 205", 110));

// Duplicate course
var_dump($student->addScore("DCIT 201", 90));

// Incorrect course code
var_dump($student->addScore("DCIT201", 80));

// Display results
echo PHP_EOL . "Course count: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;


// Display grades
echo PHP_EOL . "Grades:" . PHP_EOL;
echo "DCIT 201: " . $student->getGrade("DCIT 201") . 
PHP_EOL;
echo "DCIT 202: " . $student->getGrade("DCIT 202") . 
PHP_EOL;
echo "DCIT 203: " . $student->getGrade("DCIT 203") . 
PHP_EOL;
echo "DCIT 204: " . $student->getGrade("DCIT 204") . 
PHP_EOL;
echo "DCIT 299: " . $student->getGrade("DCIT 299") . 
PHP_EOL;


// Test empty name
echo PHP_EOL . "Testing empty name:" . PHP_EOL;
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}


// Test private scores
echo PHP_EOL . "Testing private scores:" . PHP_EOL;
try {
    $student->scores = [];
} catch (Error $e) {
    echo "Cannot access private scores from outside the 
class." . PHP_EOL;
}


// Test readonly student ID
echo PHP_EOL . "Testing readonly student ID:" . PHP_EOL;
try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Cannot change the student ID." . PHP_EOL;
}