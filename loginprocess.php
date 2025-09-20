<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  if ($email === "uzumaki@gmail.com" && $password === "Masterpass1!") {
    $_SESSION['authenticated'] = true;
    header("Location: ../pages/protected_page.php");
    exit();
  } else {
    $_SESSION["login_error_msg"] = "Invalid email or password.";
    header("Location: ../pages/login.php");
    exit();
  }
}
