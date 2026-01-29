<?php
$db = mysqli_connect('localhost', 'root', '', 'basic_php_crud', 3307);

if ($db) {
    // echo "Connected successfully server";
} else {
    die("Error is:" . mysqli_connect_error($db));
}
