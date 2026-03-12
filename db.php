<?php
$conn = mysqli_connect("localhost", "root", "", "studybuddy_db");
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
    die("Connection failed");
}
