
<?php

echo "<h2>Поиск минимального и максимального элементов</h2>";

$array = [1, 0, 6, 9, 4, 5, 2, 3, 8, 7];

echo "<h3>Исходный массив:</h3>";
echo "<pre>";
print_r($array);
echo "</pre>";

$min = $array[0];
$max = $array[0];

$min_index = 0;
$max_index = 0;

foreach ($array as $key => $value) {

    if ($min > $value) {
        $min = $value;
        $min_index = $key;
    }

    if ($max < $value) {
        $max = $value;
        $max_index = $key;
    }
}

echo "<h3>Найденные элементы:</h3>";

echo "Минимум: $min, индекс: $min_index <br>";
echo "Максимум: $max, индекс: $max_index <br>";

$temp = $array[$min_index];

$array[$min_index] = $array[$max_index];

$array[$max_index] = $temp;

echo "<h3>Массив после обмена:</h3>";
echo "<pre>";
print_r($array);
echo "</pre>";

?>
```