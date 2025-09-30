<?php
session_start();
require_once "db.php";

// Handle login
if (isset($_POST['login_user'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $user = $stmt->get_result()->fetch_assoc();

  if ($user && $user['password'] === $password) {
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_id'] = $user['id'];
    header("Location: index.php");
    exit();
  } else {
    $login_error = "Invalid username or password.";
  }
}

// Handle registration
if (isset($_POST['register_user'])) {
  $newUsername = $_POST['newUsername'];
  $newEmail = $_POST['newEmail'];
  $newPassword = $_POST['newPassword'];
  $confirmPassword = $_POST['confirmPassword'];

  if ($newPassword !== $confirmPassword) {
    $register_error = "Passwords do not match.";
  } else {
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $newUsername, $newEmail, $newPassword);
    if ($stmt->execute()) {
      $_SESSION['username'] = $newUsername;
      $_SESSION['user_id'] = $stmt->insert_id;
      header("Location: index.php");
      exit();
    } else {
      $register_error = "Username already exists or error occurred.";
    }
  }
}

// Handle logout
if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: index.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fuel Delivery</title>
<style>
  body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, rgba(45,0,80,0.85), rgba(0,0,0,0.85));
    color: white;
    overflow: hidden;
  }

  .hidden { display: none; }

  .image-container {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: -1;
    overflow: hidden;
  }

  .image-container img {
    width: 100%; height: 100%;
    object-fit: cover;
    filter: brightness(0.6) blur(2px);
  }

  .login-container, .dashboard, .form-page {
    background: rgba(30, 0, 60, 0.6);
    padding: 40px;
    margin: 10% auto;
    max-width: 400px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 8px 32px 0 rgba(0,0,0,0.37);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.18);
    transition: transform 0.4s ease-in-out;
  }

  input, button {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: none;
    outline: none;
    font-size: 16px;
    transition: all 0.3s ease;
  }

  input {
    background: rgba(255,255,255,0.1);
    color: white;
    border: 1px solid rgba(255,255,255,0.2);
  }

  input:focus {
    border-color: violet;
    box-shadow: 0 0 10px violet;
  }

  button {
    background: linear-gradient(90deg, violet, purple);
    color: white;
    font-size: 16px;
    cursor: pointer;
    box-shadow: 0 0 20px violet;
    border: none;
    transition: transform 0.2s ease, box-shadow 0.3s ease;
  }

  button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 30px violet, 0 0 40px purple;
  }

  .dashboard-text {
    margin: 15px 0;
    padding: 20px;
    background: rgba(255,255,255,0.05);
    border-radius: 15px;
    cursor: pointer;
    font-size: 20px;
    transition: background 0.3s ease, transform 0.3s ease;
  }

  .dashboard-text:hover {
    background: rgba(255,255,255,0.1);
    transform: translateY(-3px);
  }

  .options {
    position: fixed;
    top: 20px;
    right: 20px;
    display: flex;
    gap: 15px;
  }

  .option-box {
    background: rgba(75,0,130,0.6);
    padding: 10px 20px;
    border-radius: 12px;
    color: white;
    font-size: 16px;
    cursor: pointer;
    box-shadow: 0 0 15px rgba(138,43,226,0.6);
    transition: transform 0.2s ease, box-shadow 0.3s ease;
  }

  .option-box:hover {
    transform: scale(1.05);
    box-shadow: 0 0 25px violet;
  }

  .logout {
    margin-top: 20px;
    color: red;
    cursor: pointer;
    text-decoration: underline;
  }

  .error {
    color: red;
    font-size: 14px;
    margin-bottom: 10px;
  }

</style>
</head>
<body>
  <div class="image-container">
    <img src="images/R (1).jpg" alt="Background Image">
  </div>

  <div class="options">
    <span class="option-box" onclick="window.location.href='https://docs.google.com/forms/d/e/1FAIpQLSdEKqbrZwepzJ2n27TURYWVPSzfAoiXBxJvHpHqcXmr-hRKdw/viewform?usp=preview'">Survey</span>
    <span class="option-box" onclick="alert('Email: hppc53520@gmail.com')">Contact Us</span>
    <span class="option-box" onclick="window.location.href='https://example.com/api'">API</span>
  </div>

  <!-- Login -->
  <div id="loginPage" class="login-container hidden">
    <h2>Login</h2>
    <form method="post">
      <input type="text" name="username" placeholder="Username" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit" name="login_user">Login</button>
    </form>
    <button onclick="showPage('signup')">New User Sign Up</button>
  </div>

  <!-- Sign Up -->
  <div id="signupPage" class="login-container hidden">
    <h2>Sign Up</h2>
    <form method="post">
      <input type="text" name="newUsername" placeholder="Create username" required />
      <input type="email" name="newEmail" placeholder="Email address" required />
      <input type="password" name="newPassword" placeholder="Create password" required />
      <input type="password" name="confirmPassword" placeholder="Confirm password" required />
      <button type="submit" name="register_user">Register</button>
    </form>
    <button onclick="showPage('login')">Back to Login</button>
  </div>

  <!-- Dashboard -->
  <div id="dashboard" class="hidden dashboard">
    <h2>Welcome!</h2>
    <div class="dashboard-text" onclick="navigateTo('petrol')">Petrol Delivery</div>
    <div class="dashboard-text" onclick="navigateTo('diesel')">Diesel Delivery</div>
    <div class="dashboard-text" onclick="window.location.href='https://t.me/Fuelforyoubots'">Emergency Fuel Delivery</div>
    <div class="logout" onclick="window.location.href='?logout=1'">Logout</div>
  </div>

  <!-- Order Form -->
  <div id="formPage" class="hidden form-page">
    <h2 id="formTitle">Delivery</h2>
    <form method="post" action="order.php">
      <input type="hidden" name="fuel_type" id="fuel_type" />
      <label>Select Date & Time:</label>
      <input type="datetime-local" name="datetime" required />
      <label>Enter Address:</label>
      <input type="text" name="address" placeholder="Enter address..." required />
      <button type="submit">Confirm Order</button>
    </form>
  </div>

  <script>
    function showPage(page) {
      document.getElementById("loginPage").classList.add("hidden");
      document.getElementById("signupPage").classList.add("hidden");
      document.getElementById("dashboard").classList.add("hidden");
      document.getElementById("formPage").classList.add("hidden");

      if (page === "login") document.getElementById("loginPage").classList.remove("hidden");
      else if (page === "signup") document.getElementById("signupPage").classList.remove("hidden");
      else if (page === "dashboard") document.getElementById("dashboard").classList.remove("hidden");
      else if (page === "form") document.getElementById("formPage").classList.remove("hidden");
    }

    function navigateTo(type) {
      const title = type === "petrol" ? "Petrol Delivery" : "Diesel Delivery";
      document.getElementById("formTitle").textContent = title;
      document.getElementById("fuel_type").value = type;
      showPage("form");
    }

    window.onload = function () {
      showPage('login');
    };
  </script>
</body>
</html>


