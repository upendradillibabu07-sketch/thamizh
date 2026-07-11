<?php
$table = array(
array(1, 2),
array(4, 5)
);
$rowSums = array(0, 0);
$colSums = array(0, 0);
for ($i = 0; $i < 2; $i++) {
for ($j = 0; $j < 2; $j++) {
$rowSums[$i] += $table[$i][$j];
$colSums[$j] += $table[$i][$j];
}
}
for ($i = 0; $i < 2; $i++) {
for ($j = 0; $j < 2; $j++) {
echo $table[$i][$j] . "\t";
}
echo $rowSums[$i] . "<br>";
}
for ($j = 0; $j < 2; $j++) {
echo $colSums[$j] . "\t";
}
?>