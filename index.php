<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MyProject Homepage</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f4f4;
      color: #333;
    }

    .container {
      max-width: 1000px;
      margin: auto;
      padding: 20px;
    }

    .section {
      background: white;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <?php include("header.php"); ?>

  <div class="container">
    <div class="section">
      <h2>Welcome</h2>
      <br>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur vel sem at sapien tincidunt tincidunt. Sed euismod, nisl nec tincidunt fermentum, nisl nunc cursus sapien, nec tincidunt nunc nisl nec sapien.</p>
    </div>

  </div>

</body>
</html>
