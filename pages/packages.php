<?php
session_start();
$user = @$_SESSION['name'];
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Packages - TripTrek</title>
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

  #signup-login-btn {
    background-color: darkgoldenrod;
    padding: 2px 10px;
    border-radius: 20px 20px 0 20px;
    /* box-shadow: 0 0 10px black; */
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
              <li><a href="#">Package</a></li>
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
            <li><a href="#">Package</a></li>
            <hr>
            <li><a href="../pages/about.php">About</a></li>
            <hr>
            <li><a href="../pages/blog.php">Blog</a></li>
            <hr>
            <li><a href="../pages/contact.php">Contact</a></li>
            <hr>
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
        <h1>Travel Packages</h1>
        <p>Home > Package</p>
      </div>
    </div>

    <!-- Container 2 -->
    <div class="container-2">
      <div class="con2-div">
        <div class="con2-div-text">
          <h1>Popular Destination</h1>
          <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Pariatur aliquam doloribus <br> molestiae
            repudiandae cum totam, vel eligendi maxime perspiciatis modi?</p>
        </div>
        <!-- card div -->
        <div class="con2-div-card">
          <!-- cards 1 -->
          <div class="con2-card">
            <div class="con2-card-img con2-card-img1"></div>
            <div class="con2-card-text">
              <div class="con2-card-heading">
                <h3>Paris</h3>
                <span>$299.00/2days</span>
              </div>
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Tempore nisi accusamus sequi est nesciunt
                perferendis et itaque ad assumenda cumque.</p>
              <div class="con2-card-rating">
                <div class="con2-rating">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <a href="../booking/booking.php"><button type="button">Booking now</button></a>
              </div>
            </div>
          </div>
          <!-- cards 2 -->
          <div class="con2-card">
            <div class="con2-card-img con2-card-img2"></div>
            <div class="con2-card-text">
              <div class="con2-card-heading">
                <h3>India</h3>
                <span>$299.00/2days</span>
              </div>
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Tempore nisi accusamus sequi est nesciunt
                perferendis et itaque ad assumenda cumque.</p>
              <div class="con2-card-rating">
                <div class="con2-rating">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <a href="../booking/booking.php"><button type="button">Booking now</button></a>
              </div>
            </div>
          </div>
          <!-- cards 3 -->
          <div class="con2-card">
            <div class="con2-card-img con2-card-img3"></div>
            <div class="con2-card-text">
              <div class="con2-card-heading">
                <h3>Thailand</h3>
                <span>$299.00/2days</span>
              </div>
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Tempore nisi accusamus sequi est nesciunt
                perferendis et itaque ad assumenda cumque.</p>
              <div class="con2-card-rating">
                <div class="con2-rating">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <a href="../booking/booking.php"><button type="button">Booking now</button></a>
              </div>
            </div>
          </div>
          <!-- cards 4 -->
          <div class="con2-card">
            <div class="con2-card-img con2-card-img4"></div>
            <div class="con2-card-text">
              <div class="con2-card-heading">
                <h3>Indonesia</h3>
                <span>$299.00/2days</span>
              </div>
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Tempore nisi accusamus sequi est nesciunt
                perferendis et itaque ad assumenda cumque.</p>
              <div class="con2-card-rating">
                <div class="con2-rating">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <a href="../booking/booking.php"><button type="button">Booking now</button></a>
              </div>
            </div>
          </div>
          <!-- cards 5 -->
          <div class="con2-card">
            <div class="con2-card-img con2-card-img5"></div>
            <div class="con2-card-text">
              <div class="con2-card-heading">
                <h3>Taiwan</h3>
                <span>$299.00/2days</span>
              </div>
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Tempore nisi accusamus sequi est nesciunt
                perferendis et itaque ad assumenda cumque.</p>
              <div class="con2-card-rating">
                <div class="con2-rating">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <a href="../booking/booking.php"><button type="button">Booking now</button></a>
              </div>
            </div>
          </div>
          <!-- cards 6 -->
          <div class="con2-card">
            <div class="con2-card-img con2-card-img6"></div>
            <div class="con2-card-text">
              <div class="con2-card-heading">
                <h3>Singapore</h3>
                <span>$299.00/2days</span>
              </div>
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Tempore nisi accusamus sequi est nesciunt
                perferendis et itaque ad assumenda cumque.</p>
              <div class="con2-card-rating">
                <div class="con2-rating">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <a href="../booking/booking.php"><button type="button">Booking now</button></a>
              </div>
            </div>
          </div>

        </div>
        <a href="./packages_more.php"><button class="con2-button" type="button">Discover more</button></a>
      </div>
    </div>

    <!-- container 3 -->
    <div class="container-3"></div>
    <!-- container 4 -->
    <div class="container-4">
      <div class="con4-div">
        <div class="con4-div-text">
          <h1>Popular Destination</h1>
          <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Pariatur aliquam doloribus <br> molestiae
            repudiandae cum totam, vel eligendi maxime perspiciatis modi?</p>
        </div>
        <div class="con4-div-section">
          <div class="con4-div-left">
            <div class="con4-left-cards">
              <h2>Perfect | Tips</h2>
              <h1>9 Popular Travel Destination on sale in 2024</h1>
              <hr>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam laboriosam provident consequatur
                tenetur excepturi enim iure cum exercitationem sequi Aperiam laboriosam provident consequatur tenetur
                excepturi enim iure cum exercitationem sequi nobis?</p>
              <button type="button">Read More</button>
            </div>
            <div class="con4-left-cards">
              <h2>Perfect | Tips</h2>
              <h1>9 Popular Travel Destination on sale in 2024</h1>
              <hr>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam laboriosam sequi nobis? Lorem ipsum
                dolor sit amet, consectetur adipisicing elit. Aperiam laboriosam provident consequatur tenetur excepturi
                enim iure cum exercitationem sequi nobis?</p>
              <button type="button">Read More</button>
            </div>
          </div>
          <div class="con4-div-right">
            <div class="con4-div-right-img"></div>
            <div class="con4-div-right-text">
              <div class="con4-right-card-text">
                <h2>Perfect | Tips</h2>
                <h1>9 Popular Travel Destination on sale in 2024</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam laboriosam provident consequatur
                  tenetur excepturi enim iure cum exercitationem sequi Aperiam laboriosam provident consequatur tenetur
                  excepturi enim iure cum exercitationem sequi nobis?</p>
                <button type="button">Read More</button>
              </div>
            </div>
          </div>
        </div>
        <button class="con2-button" type="button">View more</button>
      </div>
    </div>
    <!-- container 5 -->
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
    <div class="container-7" id="contact">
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