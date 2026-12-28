<?php
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22462421', '  Chris Mawuko Tuffour  ');
echo "Student: {$student->getName()} ({$student->studentId})\n";
echo "Average with no scores: {$student->getAverage()}\n\n";

$attempts = [
    ['DCIT 201', 82],
    ['DCIT 203', 74.5],
    ['MATH 223', 58],
    ['DCIT 201', 90],   // duplicate
    ['STAT 221', 105],  // above 100
    ['STAT 221', -3],   // below 0
    ['dcit 205', 60],   // lowercase
    ['DCIT205', 60],    // missing space
];

foreach ($attempts as [$code, $score]) {
    $result = $student->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "\nCourses: {$student->getCourseCount()}\n";
echo "Average: {$student->getAverage()}\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'UGRC 210'] as $code) {
    echo "$code: score " . ($student->getScore($code) ?? '-') . ", grade {$student->getGrade($code)}\n";
}

echo "\n";

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    new StudentRecord('123', 'Test');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    echo $student->scores['DCIT 201'];
} catch (Error $e) {
    echo "Direct access: {$e->getMessage()}\n";
}

try {
    $student->studentId = '00000000';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}
