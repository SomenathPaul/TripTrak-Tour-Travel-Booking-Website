<?php
session_start();
$name = @$_SESSION['name'];
$email = @$_SESSION['email'];
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="tab icon" href="../imgs/admin-icon.png">
    <title><?php echo $name ?> - TripTrak</title>
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</head>

<body>
    <!--  -->
    <div class="container-fluid d-flex flex-column gap-2 align-items-center justify-content-center bg-light my-3">
        <div class="upload-img d-flex flex-column">
            <img src="../imgs/admin-icon.png" alt="" style="width:50px; margin-right:5px;" class="my-1">

            <?php if ($name): ?>
                <a href="./user_settings.php" target="_blank" style="margin-left: 30px; margin-top:-30px;"><img
                        src="./setting.png"
                        style="width:20px; background: whitesmoke; border-radius: 50%; box-shadow: 0 0 10px grey"></a>
            <?php else: ?>
                <a href="#"
                    style="margin-left: 30px; margin-top:-30px; width:24px; text-align:center; color:white; text-decoration:none; font-weight:800; background: red; border-radius: 50%; box-shadow: 0 0 10px grey">!</a>
            <?php endif; ?>
        </div>
        <h4 class="fw-bolder text-primary">Welcome, <?php echo $name; ?> </h4>
        <p class="text-secondary"><?php echo $email; ?> (<a href="../SignupLogIn/logout.php"
                style="text-decoration: none;;">Logout</a>)</p>
        <h1 class="p-3 bg-secondary text-light mh-auto w-100" style="text-align: center;">Bookings</h1>
        <div class="booking-cards d-flex flex-wrap gap-4 align-items-center justify-content-center">
            <?php

            include("../database/database.php");

            if (!isset($_SESSION['email'])) {
                die("You must be logged in to view this page.");
            }



            if ($connection->connect_error) {
                die("Connection failed: " . $connection->connect_error);
            }

            // Fetch data for the logged-in user's email safely
            $sql = "SELECT * FROM booking WHERE email = '$email'";
            $result = $connection->query($sql);

            if (!$result) {
                die("Invalid query: " . $connection->error);
            }

            while ($row = $result->fetch_assoc()) {
                echo "<div class='card mx-1' style='width: 18rem;'>
            <img src='../imgs/con2-3.jpg' class='card-img-top' alt='...'>
            <div class='card-body'>
                <h5 class='card-title d-flex'>" . htmlspecialchars($row["destination"]) . "<p class='text-secondary mx-3'>[" . $row['departure_date'] . "]</p></h5>
                <p class='card-title text-primary'>" . htmlspecialchars($row["email"]) . "</p>
                <div class='d-flex'>
                    <span class='card-title'>" . htmlspecialchars($row["country"]) . "</span>
                    <p class='card-title mx-2'>(Adults: " . htmlspecialchars($row["num_adults"]) . " Children: " . htmlspecialchars($row["num_children"]) . ")</p>
                </div>
                <div class='d-flex'>
                    <a href='#' class='btn btn-success'>See Details</a>
                    <a href='#' class='btn btn-danger mx-1'>Cancel Booking</a>
                </div>
            </div>
        </div>";
            }
            ?>


        </div>
    </div>

</body>

</html>