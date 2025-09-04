<?php
include("database.php");
?>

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
      <h2>Create an account</h2>
      <!-- display error msg  -->
      <p id="error_message">Book your tour today!</p>

      <form id="signupForm" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
        <input type="text" placeholder="Enter full name" name="name" id="name" />
        <input type="email" placeholder="Enter your email" name="email" id="email" />
        <input type="password" placeholder="Enter password" name="password" id="password" />
        <input type="password" placeholder="Confirm password" id="confirmPassword" />
        <button type="submit" name="submit">Sign Up</button>
      </form>

      <!-- or sign up with social media -->
      <div class="social-media-sign-up">
        <div class="or-with">
          <hr />
          <p>Or With</p>
        </div>
        <div class="facebook">
          <a href="" id="fb-btn"><i class="fa-brands fa-facebook"></i>Sign Up with Facebook</a>
        </div>
        <div class="google">
          <a href="" id="fb-btn"><img src="./google.png" alt="">Sign Up with Google</a>
        </div>
        <!-- already have an account -->
        <div class="have-account">
          <p>Already have an account?</p>
          <a href="./login.php">Login</a>
        </div>
      </div>
    </div>
  </div>
  <!-- font awasome -->
  <script src="https://kit.fontawesome.com/fa3dd976de.js" crossorigin="anonymous"></script>
  <script src="signupvalidation.js"></script>
</body>

</html>

<!-- php script -->
<?php

include("database.php");
session_start();

if (isset($_POST["submit"])) {
  $name = $_POST["name"];
  $email = $_POST["email"];
  $password = $_POST["password"];

  $_SESSION['email'] = $email;
  $_SESSION['name'] = $name;


  $query = mysqli_query($connection, "INSERT INTO signup (name, email, password) VALUES ('$name','$email','$password')");
  if ($query) {
    echo "<script type='text/javascript'>
            alert('Sign up successful! Redirecting to home page...');
            window.location.href = '../pages/home.php';
          </script>";
  } else {
    echo "<script>alert('Something went wrong');</script>";

  }
}
$connection->close();



?>