<?php
session_start();
$user = @$_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Packages - All Packages</title>
  <link rel="icon" href="../imgs/logo.png" type="image/png" />
  <link rel="stylesheet" href="../styles/package.css" />
</head>
<style>
  /* Style the search input */
  #search {
    width: 300px;
    padding: 10px;
    font-size: 16px;
  }

  /* Style the result dropdown */
  #result {
    scrollbar-width: none;
    overflow-y: scroll;
    color: black;
    position: absolute;
    width: 300px;
    background-color: #fff;
    border-radius: 4px;
    z-index: 999;
    max-height: 400px;
    margin-top: 5px;
  }

  /* Style individual result items */
  #result div {
    margin: 0;
    padding: 10px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
  }

  /* Hover effect for result items */
  #result div:hover {
    background-color: #f0f0f0;
  }
</style>

<style>
  .packages-heading {
    text-align: center;
    font-family: system-ui;
    color: blue;
  }

  .package-details {
    /* background: red; */
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 30px;
    padding: 30px;
    list-style: none;
  }

  .packages-data {
    background: whitesmoke;
    width: 200px;
    height: 300px;
    text-align: center;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 0 10px lightsteelblue;
    transition: .1s linear;
  }

  .packages-data:hover {
    margin-top: -10px;
  }

  .packages-data img {
    width: 100%;
    height: 80px;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
  }

  .packages-name {
    font-size: 16px;
    font-weight: 800;
    font-family: system-ui;
  }

  .packages-country {
    font-size: 13px;
    color: black;
  }

  .packages-description {
    margin-top: 20px;
    font-size: 12px;
    color: gray;
  }

  .packages-price {
    margin-top: 7px;
    font-size: 15px;
    color: green;
    font-weight: 600;
  }

  .packages-book-btn {
    padding: 7px;
    font-size: 15px;
    background: black;
    color: white;
    font-weight: 600;
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
  }

  #signup-login-btn {
    background-color: darkgoldenrod;
    padding: 2px 10px;
    border-radius: 20px 20px 0 20px;
    color: black;
  }

  #signup-login-btn a:hover {
    color: black;
  }
</style>

<body>
  <div class="main">
    <!-- Container 1 -->
    <div class="container-1" style="background:none;">
      <nav>
        <div class="nav">
          <div class="nav-logo">
            <a href="./home.php"><img src="../imgs/logo.png" alt="Nav Logo" /></a>
            <h3>Book your Trip</h3>
          </div>
          <div class="nav-items">
            <ul class="nav-item">
              <li><a href="./packages.php">Package</a></li>
              <li><a href="../pages/about.php">About</a></li>
              <li><a href="../pages/blog.php">Blog</a></li>
              <li><a href="../pages/contact.php">Contact</a></li>
              <li class="nav-user-account">
                <?php
                if (!$user) {
                  echo '<div id="signup-login-btn"><a href="../SignupLogin/signup.php">Sign Up</a>  |  <a href="../SignupLogin/login.php">Login</a></div>';
                } else {
                  echo '<a href="../UserPanel/user.php"><img src="../imgs/admin-icon.png" alt="" style="width:20px; margin-right:5px;">Welcome, ' . $user . '</a>';
                }
                ?>
              </li>
            </ul>
            <div class="live-search">
              <input type="search" placeholder="Search place..." class="nav-search" type="text" id="search"
                autocomplete="off" />
              <!-- live search result -->
              <div id="result"></div>
            </div>
            <div class="nav-close">
              <i class="fa-solid fa-bars nav-bars" onclick="openNav()"></i>
            </div>
          </div>
        </div>
        <!-- responsive navbar -->
        <div class="responsive-nav">
          <ul>
            <li><a href="../pages/packages.php">Package</a></li>
            <hr>
            <li><a href="../pages/about.php">About</a></li>
            <hr>
            <li><a href="../pages/blog.php">Blog</a></li>
            <hr>
            <li><a href="../pages/contact.php">Contact</a></li>
            <li class="nav-user-account">
              <?php
              if (!$user) {
                echo '<div id="signup-login-btn"><a href="../SignupLogin/signup.php">Sign Up</a>  |  <a href="../SignupLogin/login.php">Login</a></div>';
              } else {
                echo '<a href="../UserPanel/user.php"><img src="../imgs/admin-icon.png" alt="" style="width:20px; margin-right:5px;">Welcome, ' . $user . '</a>';
              }
              ?>
            </li>
          </ul>
        </div>
      </nav>

      <div class="packages-div" style="padding-top:80px">
        <h1 class="packages-heading">All Packages</h1>
        <ul class="package-details">
          <?php
          include("../database/database.php");

          if ($connection->connect_error) {
            die("Connection failed: " . $connection->connect_error);
          }

          // read data from each row
          $sql = "SELECT * FROM tour_places";
          $result = $connection->query($sql);

          if (!$result) {
            die("Invalid query: " . $connection->connect_error);
          }
          $n = 1;
          while ($row = $result->fetch_assoc()) {
            echo "<li class='packages-data'> 
                        <img src='../imgs/con3-1.jpg' alt=''>
                        <p class='packages-name'>" . $row["place_name"] . "</p>
                        <p class='packages-country'>" . $row["country"] . "</p>
                        <p class='packages-description'>" . $row["description"] . "</p>
                        <p class='packages-price'> $ " . $row["per_day_cost"] . "</p>
                        <a class='packages-book-btn' href='../booking/booking.php'>Book Now</a>
                    </li>";
            $n++;
          }
          ?>
        </ul>
      </div>
    </div>

  </div>



  <script>
    var responsive_nav = document.querySelector(".responsive-nav");
    var nav_close = document.querySelector(".nav-close");
    var nav_bars = document.querySelector(".fa-bars");

    function openNav() {
      responsive_nav.style.display = "block";
      nav_bars.style.transform = "translateX(50px)";
      nav_close.innerHTML =
        '<i class="fa-solid fa-xmark nav-bars" onclick="closeNav()"></i>';
    }
    function closeNav() {
      responsive_nav.style.display = "none";
      nav_close.innerHTML =
        '<i class="fa-solid fa-bars nav-bars" onclick="openNav()"></i>';
    }
  </script>
  <!-- font awasome -->
  <script src="https://kit.fontawesome.com/fa3dd976de.js" crossorigin="anonymous"></script>
  <!-- live search bar -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="../js/live-search.js"></script>
</body>

</html>