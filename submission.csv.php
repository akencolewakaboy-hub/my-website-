<?php
session_start();

$name = trim($_POST["name"] ?? "");
$username = trim($_POST["username"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

if ($name === "" || $username === "" || $phone === "" || $email === "" || $password === "" || $confirm_password === "") {
    die("Please fill in all fields.");
}

if (preg_match('/\s/', $username)) {
    die("Username must not contain spaces.");
}

if (!preg_match('/^[0-9]+$/', $phone)) {
    die("Phone number must contain numbers only.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

if (!preg_match('/^[0-9]+$/', $password)) {
    die("Password must contain numbers only.");
}

if ($password !== $confirm_password) {
    die("Confirm password must match password.");
}

$file = fopen("submissions.csv", "a");
if (!$file) {
    die("Could not open CSV file.");
}

if (filesize("submissions.csv") === 0) {
    fputcsv($file, ["name", "username", "phone", "email", "password"]);
}

fputcsv($file, [$name, $username, $phone, $email, $password]);
fclose($file);

$_SESSION["form_data"] = [
    "name" => $name,
    "username" => $username,
    "phone" => $phone,
    "email" => $email,
    "password" => $password,
    "confirm_password" => $confirm_password
];

header("Location: welcome.php");
exit();
?>