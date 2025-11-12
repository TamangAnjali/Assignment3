<?php
function createProfile($name, $role = "student", $status = "active") {
    echo "Name: $name<br>Role: $role<br>Status: $status<br><br>";
}

createProfile("ANJALI");
createProfile("RITU", "teacher");
createProfile("ANNA", "admin", "inactive");
?>
