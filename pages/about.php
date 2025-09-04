<?php
session_start();
$user = @$_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About - TripTrek</title>
  <link rel="icon" href="../imgs/logo.png" type="image/png" />
  <link rel="stylesheet" href="../styles/about.css" />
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
    <div class="container-1">
      <nav>
        <div class="nav">
          <div class="nav-logo">
            <a href="./home.php"><img src="../imgs/logo.png" alt="Nav Logo" /></a>
            <h3>Book your Trip</h3>
          </div>
          <div class="nav-items">
            <ul class="nav-item">
              <li><a href="../pages/packages.php">Package</a></li>
              <li><a href="#">About</a></li>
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
            <li><a href="#">About</a></li>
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

      <div class="banner-items">
        <h1>About us</h1>
        <p>Home > About us</p>
      </div>
    </div>

    <!-- Container 2 -->
    <div class="container-2">
      <div class="con2-div">
        <div class="con2-img-card">
          <i class="fa-solid fa-people-group"></i>
          <h1>Great team work</h1>
          <p>
            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Suscipit
            tempora vel nisi non, fugit deserunt excepturi, tempore delectus
            sed odio tenetur aperiam assumenda dignissimos iure est quos
            dolorem magni optio!
          </p>
        </div>
        <div class="con2-img-card">
          <i class="fa-solid fa-rocket"></i>
          <h1>Our vision</h1>
          <p>
            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Suscipit
            tempora vel nisi non, fugit deserunt excepturi, tempore delectus
            sed odio tenetur dignissimos iure est quos dolorem magni optio!
          </p>
        </div>
        <div class="con2-img-card">
          <i class="fa-solid fa-arrow-up-right-dots"></i>
          <h1>Our mission</h1>
          <p>
            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Suscipit
            tempora vel nisi non, fugit deserunt excepturi, tempore delectus
            sed odio tenetur aperiam assumenda dignissimos iure est quos
            dolorem magni optio! tenetur aperiam assumenda dignissimos iure
            est quos dolorem magni optio!
          </p>
        </div>
      </div>
    </div>

    <!-- container 3 -->
    <div class="container-3">
      <div class="con3-div1">
      </div>
      <div class="con3-div2">
        <i class="fa-solid fa-quote-left"></i>
        <p>
          Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi
          ad, ut deleniti iure consectetur modi architecto libero! Eveniet
          sint velit similique perferendis minima maiores. Fugit, quae
          aliquam! Praesentium quas laborum perspiciatis. <br /><br />
          dignissimos non cumque eveniet molestiae distinctio doloribus totam
          natus ut sequi ipsa ipsam aliquid! Sed sunt accusantium praesentium
          laboriosam! Lorem ipsum dolor sit amet consectetur, adipisicing
          elit. Aspernatur provident saepe velit, dolore exercitationem, quo
          molestiae, mollitia quia corporis consectetur facere enim dolores.
          Quam harum nostrum ipsum accusamus doloremque odio?
        </p>
        <div class="con3-text">
          <h3>Somenath Paul</h3>
          <p>Founder of TripTrek</p>
        </div>
      </div>
    </div>
    <!-- container 4 -->
    <div class="container-4">
      <div class="con4-div">
        <i class="fa-solid fa-users"></i>
        <h3>126+</h3>
        <p>Satisfied Clint</p>
      </div>
      <div class="con4-div">
        <i class="fa-solid fa-user"></i>
        <h3>230+</h3>
        <p>New Traveller</p>
      </div>
      <div class="con4-div">
        <i class="fa-solid fa-mountain"></i>
        <h3>230+</h3>
        <p>Destination</p>
      </div>
      <div class="con4-div">
        <i class="fa-solid fa-award"></i>
        <h3>230+</h3>
        <p>Award</p>
      </div>
    </div>
    <!-- container 5 -->
    <div class="container-5">
      <h3>Gallery</h3>
      <h1>Unforgettable moment</h1>
      <div class="con5-div">
        <div class="con5-bali-img">
          <h2>Bali</h2>
        </div>
        <!-- divide -->
        <div class="con5-img">
          <div class="con5-dubai-img">
            <h2>Dubai</h2>
          </div>
          <div class="con5-img2">
            <div class="con5-india-img">
              <h2>India</h2>
            </div>
            <div class="con5-paris-img">
              <h2>Paris</h2>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- container 6 -->
    <div class="container-6">
      <h1>Subscribe to get special price</h1>
      <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Provident
        maxime earum autem accusantium blanditiis, deleniti quaerat veritatis.
        Autem, quis! Voluptates?
      </p>
      <div class="con6-subscribe">
        <input type="search" placeholder="Type your email here" />
        <button type="button">Subscribe</button>
      </div>
    </div>

    <!-- container 7 -->
    <div class="container-7">
      <div class="con7-div">
        <img src="../imgs/con4-5.png" alt="" />
        <p>
          Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque
          pharetra condimentum.
        </p>
      </div>
      <div class="con7-div">
        <h3>Contact Information</h3>
        <p>
          <i class="fa-solid fa-location-dot"></i> 732 Despard St, Atlanta
        </p>
        <p><i class="fa-solid fa-phone"></i> +97 888 8888</p>
        <p><i class="fa-solid fa-envelope"></i> info@traveller.com</p>
      </div>
      <div class="con7-div">
        <h3>Quick Link</h3>
        <p>Home</p>
        <p>About us</p>
        <p>Tours</p>
        <p>Contact</p>
      </div>
      <div class="con7-div">
        <h3>Follow us</h3>
        <div class="con7-social-media">
          <i class="fa-brands fa-square-facebook"></i>
          <i class="fa-brands fa-square-twitter"></i>
          <i class="fa-brands fa-youtube"></i>
          <i class="fa-brands fa-instagram"></i>
        </div>
      </div>
    </div>
    <!-- container 8 (Footer) -->
    <footer>
      <h3>
        Copyright © All rights reserved (Website Developed & Managed by
        creativechroma)
      </h3>
    </footer>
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