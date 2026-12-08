<?php
$array = [1, 2, 2, 3, 3, 3, 4, 4, 4, 4, 5];
echo "Массив: " . implode(", ", $array) . PHP_EOL;

$maxLength = 1;
$currentLength = 1;
$bestElement = $array[0];
$currentElement = $array[0];

for ($i = 1; $i < count($array); $i++) {
    if ($array[$i] === $currentElement) {
        $currentLength++;
    } else {
        if ($currentLength > $maxLength) {
            $maxLength = $currentLength;
            $bestElement = $currentElement;
        }
        $currentElement = $array[$i];
        $currentLength = 1;
    }
}

if ($currentLength > $maxLength) {
    $maxLength = $currentLength;
    $bestElement = $currentElement;
}

echo "Самая длинная последовательность: число {$bestElement} повторяется {$maxLength} раз(а) подряд." . PHP_EOL;
?>