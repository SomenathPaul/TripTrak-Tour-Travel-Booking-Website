<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!--  -->

  <title>Admin Panel - TripTrak</title>
  <link rel="tab icon" href="./tab-logo.png" type="image/png" />
  <link rel="stylesheet" href="dashboard.css" />
  <!-- bootstrap cdn -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <!-- font awesome -->
  <script src="https://kit.fontawesome.com/fa3dd976de.js" crossorigin="anonymous"></script>
</head>

<body>
  <div class="main">
    <div class="sidebar bg-dark ">
      <h1 style="color:white; margin-bottom:40px;"><span style="color:orange">Trip</span>Trak</h1>

      <!-- buttons -->
      <ul class="sidebar-list list-group bg-dark">
        <li style="background-color: #5b5b5b88;"><a href="#">Dashboard<i class="fa-solid fa-caret-right mx-2"></i></a>
        </li>
        <hr>
        <li><a href="./registration.php">Registrations</a></li>
        <hr>
        <li><a href="./bookingStatus.php">Booking Status</a></li>
        <hr>
        <li><a href="./packages.php">Packages</a></li>
        <hr>
        <li><a href="./blogs.php">Blogs</a></li>
        <hr>
        <li><a href="./contact_massages.php">Contact Massages</a></li>
      </ul>

      <!-- Default dropup button -->
      <div class="btn-group dropup" style="margin-top:140px">
        <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="../admin-icon.png" alt="admin" style="width:30px">
        </button>
        <ul class="dropdown-menu dropdown-menu-dark">
          <!-- Dropdown menu links -->
          <li><a class="dropdown-item" href="admin_account.php">Account</a></li>
          <li><a class="dropdown-item" href="admin_login.php">Logout</a></li>
          <li>
            <hr class="dropdown-divider">
          </li>
          <li><a class="dropdown-item" href="./settings.php">Settings</a></li>
        </ul>
      </div>
    </div>

    <!-- ---------------------------------------------------------- -->
    <div class="content">
      <!-- navbar -->
      <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">Dashboard</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
            aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarScroll">
            <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px">
              <li class="nav-item">
                <a class="nav-link active btn btn-primary text-white" aria-current="page"
                  href="./contact_massages.php"><i class="fa-solid fa-comment-dots mx-1"></i>Messages</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Link</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  Link
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="#">Action</a></li>
                  <li>
                    <a class="dropdown-item" href="#">Another action</a>
                  </li>
                  <li>
                    <hr class="dropdown-divider" />
                  </li>
                  <li>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a class="nav-link disabled" aria-disabled="true">Link</a>
              </li>
            </ul>
            <form class="d-flex" role="search">
              <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
              <button class="btn btn-outline-success" type="submit">
                Search
              </button>
            </form>
          </div>
        </div>
      </nav>
      <!-- navbar end -->


      <div class="content-bar">
        <!-- tree -->
        <div aria-label="breadcrumb" style="margin: 20px;">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="#">Analytics</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data</li>
          </ol>
        </div>
        <!-- tree end -->
        <!-- analysis box -->
        <div class="analysis-box d-flex flex-wrap mt-5 mx-2">
          <div class="card bg-danger m-3" style="width: 15rem">
            <div class="card-body text-white">
              <h5 class="card-title">Number of Users</h5>
              <h1>
                <?php

                include("../../database/database.php"); // Ensure this path is correct
                
                // SQL query to count the number of rows in the table
                $sql = "SELECT COUNT(*) as total_rows FROM signup"; // Replace with your actual table name
                $result = $connection->query($sql);

                // Check if the query was successful
                if ($result) {
                  // Fetch the result
                  $row = $result->fetch_assoc();
                  echo $row['total_rows'];
                } else {
                  echo "offline";
                }

                // Close connection
                $connection->close();

                ?>
              </h1>
              <a href="#"><button type="button" class="btn btn-light">
                  View list
                </button></a>
            </div>
          </div>
          <!--  -->
          <div class="card bg-primary m-3" style="width: 15rem">
            <div class="card-body text-white">
              <h5 class="card-title">Total booking</h5>
              <h1>
                <?php

                include("../../database/database.php"); // Ensure this path is correct
                
                // SQL query to count the number of rows in the table
                $sql = "SELECT COUNT(*) as total_rows FROM booking"; // Replace with your actual table name
                $result = $connection->query($sql);

                // Check if the query was successful
                if ($result) {
                  // Fetch the result
                  $row = $result->fetch_assoc();
                  echo $row['total_rows'];
                } else {
                  echo "offline";
                }

                // Close connection
                $connection->close();

                ?>
              </h1>
              <a href="#"><button type="button" class="btn btn-light">
                  View list
                </button></a>
              <!-- <a href="#" class="card-link">Another link</a> -->
            </div>
          </div>
          <!--  -->
          <div class="card bg-success m-3" style="width: 15rem">
            <div class="card-body text-white">
              <h5 class="card-title">Active booking</h5>
              <h1>
                <?php

                include("../../database/database.php"); // Ensure this path is correct
                
                // SQL query to count the number of rows in the table
                $sql = "SELECT COUNT(*) as total_rows FROM booking"; // Replace with your actual table name
                $result = $connection->query($sql);

                // Check if the query was successful
                if ($result) {
                  // Fetch the result
                  $row = $result->fetch_assoc();
                  echo $row['total_rows'];
                } else {
                  echo "offline";
                }

                // Close connection
                $connection->close();

                ?>
              </h1>
              <!-- <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6> -->
              <a href="#"><button type="button" class="btn btn-light">
                  View list
                </button></a>
              <!-- <a href="#" class="card-link">Another link</a> -->
            </div>
          </div>
          <!--  -->
          <div class="card bg-dark m-3" style="width: 15rem">
            <div class="card-body text-white">
              <h5 class="card-title">Total Earning</h5>
              <h1>$
                <?php

                include("../../database/database.php"); // Ensure this path is correct
                
                $sql = "SELECT SUM(booking_price) AS total_price FROM booking"; // Replace with your actual table name
                $result = $connection->query($sql);

                // Check if the query was successful
                if ($result) {
                  // Fetch the result
                  $row = $result->fetch_assoc();
                  // Check if total_price is null (in case there are no rows)
                  $totalPrice = $row['total_price'] !== null ? $row['total_price'] : 0;
                  echo $totalPrice;
                } else {
                  echo "offline";
                }

                // Close connection
                $connection->close();

                ?>
              </h1>
              <!-- <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6> -->
              <a href="#"><button type="button" class="btn btn-light">
                  View Details
                </button></a>
              <!-- <a href="#" class="card-link">Another link</a> -->
            </div>
          </div>
          <!--  -->
        </div>
        <!-- progress total/active booking -->
        <div class="progress mx-4" role="progressbar" aria-label="Basic example" aria-valuenow="25" aria-valuemin="0"
          aria-valuemax="100">
          <div class="progress-bar" style="width: 25%"></div>
        </div>
        <!-- progress total/active booking end -->

        <!-- total user -->
        <div class="total-user">
          <h1>User details</h1>
          <ul class="user-details p-3">
            <?php
            include("../../database/database.php");

            if ($connection->connect_error) {
              die("Connection failed: " . $connection->connect_error);
            }

            // read data from each row
            $sql = "SELECT * FROM signup";
            $result = $connection->query($sql);

            if (!$result) {
              die("Invalid query: " . $connection->connect_error);
            }
            $n = 1;
            while ($row = $result->fetch_assoc()) {
              echo "<li class='user-signup-data'> {$n}. 
                        <p class='fw-bold text-secondary'>" . $row["name"] . "</p>
                        <p class='user-signup-data-email'>" . $row["email"] . "</p>
                        <a class='btn btn-dark btn-sm' href='registration.php'>See Details</a>
                    </li><hr>";
              $n++;
            }
            ?>
          </ul>
        </div>
        <!-- total user end -->
        <!-- booking -->
        <div class="total-user">
          <h1>User Bookings</h1>
          <ul class="user-details p-3 bg-light">
            <?php
            include("../../database/database.php");

            if ($connection->connect_error) {
              die("Connection failed: " . $connection->connect_error);
            }

            // read data from each row
            $sql = "SELECT * FROM booking";
            $result = $connection->query($sql);

            if (!$result) {
              die("Invalid query: " . $connection->connect_error);
            }
            $n = 1;
            while ($row = $result->fetch_assoc()) {
              echo "<li class='user-signup-data'> {$n}. 
                        <p class='fw-bold text-secondary'>" . $row["name"] . "</p>
                        <p class='user-signup-data-email'>" . $row["email"] . "</p>
                        <p class='user-signup-data-email text-dark'>" . $row["departure_date"] . "</p>
                        <p class='user-signup-data-email text-success'>" . $row["destination"] . "</p>
                        <p class='user-signup-data-email text-danger'>" . $row["payment_status"] . "</p>
                        <p class='user-signup-data-email text-dark'>" . $row["booking_date"] . "</p>
                        <a class='btn btn-dark btn-sm' href='bookingStatus.php'>See Details</a>
                    </li><hr>";
              $n++;
            }
            ?>
          </ul>
        </div>


        <!-- Footer 2 - Bootstrap Brain Component -->
        <footer class="footer">


          <!-- Copyright - Bootstrap Brain Component -->
          <div class="bg-light py-4 py-md-5 py-xl-8 border-top border-light-subtle">
            <div class="container overflow-hidden">
              <div class="row gy-4 gy-md-0 align-items-md-center">
                <div class="col-xs-12 col-md-7 order-1 order-md-0">
                  <div class="copyright text-center text-md-start">
                    &copy; 2024. All Rights Reserved.
                  </div>
                  <div class="credits text-secondary text-center text-md-start mt-2 fs-8">
                    Built by <a href="https://bootstrapbrain.com/"
                      class="link-secondary text-decoration-none">TripTrak</a> with <span
                      class="text-primary">&#9829;</span>
                  </div>
                </div>

                <div class="col-xs-12 col-md-5 order-0 order-md-1">
                  <div class="social-media-wrapper">
                    <ul class="list-unstyled m-0 p-0 d-flex justify-content-center justify-content-md-end">
                      <li class="me-3">
                        <a href="#!" class="link-dark link-opacity-75-hover">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            class="bi bi-facebook" viewBox="0 0 16 16">
                            <path
                              d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                          </svg>
                        </a>
                      </li>
                      <li class="me-3">
                        <a href="#!" class="link-dark link-opacity-75-hover">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            class="bi bi-youtube" viewBox="0 0 16 16">
                            <path
                              d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.007 2.007 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.007 2.007 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31.4 31.4 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.007 2.007 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A99.788 99.788 0 0 1 7.858 2h.193zM6.4 5.209v4.818l4.157-2.408L6.4 5.209z" />
                          </svg>
                        </a>
                      </li>
                      <li class="me-3">
                        <a href="#!" class="link-dark link-opacity-75-hover">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            class="bi bi-twitter" viewBox="0 0 16 16">
                            <path
                              d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z" />
                          </svg>
                        </a>
                      </li>
                      <li class="">
                        <a href="#!" class="link-dark link-opacity-75-hover">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            class="bi bi-instagram" viewBox="0 0 16 16">
                            <path
                              d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z" />
                          </svg>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </footer>





      </div>
    </div>
  </div>

  <!-- script -->
  <script src="./dashboard.js"></script>

</body>

</html>