<?php
echo "<h3>Tugas Deret PHP Dasar</h3>";

echo "<b>Deret A:</b><br>";
$a = [4, 6, 9, 13, 18];
for($i = 5; $i < 7; $i++){
    $selisih = $i + 1;
    $a[$i] = $a[$i - 1] + $selisih;
}
foreach($a as $angka){
    echo $angka . " ";
}
echo "<hr>";

echo "<b>Deret B:</b><br>";
$b = [];
for($i = 2; $i <= 5; $i++){
    $b[] = $i;
    $b[] = $i;
}
foreach($b as $angka){
    echo $angka . " ";
}
echo "<hr>";

echo "<b>Deret C:</b><br>";
for($i = 1; $i <= 4; $i++){
    echo $i . " " . ($i + 8) . " ";
}
echo "<hr>";
?>