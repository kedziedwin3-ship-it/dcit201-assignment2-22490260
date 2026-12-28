<?php // Edwin Eyram Kedzi | 22490260 | Q1
require_once __DIR__ . '/StudentRecord.php';

$r = new StudentRecord('12345678', '  Edwin Kedzi  ');
var_dump($r->addScore('DCIT 201', 85));
var_dump($r->addScore('MATH 223', 105));
var_dump($r->addScore('DCIT 201', 90));
var_dump($r->addScore('dcit201', 70));
echo "Avg: " . $r->getAverage() . " | DCIT 201: " . $r->getGrade('DCIT 201') . "\n";

try { $r->setName('   '); } catch (Throwable $e) { echo $e->getMessage() . "\n"; }
$property = 'scores';
try { $r->{$property}; } catch (Throwable $e) { echo $e->getMessage() . "\n"; }
$property = 'studentId';
try { $r->{$property} = '87654321'; } catch (Throwable $e) { echo $e->getMessage() . "\n"; }