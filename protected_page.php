<?php
session_start();
if (!isset($_SESSION['authenticated'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
session_start();
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header('Location: login.php');
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Protected Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #000000ff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .message-box {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
      text-align: center;
    }

    h1 {
      color: #af4c4c;
    }

    p {
      font-size: 1.1em;
      color: #333;
    }

    .logout {
      margin-top: 30px;
    }

    button {
      padding: 10px 20px;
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

  <div class="message-box">
    <h1>Protected Page</h1>
  </div>

  <div class="logout">
    <form action="../process/logoutprocess.php" method="POST">
      <button type="submit">Logout</button>
    </form>
  </div>

</body>
</html>
