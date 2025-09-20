<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $lastname = trim($_POST["lastname"]);
    $firstname = trim($_POST["firstname"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    $errors = [];

    if (!preg_match("/^[a-zA-Z]{2,}$/", $lastname) || preg_match("/\\d/", $lastname)) {
        $errors[] = "Last name must be at least 2 letters and contain no numbers.";
    }

    if (!preg_match("/^[a-zA-Z]{2,}$/", $firstname) || preg_match("/\\d/", $firstname)) {
        $errors[] = "First name must be at least 2 letters and contain no numbers.";
    }

    if (!preg_match("/^[a-zA-Z0-9_]{5,20}$/", $username)) {
        $errors[] = "Username must be 5–20 characters, using only letters, numbers, or underscores.";
    }

    if (!preg_match("/^[\\w.-]+@[\\w.-]+\\.\\w{2,}$/", $email)) {
        $errors[] = "Invalid email format.";
    }

    if (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\\d)(?=.*[!@#$%^&*()_+\\-=]).{8,}$/", $password)) {
        $errors[] = "Password must be at least 8 characters long and include uppercase, lowercase, number, and special character.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (!empty($errors)) {
        $_SESSION["errors"] = $errors;
        $_SESSION["form_data"] = $_POST;
        $_SESSION["show_modal"] = true;
        header("Location: ../pages/signup.php");
        exit();
    }
    unset($_SESSION["errors"], $_SESSION["form_data"], $_SESSION["show_modal"]);

$_SESSION['authenticated'] = true;
$_SESSION['username'] = $username; 

header("Location: ../pages/protected_page.php");
exit();

}
?>
