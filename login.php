
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Form</title>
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

    .login-wrapper {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .login-container {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 320px;
      text-align: center;
    }

    .login-container h2 {
      margin-bottom: 20px;
      color: #333;
    }

    input[type="text"],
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

    @media (max-width: 400px) {
      .login-container {
        padding: 20px;
      }

      input, button {
        font-size: 0.95em;
      }
    }
  </style>
</head>
<body>

  <?php include("../header.php"); ?>
  <div class="login-wrapper">
    <div class="login-container">
      <h2>Login</h2>
      <form action="../process/loginprocess.php" method="POST">
        <input type="text" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Submit</button>
        <br><br>
        <p> Don't have an account yet? <a href> Sign up </a></p>
      </form>
    </div>
  </div>

</body>
</html>
