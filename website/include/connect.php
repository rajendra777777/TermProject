<?php
$con = mysqli_connect('localhost', 'root', '', 'ourdatabase');
if (!$con) {
    echo "fail";
    die(mysqli_error($con));
}
?>