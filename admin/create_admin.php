<?php
require __DIR__ . "/../includes/db.php";

$name = 'Fawas';
$email = 'lamidi@gmail.com';
$password = password_hash('123456', PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $password);
if ($stmt->execute()) {
    echo "Admin created successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>