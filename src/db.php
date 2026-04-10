<?php
function getDB() {
    $conn = new mysqli("localhost", "root", "100802kNQC.", "activity20");

    if ($conn->connect_error) {
        die("DB Connection failed: " . $conn->connect_error);
    }

    return $conn;
}