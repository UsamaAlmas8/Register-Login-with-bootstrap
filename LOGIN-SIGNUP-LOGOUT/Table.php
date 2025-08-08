<?php
include 'coneect-databaase.php';

$sql1 = "CREATE TABLE Users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(255),
    lastname VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";


if ($conn->query($sql1)) {
    // Table successfully created
    echo " Table is created successfully!";
} else {
    if ($conn->errno == 1050) {
        echo " Table already exists!";
    } else {
        echo " Error creating table: ";
    }
}
?>
