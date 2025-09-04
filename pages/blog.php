<?php
session_start();
$user = @$_SESSION['name'];
$email = @$_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blog - TripTrek</title>
  <link rel="icon" href="../imgs/logo.png" type="image/png" />
  <link rel="stylesheet" href="../styles/blog.css" />
</head>
<style>
  /* blogs section */
  .blogs-section {
    min-height: 10vh;
    max-height: 100vh;
    background-color: ghostwhite;
  }

  .blogs-section h1 {
    font-family: system-ui;
    font-weight: 700;
    color: blueviolet;
    margin-bottom: 20px;
  }

  .blogs {
    display: flex;
    flex-wrap: flex-wrap;
    gap: 20px;
  }

  .blog {
    list-style: none;
    background-color: lightgrey;
    width: 20rem;
    height: 20rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    justify-content: center;
    gap: 1rem;
    padding: 10px;
  }

  .heading {
    font-size: 19px;
    font-family: system-ui;
    font-weight: 700;
  }

  .description {
    font-weight: 300;
    font-size: 13px;
  }

  .blogs-btn {
    font-weight: 700;
    background: blue;
    padding: 5px 10px;
    border-radius: 10px;
  }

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
              <li><a href="../pages/about.php">About</a></li>
              <li><a href="#">Blog</a></li>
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
            <li><a href="#">Blog</a></li>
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
        <h1>Travel Stories For <br>Now and the Future </h1>
        <div class="con1-banner-icons">
          <p><i class="fa-solid fa-user"></i>Hasmar</p>
          <p><i class="fa-solid fa-calendar-days"></i>January 10, 2025</p>
          <p><i class="fa-regular fa-folder-open"></i>Stories and Tips</p>
        </div>
      </div>
    </div>


    <!-- blogs section -->
    <div class="blogs-section" style="padding:80px;">
      <h1>Blogs</h1>
      <ul class="blogs">
        <?php
        include("../database/database.php");

        if ($connection->connect_error) {
          die("Connection failed: " . $connection->connect_error);
        }

        // read data from each row
        $sql = "SELECT * FROM blogs";
        $result = $connection->query($sql);

        if (!$result) {
          die("Invalid query: " . $connection->connect_error);
        }
        $n = 1;
        while ($row = $result->fetch_assoc()) {
          echo "<li class='blog'> 
                        <p class='heading'>" . $row["heading"] . "</p>
                        <p class='description'>" . $row["description"] . "</p>
                        <a class='blogs-btn' href='read_blog.php'>Read Now</a>
                    </li>";
          $n++;
        }
        ?>
      </ul>
    </div>

    <!-- Container 2 -->
    <div class="container-2">
      <div class="con2-left-div">
        <div class="con2-left-img1"></div>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ipsa nisi temporibus fugiat ad saepe, eaque,
          maiores atque quisquam dolores aliquam quibusdam! Consectetur corrupti dolore quia sequi omnis laborum nobis?
          Itaque, aut dignissimos! Veniam ex cupiditate nulla repellat praesentium voluptatum esse earum doloribus amet
          dolore, reprehenderit, quae, rem at optio recusandae. Lorem ipsum, dolor sit amet consectetur adipisicing
          elit. Ipsa nisi temporibus fugiat ad saepe, eaque, maiores atque quisquam dolores aliquam quibusdam!
          Consectetur corrupti dolore quia sequi omnis laborum nobis? Itaque, aut dignissimos! Veniam ex cupiditate
          nulla repellat praesentium voluptatum esse earum doloribus amet dolore, reprehenderit, quae, rem at optio
          recusandae.</p>
        <h1>Rice Terraces, Tegallalang</h1>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ipsa nisi temporibus fugiat ad saepe, eaque,
          maiores atque quisquam dolores aliquam quibusda sequi omnis laborum nobis? Itaque, aut dignissimos! Veniam ex
          cupiditate nulla repellat praesentium voluptatum esse earum doloribus amet dolore, reprehenderit, quae, rem at
          optio recusandae.</p>
        <div class="con2-left-img2"></div>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ipsa nisi temporibus fugiat ad saepe, eaque,
          maiores atque quisquam dolores aliquam quibusdam! Consectetur corrupti dolore quia sequi omnis laborum nobis?
          Itaque, aut dignissimos! Veniam ex cupiditate nulla repellat praesentium voluptatum esse earum doloribus amet
          dolore, reprehenderit, quae, rem at optio recusandae. Lorem ipsum, dolor sit amet consectetur adipisicing
          elit. Ipsa nisi temporibus fugiat ad saepe, eaque, maiores atque quisquam dolores aliquam quibusdam!
          Consectetur corrupti dolore quia sequi omnis laborum nobis? Itaque, aut dignissimos! Veniam ex cupiditate
          nulla repellat praesentium voluptatum esse earum doloribus amet dolore, reprehenderit, quae, rem at optio
          recusandae.</p>
        <div class="con2-left-tags">
          <p>Tags: <b>Destination, Travel</b></p>
          <p>Share This:
            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-linkedin"></i>
            <i class="fa-brands fa-square-twitter"></i>
          </p>
        </div>
        <hr>
      </div>
      <div class="con2-right-div">
        <!-- div 1 -->
        <div class="con2-right-div1">
          <h1>Recent Post</h1>
          <div class="con2-right-div1-card">
            <img src="../imgs/blog/con2-card1.jpg" alt="">
            <div class="con2-right-div1-card-text">
              <h3>Travel Stories for Now and the Future</h3>
              <p>14 Dec 2022</p>
            </div>
          </div>
          <div class="con2-right-div1-card">
            <img src="../imgs/blog/con2-card2.jpg" alt="">
            <div class="con2-right-div1-card-text">
              <h3>9 Popular Travel Destintion on Sale in 2022</h3>
              <p>14 Dec 2022</p>
            </div>
          </div>
          <div class="con2-right-div1-card">
            <img src="../imgs/blog/con2-card3.jpg" alt="">
            <div class="con2-right-div1-card-text">
              <h3>How Are We Going to Travel in 2022?</h3>
              <p>14 Dec 2022</p>
            </div>
          </div>
        </div>
        <!-- div 2 -->
        <div class="con2-right-div2">
          <h1>Catagories</h1>
          <p><i class="fa-solid fa-arrow-right-long"></i>Travel</p>
          <hr>
          <p><i class="fa-solid fa-arrow-right-long"></i>Tips</p>
          <hr>
          <p><i class="fa-solid fa-arrow-right-long"></i>Stories</p>
          <hr>
          <p><i class="fa-solid fa-arrow-right-long"></i>Destination</p>
          <hr><br>
          <span>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Perferendis, laboriosam. Alias ea aut in
            voluptas praesentium ab eaque excepturi vel nam. Consectetur quam quidem culpa tempora, perspiciatis et
            quibusdam iste!</span>
        </div>
        <!-- div 3 -->
        <div class="con2-right-div3">
          <h1>Have Any Question?</h1>
          <p>Do not hesitage to give us a call. We are an expert team and we are happy to talk to you.</p>
          <p><i class="fa-solid fa-phone"></i> +97 888 8888</p>
          <p><i class="fa-solid fa-envelope"></i> info@traveller.com</p>
        </div>
      </div>
    </div>
  </div>

  <!-- container 3 -->
  <div class="container-3">
    <h1>Leave a Reply</h1>
    <p>Your email address will not be published. Required fields are marked *</p>
    <form class="con3-form" action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
      <label for="comment">Comment *</label>
      <textarea type="text" name="comment" placeholder="What's your Opinion" required></textarea>
      <label for="name">Name *</label>
      <input type="text" name="name" value="<?php echo $user ?>" required>
      <label for="email">Email *</label>
      <input style="background:lightgrey;" type="email" name="user_email" value="<?php echo $email ?>" readonly>
      <label for="website">Website</label>
      <input type="url" name="website" placeholder="https://www.example.com/">
      <div class="con3-checkbox">
        <input type="checkbox" required>
        <p>Save my name, email, and website in this browser for the next time I comment.</p>
      </div>
      <button type="submit" name="submit">Post Comment</button>
    </form>
  </div>
  <!-- container 4 -->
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

<?php

include("database.php");
if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $user_email = $_POST['user_email'];
  $comment = $_POST['comment'];
  $website = $_POST['website'];

  $query = mysqli_query($connection, "INSERT INTO comments (name, email, comment, website) VALUES ('$name','$user_email','$comment','$website')");

  if ($query) {
    echo "<script type='text/javascript'>
                alert('Message sent successfully!');
            </script>";
  } else {
    echo "<script type='text/javascript'>
        alert('Something went wrong. Please try again.');
    </script>";
  }
  $connection->close();
}

?>