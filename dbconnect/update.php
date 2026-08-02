<?php

include "dbconnect.php";

$id = $_POST['id'];
$roll = $_POST['roll'];
$name = $_POST['name'];
$dept = $_POST['dept'];

$sql = "UPDATE info
SET roll='$roll', name='$name', dept='$dept'
WHERE id='$id'";

if (mysqli_query($con, $sql)) {
    echo "Record Updated Successfully";
} else {
    echo "Update Failed";
}

?>