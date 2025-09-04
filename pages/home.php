<?php
session_start();
$user = @$_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home - TripTrek</title>
  <link rel="icon" href="../imgs/logo.png" type="image/png" />
  <link rel="stylesheet" href="../styles/home.css" />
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
    /* appears on top */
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
              <li><a href="../pages/packages.php">Package</a></li>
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
            <!-- live search -->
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
            <li class="nav-user-account"><?php
            if (!$user) {
              echo '<div id="signup-login-btn"><a href="../SignupLogin/signup.php">Sign Up</a>  |  <a href="../SignupLogin/login.php">Login</a></div>';
            } else {
              echo '<a href="../UserPanel/user.php"><img src="../imgs/admin-icon.png" alt="" style="width:20px; margin-right:5px;">Welcome, ' . $user . '</a>';
            }
            ?></li>
          </ul>

        </div>
      </nav>

      <div class="banner-items">
        <h1>Book <span style="color:orange;">your</span> <br />Trip now.</h1>
        <p>
          Explore the world with what you love beautiful <br />
          nature beauty.
        </p>
        <ul class="banner-item">
          <li>
            <select name="" id="">
              <option value="">Location</option>
            </select>
          </li>
          <li>
            <select name="" id="">
              <option value="">Date</option>
            </select>
          </li>
          <li>
            <select name="" id="">
              <option value="">People</option>
            </select>
          </li>
          <li><button>Explore now</button></li>
        </ul>
        <p><span>Popular price:</span> Ball, india, Rome, Paris.</p>
      </div>
    </div>
    <!-- Container 2 -->
    <div class="container-2">
      <div class="con2-div">
        <h1>Explore new worlds with <br />exotic natural scenery</h1>
        <p>Explore the worlds with what you love beautiful natural beauty.</p>
        <div class="con2-left-right-bars">
          <i class="fa-solid fa-angle-left"></i>
          <i class="fa-solid fa-angle-right"></i>
        </div>
        <div class="con2-img">
          <div class="con2-img-card">
            <img src="../imgs/con2-1.jpg" alt="" />
            <div class="con2-img-card-text">
              <h3>Family Trip</h3>
              <p>
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Quas, libero.
              </p>
            </div>
          </div>
          <div class="con2-img-card">
            <img src="../imgs/con2-2.jpg" alt="" />
            <div class="con2-img-card-text">
              <h3>Family Trip</h3>
              <p>
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Quas, libero.
              </p>
            </div>
          </div>
          <div class="con2-img-card">
            <img src="../imgs/con2-3.jpg" alt="" />
            <div class="con2-img-card-text">
              <h3>Family Trip</h3>
              <p>
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Quas, libero.
              </p>
            </div>
          </div>
          <div class="con2-img-card">
            <img src="../imgs/con2-4.jpg" alt="" />
            <div class="con2-img-card-text">
              <h3>Family Trip</h3>
              <p>
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Quas, libero.
              </p>
            </div>
          </div>
          <div class="con2-img-card">
            <img src="../imgs/con2-5.jpg" alt="" />
            <div class="con2-img-card-text">
              <h3>Family Trip</h3>
              <p>
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Quas, libero.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- container 3 -->
    <div class="container-3">
      <div class="con3-div">
        <h1>Why choose Us?</h1>
        <p>our service has been trusted by world travelers.</p>
        <div class="con3-left-right-bars">
          <i class="fa-solid fa-angle-left"></i>
          <i class="fa-solid fa-angle-right"></i>
        </div>
        <div class="con3-img">
          <div class="con3-img-card">
            <i class="fa-brands fa-servicestack"></i>
            <div class="con3-img-card-text">
              <h3>Best Service</h3>
              <p>
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Quas, libero.
              </p>
            </div>
            <button>Learn more <i class="fa-solid fa-right-long"></i></button>
          </div>
          <div class="con3-img-card">
            <i class="fa-solid fa-circle-dollar-to-slot"></i>
            <div class="con3-img-card-text">
              <h3>Price Guarantee</h3>
              <p>
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Quas, libero.
              </p>
            </div>
            <button>Learn more <i class="fa-solid fa-right-long"></i></button>
          </div>
          <div class="con3-img-card">
            <i class="fa-solid fa-award"></i>
            <div class="con3-img-card-text">
              <h3>Handpicked Hotels</h3>
              <p>
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Quas, libero.
              </p>
            </div>
            <button>Learn more <i class="fa-solid fa-right-long"></i></button>
          </div>
        </div>
      </div>
    </div>

    <!-- container 4 -->
    <div class="container-4">
      <div class="con4-div">
        <h1>Our tour partner</h1>
        <p>
          Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta quasi
          soluta amet officiis similique hic adipisci.
        </p>
        <div class="con4-img">
          <img src="../imgs/con4-1.png" alt="" />
          <img src="../imgs/con4-2.png" alt="" />
          <img src="../imgs/con4-3.png" alt="" />
          <img src="../imgs/con4-4.png" alt="" />
          <img src="../imgs/con4-5.png" alt="" />
        </div>
      </div>
    </div>

    <!-- container 5 -->
    <div class="container-5">
      <div class="con5-div">
        <h4>testimonial</h4>
        <h1>What our clint say</h1>
        <p>
          Create a visual identity for your company and a <br />overall brand
        </p>
        <div class="con5-left-right-bars">
          <i class="fa-solid fa-angle-left"></i>
          <i class="fa-solid fa-angle-right"></i>
        </div>
        <div class="con5-img">
          <div class="con5-img-card">
            <img src="../imgs/con5-1.jpg" alt="" />
            <div class="con3-img-card-text">
              <h3>Sara Jay</h3>
              <p>Traveller</p>
            </div>
            <div class="five-star">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
            </div>
            <p>
              Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ea
              minus quibusdam, aspernatur, voluptate maiores quam molestias
              ullam commodi laudantium laborum, nobis esse labore neque vero.
            </p>
          </div>
          <div class="con5-img-card">
            <img src="../imgs/con5-2.jpg" alt="" />
            <div class="con3-img-card-text">
              <h3>Sara Jay</h3>
              <p>Traveller</p>
            </div>
            <div class="five-star">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-regular fa-star-half-stroke"></i>
            </div>
            <p>
              Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ea
              minus quibusdam, aspernatur, voluptate maiores quam molestias
              ullam commodi laudantium laborum, nobis esse labore neque vero.
            </p>
          </div>
          <div class="con5-img-card">
            <img src="../imgs/con5-3.jpg" alt="" />
            <div class="con3-img-card-text">
              <h3>Sara Jay</h3>
              <p>Traveller</p>
            </div>
            <div class="five-star">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
            </div>
            <p>
              Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ea
              minus quibusdam, aspernatur, voluptate maiores quam molestias
              ullam commodi laudantium laborum, nobis esse labore neque vero.
            </p>
          </div>
          <div class="con5-img-card">
            <img src="../imgs/con5-4.jpg" alt="" />
            <div class="con3-img-card-text">
              <h3>Sara Jay</h3>
              <p>Traveller</p>
            </div>
            <div class="five-star">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-regular fa-star-half-stroke"></i>
              <i class="fa-regular fa-star"></i>
            </div>
            <p>
              Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ea
              minus quibusdam, aspernatur, voluptate maiores quam molestias
              ullam commodi laudantium laborum, nobis esse labore neque vero.
            </p>
          </div>
          <div class="con5-img-card">
            <img src="../imgs/con5-5.jpg" alt="" />
            <div class="con3-img-card-text">
              <h3>Sara Jay</h3>
              <p>Traveller</p>
            </div>
            <div class="five-star">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-regular fa-star-half-stroke"></i>
              <i class="fa-regular fa-star"></i>
            </div>
            <p>
              Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ea
              minus quibusdam, aspernatur, voluptate maiores quam molestias
              ullam commodi laudantium laborum, nobis esse labore neque vero.
            </p>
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
  <script src="../js/user.js"></script>
  <!-- font awesome -->
  <script src="https://kit.fontawesome.com/fa3dd976de.js" crossorigin="anonymous"></script>

  <!-- live search bar -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="../js/live-search.js"></script>
</body>

</html>