<?php
$connection = mysqli_connect("localhost", "root", "", "db_apotek");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}