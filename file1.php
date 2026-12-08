<?php
$array = [5, 2, 9, 1, 7, 4];
echo "Исходный массив: " . implode(", ", $array) . PHP_EOL;

$maxIndex = 0;
$minIndex = 0;

for ($i = 1; $i < count($array); $i++) {
    if ($array[$i] > $array[$maxIndex]) {
        $maxIndex = $i;
    }
    if ($array[$i] < $array[$minIndex]) {
        $minIndex = $i;
    }
}

$temp = $array[$maxIndex];
$array[$maxIndex] = $array[$minIndex];
$array[$minIndex] = $temp;

echo "Массив после замены: " . implode(", ", $array) . PHP_EOL;
?>