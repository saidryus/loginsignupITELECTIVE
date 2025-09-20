<style>
  header {
    background-color: #af4c4cff;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
  }

  .logo {
    font-size: 1.5em;
    font-weight: bold;
    color: white;
  }

  nav {
    display: flex;
    gap: 15px;
  }

  nav a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    padding: 8px 12px;
    border-radius: 4px;
    transition: background 0.3s;
  }

  nav a:hover {
    background-color: #630303ff;
  }

  @media (max-width: 600px) {
    header {
      flex-direction: column;
      align-items: flex-start;
    }

    nav {
      flex-direction: column;
      width: 100%;
      margin-top: 10px;
    }

    nav a {
      width: 100%;
      text-align: left;
    }
  }
</style>

<header>
  <div class="logo">MyProject</div>
  <nav>
    <a href="../index.php">Home</a>
    <a href="../pages/login.php">Login</a>
    <a href="../pages/signup.php">Signup</a>
  </nav>
</header>
