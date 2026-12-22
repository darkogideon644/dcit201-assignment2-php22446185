<?php
// Name: Darko Gideon  Student ID: 22446185
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label, ': ', $result ? 'added' : 'rejected', PHP_EOL;
}

$record = new StudentRecord('11012345', '  Ama Mensah  ');
echo "Record: {$record->studentId}, {$record->getName()}", PHP_EOL;
echo 'Average with no scores: ', $record->getAverage(), PHP_EOL;

show('DCIT 201, 85', $record->addScore('DCIT 201', 85));
show('DCIT 203, 72.5', $record->addScore('DCIT 203', 72.5));
show('MATH 223, 44', $record->addScore('MATH 223', 44));
show('DCIT 205, 105 (above 100)', $record->addScore('DCIT 205', 105));
show('DCIT 205, -1 (below 0)', $record->addScore('DCIT 205', -1));
show('DCIT 201, 90 (duplicate)', $record->addScore('DCIT 201', 90));
show('dcit201, 60 (bad code)', $record->addScore('dcit201', 60));

echo 'Courses: ', $record->getCourseCount(), PHP_EOL;
echo 'Score for DCIT 201: ', $record->getScore('DCIT 201'), PHP_EOL;
echo 'Average: ', $record->getAverage(), PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: ", $record->getGrade($code), PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ', $e->getMessage(), PHP_EOL;
}

try {
    new StudentRecord('123', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ', $e->getMessage(), PHP_EOL;
}

try {
    $record->scores['DCIT 201'] = 100;
} catch (Error $e) {
    echo 'Caught: ', $e->getMessage(), PHP_EOL;
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo 'Caught: ', $e->getMessage(), PHP_EOL;
}