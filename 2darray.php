<?php
$students = [
    ["name" => "Jimmy Lane", "age" => 20, "faculty" => "BCA"],
    ["name" => "Anjali Tamang", "age" => 19, "faculty" => "BCSIT"],
    ["name" => "Samir Tamang", "age" => 21, "faculty" => "BBA"]
];

foreach ($students as $index => $s) {
    echo "Student " . ($index + 1) . ": {$s['name']}, Age: {$s['age']}, 
    Faculty: {$s['faculty']}<br>";
}
?>