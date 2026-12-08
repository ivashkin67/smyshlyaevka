<?php
$matrix = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];

echo "Матрица:" . PHP_EOL;
foreach ($matrix as $row) {
    echo implode(" ", $row) . PHP_EOL;
}

$sum = 0;
for ($i = 0; $i < count($matrix); $i++) {
    $sum += $matrix[$i][$i];
}

echo "Сумма элементов главной диагонали: " . $sum . PHP_EOL;
?>