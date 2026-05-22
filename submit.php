<?php

require 'db.php';

$first_name = trim($_POST['first_name']);
$last_name = trim($_POST['last_name']);
$email = trim($_POST['email']);
$phone_number = trim($_POST['phone_number']);
$password = $_POST['password'];
$password_confirm = $_POST['password_confirm'];


// Validation
if (
    empty($first_name) ||
    empty($last_name) ||
    empty($email) ||
    empty($phone_number) ||
    empty($password) ||
    empty($password_confirm)
) {
    die("All fields are required.");
}


// password confirmation
if ($password !== $password_confirm) {
    die("Passwords do not match.");
}


// hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);


// insert query
$sql = "INSERT INTO users
(first_name, last_name, email, phone_number, password)
VALUES
(:first_name, :last_name, :email, :phone_number, :password)";


$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':first_name' => $first_name,
    ':last_name' => $last_name,
    ':email' => $email,
    ':phone_number' => $phone_number,
    ':password' => $hashed_password
]);


// redirect
header("Location: index.php");
exit();