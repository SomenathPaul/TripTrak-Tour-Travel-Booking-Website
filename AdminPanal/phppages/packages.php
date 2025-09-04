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
<style>
  .tour-place-data-hover td,
  tbody {
    text-align: center;
  }

  .tour-place-data-hover td:hover {
    background-color: gainsboro;
  }
</style>

<body>
  <div class="main">
    <div class="sidebar bg-dark ">
      <h1 style="color:white; margin-bottom:40px;"><span style="color:orange">Trip</span>Trak</h1>

      <!-- buttons -->
      <ul class="sidebar-list list-group bg-dark">
        <li><a href="./dashboard.php">Dashboard</a></li>
        <hr>
        <li><a href="./registration.php">Registrations</a></li>
        <hr>
        <li><a href="./bookingStatus.php">Booking Status</a></li>
        <hr>
        <li style="background-color: #5b5b5b88;"><a href="#">Packages<i class="fa-solid fa-caret-right mx-2"></i></a>
        </li>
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
          <a class="navbar-brand" href="#">Packages</a>


          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
            aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarScroll">
            <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px">
              <li class="nav-item">
                <a class="nav-link active btn btn-success text-white" aria-current="page"
                  href="./packages_insert.php">Add Place<i class="fa-solid fa-plus ms-1"></i></a>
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
        <table class="table m-3">
          <tbody>
            <tr>
              <td>Serial No.</td>
              <td>Name</td>
              <td>Country</td>
              <td>Description</td>
              <td>Per Day Cost</td>
            </tr>
          </tbody>

          <tbody>
            <?php
            include("../../database/database.php");

            if ($connection->connect_error) {
              die("Connection failed: " . $connection->connect_error);
            }

            // read data from each row
            $sql = "SELECT * FROM tour_places";
            $result = $connection->query($sql);

            if (!$result) {
              die("Invalid query: " . $connection->connect_error);
            }
            $serial_no = 1;
            while ($row = $result->fetch_assoc()) {
              echo "<tr class='tour-place-data-hover'>
                        <td>$serial_no</td>
                        <td class='tour-place-data-name fw-semibold'>" . $row["place_name"] . "</td>
                        <td class='tour-place-data-country bg-light'>" . $row["country"] . "</td>
                        <td class='tour-place-data-description text-secondary'>" . $row["description"] . "</td>
                        <td class='tour-place-data-PerDayCost text-success fw-semibold'> $ " . $row["per_day_cost"] . "</td>
                        <td>
              <a class='btn btn-primary btn-sm mb-1' href='packages_update.php?id=" . $row["id"] . "'>Update</a> 
              <a class='btn btn-danger btn-sm' href='packages_delete.php?id=" . $row["id"] . "'>Delete</a> 
              </td>
                    </tr>";
              $serial_no++;
            }
            ?>
          </tbody>
        </table>

      </div>


    </div>
  </div>

  <!-- script -->
  <script src="./dashboard.js"></script>

</body>

</html>