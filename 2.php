<?php
$n = 20;
$count = 0;
$num = 2;
$sum = 0;
while ($count < $n) {
$isprime = true;
for ($i = 2; $i < $num; $i++) {
if ($num % $i == 0) {
$isprime = false;
break;
}
}
if ($isprime) {
$sum += $num;
$count++;
}
$num++;
}
echo "Sum of first $n Prime numbers is: $sum";
?>