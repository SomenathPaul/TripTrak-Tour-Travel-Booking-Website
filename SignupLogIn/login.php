<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TripTrak - Account Sign up</title>
  <link rel="tab icon" href="./tab-logo.png" />
  <link rel="stylesheet" href="index.css" />
</head>

<body>
  <div class="main">
    <!-- background video -->
    <video autoplay muted loop>
      <source src="./bg.mp4" type="video/mp4" />
    </video>

    <!-- form container -->
    <img src="./logo.png" alt="">
    <h1>Welcome to <span style="color:orange;">Trip</span>Trak</h1>
    <p>
      At first you have to register yourself, if<br />you already have an
      account then simply login.
    </p>

    <div class="form-container">
      <h2>Login</h2>
      <p>Book your tour today!</p>

      <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="POST">
        <input type="email" name="email" id="email" placeholder="Enter your email" />
        <input type="password" name="password" id="password" placeholder="Enter password" />
        <button type="submit">Login</button>
      </form>

      <!-- Display error message -->
      <?php if (!empty($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
      <?php endif; ?>

      <!-- or sign up with social media -->
      <div class="social-media-sign-up">
        <div class="or-with">
          <hr />
          <p>Or With</p>
        </div>
        <div class="facebook">
          <a href="" id="fb-btn"><i class="fa-brands fa-facebook"></i>Login with Facebook</a>
        </div>
        <div class="google">
          <a href="" id="fb-btn"><img src="./google.png" alt="">Login with Google</a>
        </div>
        <!-- already have an account -->
        <div class="have-account">
          <p>Create an account?</p>
          <a href="./signup.php">Sign Up</a>
        </div>
      </div>
    </div>
  </div>
  <!-- font awasome -->
  <script src="https://kit.fontawesome.com/fa3dd976de.js" crossorigin="anonymous"></script>
  <script src="loginvalidation.js"></script>
</body>

</html>


<?php
include 'database.php';

session_start();

$error = "";



if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  if (empty($email) || empty($password)) {
    $error = "Please fill out all fields.";
  } else {
    $sql = "SELECT * FROM signup WHERE email = ? AND password = ?";

    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ss", $email, $password);

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      $_SESSION['email'] = $email;
      while ($row = $result->fetch_assoc()) {
        $_SESSION['name'] = $row["name"];
      }
      header("Location: ../pages/home.php");
      exit();
    } else {
      $error = "Invalid email or password.";

    }

    $stmt->close();
  }
}

$connection->close();
?>