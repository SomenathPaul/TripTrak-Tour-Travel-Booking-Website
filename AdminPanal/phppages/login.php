<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TripTrak - Account Sign up</title>
  <link rel="tab icon" href="./tab-logo.png" />
  <link rel="stylesheet" href="login.css" />
</head>

<body>
  <div class="main">
    <!-- background video -->
    <video autoplay muted loop>
      <source src="./bg.mp4" type="video/mp4" />
    </video>

    <!-- form container -->
    <img src="./logo.png" alt="">
    <h1 style="margin-bottom: 10px;">Welcome to <br> <span style="color:orange;">Admin</span> Panel</h1>

    <div class="form-container">
      <h2 style="margin:20px;">Login</h2>

      <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="POST">
        <input type="email" name="email" id="email" required placeholder="Enter admin email" />
        <input type="password" name="password" id="password" required placeholder="Enter password" />
        <button type="submit">Admin Login</button>
      </form>

      <!-- Display error message -->
      <?php if (!empty($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
      <?php endif; ?>
      <br>
      <p>An admin login is a way to access a system with administrative privileges, which are a higher level of access than a normal user.
      </p>
    </div>
  </div>
  <!-- font awasome -->
  <script src="https://kit.fontawesome.com/fa3dd976de.js" crossorigin="anonymous"></script>
</body>

</html>


<?php
include("../../database/database.php");

session_start();

$error = "";



if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  if (empty($email) || empty($password)) {
    $error = "Please fill out all fields.";
  } else {
    $sql = "SELECT * FROM admin WHERE admin = ? AND password = ?";

    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ss", $email, $password);

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      $_SESSION['email'] = $email;
      while ($row = $result->fetch_assoc()) {
        $_SESSION['name'] = $row["admin"];
      }
      header("Location: ../phppages/dashboard.php");
      exit();
    } else {
      $error = "Invalid email or password.";
    }

    $stmt->close();
  }
}

$connection->close();
?>