<?php
session_start();
$errors = $_SESSION["errors"] ?? [];
$form_data = $_SESSION["form_data"] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up Form</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #eb7474ff, #860e28ff);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .signup-wrapper {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .signup-container {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 320px;
      text-align: center;
    }

    .signup-container h2 {
      margin-bottom: 20px;
      color: #333;
    }

    .error-box {
      color: red;
      text-align: left;
      margin-bottom: 10px;
      font-size: 0.9em;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1em;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #f34b4bff;
      border: none;
      border-radius: 5px;
      color: white;
      font-weight: bold;
      cursor: pointer;
      font-size: 1em;
    }

    button:hover {
      background-color: #880404ff;
    }
  </style>
</head>
<body>
  <?php include("../header.php"); ?>
  <div class="signup-wrapper">
    <div class="signup-container">
      <h2>Create Account</h2>

      <?php if (!empty($errors)): ?>
        <div class="error-box">
          <ul>
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="../process/signinprocess.php" method="POST">
        <input type="text" name="lastname" placeholder="Last Name" value="<?= htmlspecialchars($form_data['lastname'] ?? '') ?>" required>
        <input type="text" name="firstname" placeholder="First Name" value="<?= htmlspecialchars($form_data['firstname'] ?? '') ?>" required>
        <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($form_data['username'] ?? '') ?>" required>
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($form_data['email'] ?? '') ?>" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Sign Up</button>
      </form>
    </div>
  </div>
</body>
</html>
<?php
unset($_SESSION["errors"]);
unset($_SESSION["form_data"]);
?>
