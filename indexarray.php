<?php
$foods = ["Momo", "Ice-Cream", "Pasta", "Thenduk", "Keema Noodle"];

echo "My Favorite Foods:<br>";
$count = 1;
foreach ($foods as $food) {
    echo $count . ". " . $food ."<br>";
    $count++;
}
?>
