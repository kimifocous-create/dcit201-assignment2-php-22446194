<?php
// Name: Manaf Sulemani | Student ID: 22446194 | Question 1
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22446194', '  Manaf Sulemani  ');
echo "Record: {$record->studentId} - {$record->getName()}\n";

$tests = [
    ['DCIT 201', 85],
    ['MATH 223', 72.5],
    ['CBAS 210', 64],
    ['DCIT 203', 105],   // above 100
    ['DCIT 201', 90],    // duplicate
    ['dcit205', 60],     // bad format
];
foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "Courses: {$record->getCourseCount()}\n";
echo "Score for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Average: {$record->getAverage()}\n";
foreach (['DCIT 201', 'MATH 223', 'CBAS 210', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Error: {$e->getMessage()}\n";
}
try {
    new StudentRecord('123', 'Test');
} catch (InvalidArgumentException $e) {
    echo "Error: {$e->getMessage()}\n";
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
