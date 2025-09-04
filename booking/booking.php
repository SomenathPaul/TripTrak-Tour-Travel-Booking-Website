<?php
session_start();
$name = @$_SESSION['name'];
$email = @$_SESSION['email'];

if ($name == '') {
    die("<div class='nobooking' style='font-family: system-ui; text-align: center;'>
        <h2>:(</h2>
        <h1 style='text-align: center;'>Your must login to book your tour!</h1>
        <div style='color:white;'>
        <a href='../pages/packages.php' style='background:#006991; padding:5px; color:white; text-decoration: none; border-radius: 4px;'>Go Back</a>
        <a href='../SignupLogIn/login.php' style='background:#00a211; padding:5px; color:white; text-decoration: none; border-radius: 4px;'>Login</a>
        <a href='../SignupLogIn/signup.php' style='background:#012d6c; padding:5px; color:white; text-decoration: none; border-radius: 4px;'>Sign Up</a></div>
    </div>");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Booking Form</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            background: url("./back.jpg");
            background-position: center;
            background-size: cover;
            color: white;
        }

        .form-container {
            margin-top: 50px;
            background-color: #ffffff1e;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-heading {
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #007bff;
        }

        .form-group label {
            font-weight: 500;
        }

        .row .col-md-6 {
            margin-bottom: 15px;
        }

        .btn:disabled {
            cursor: not-allowed;
            opacity: 0.5;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="form-container col-md-8 offset-md-2">
            <h2 class="form-heading text-center">Travel Booking Form</h2>
            <form id="travelForm" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">

                <!-- Full Name -->
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo $name; ?>"
                        readonly>
                </div>

                <!-- Email and Phone Number -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                value="<?php echo $email; ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                placeholder="Enter your phone number" required>
                        </div>
                    </div>
                </div>

                <!-- Travel Dates -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="departure_date">Departure Date</label>
                            <input type="date" class="form-control" id="departure_date" name="departure_date" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="return_date">Return Date</label>
                            <input type="date" class="form-control" id="return_date" name="return_date" required>
                        </div>
                    </div>
                </div>

                <!-- Travel Times -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="departure_time">Departure Time</label>
                            <input type="time" class="form-control" id="departure_time" name="departure_time">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="return_time">Return Time</label>
                            <input type="time" class="form-control" id="return_time" name="return_time">
                        </div>
                    </div>
                </div>

                <!-- Preferred Times -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="departure_time">Preferred Departure Time</label>
                            <input type="time" class="form-control" id="departure_time" name="preferred_departure_time">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="return_time">Preferred Return Time</label>
                            <input type="time" class="form-control" id="return_time" name="preferred_return_time">
                        </div>
                    </div>
                </div>

                <!-- Destination City and Country -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="destination_city">Destination</label>
                            <input type="text" class="form-control" id="destination_city" name="destination"
                                placeholder="Enter destination city" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country">Country</label>
                            <input type="text" class="form-control" id="country" name="country"
                                placeholder="Enter country" required>
                        </div>
                    </div>
                </div>

                <!-- Hotel/Resort Preference -->
                <div class="form-group">
                    <label for="hotel_preference">Hotel/Resort Preference</label>
                    <input type="text" class="form-control" id="hotel_preference" name="hotel_preference"
                        placeholder="Enter preferred hotel or resort" required>
                </div>

                <!-- Number of Adults and Children -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="num_adults">Number of Adults</label>
                            <input type="number" class="form-control" id="num_adults" name="num_adults" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="num_children">Number of Children</label>
                            <input type="number" class="form-control" id="num_children" name="num_children">
                        </div>
                    </div>
                </div>

                <!-- Special Requirements/Requests -->
                <div class="form-group">
                    <label for="special_requirements">Special Requirements/Requests</label>
                    <textarea class="form-control" id="special_requirements" name="special_requirements" rows="3"
                        placeholder="Enter any special requirements or requests"></textarea>
                </div>

                <!-- Verify Information Checkbox -->
                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="verify_info" name="verify_info" required>
                    <label class="form-check-label" for="verify_info">I verify that all the information provided is
                        correct.</label>
                </div>

                <!-- Proceed to Payment Button -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary" name="submit" id="submitBtn" disabled>Proceed to
                        Payment</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function () {
            // Function to check if all fields are filled
            function checkFields() {
                let allFilled = true;

                // Check if required fields are filled
                $('form input[required]').each(function () {
                    if ($(this).val() === '') {
                        allFilled = false;
                    }
                });

                // Enable or disable the submit button
                if (allFilled && $('#verify_info').is(':checked')) {
                    $('#submitBtn').prop('disabled', false);
                } else {
                    $('#submitBtn').prop('disabled', true);
                }
            }

            // Monitor changes in form fields
            $('form input, form textarea, form checkbox').on('change keyup', function () {
                checkFields();
            });

            // Monitor checkbox separately
            $('#verify_info').on('change', function () {
                checkFields();
            });
        });
    </script>
</body>

</html>

<?php
include("../database/database.php");

if (isset($_POST['submit'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $departure_date = $_POST['departure_date'];
    $return_date = $_POST['return_date'];
    $departure_time = $_POST['departure_time'];
    $return_time = $_POST['return_time'];
    $preferred_departure_time = $_POST['preferred_departure_time'];
    $preferred_return_time = $_POST['preferred_return_time'];
    $destination = $_POST['destination'];
    $country = $_POST['country'];
    $hotel_preference = $_POST['hotel_preference'];
    $num_adults = $_POST['num_adults'];
    $num_children = $_POST['num_children'];  // Removing duplicate assignment
    $special_requirements = $_POST['special_requirements'];

    $query = mysqli_query($connection, "INSERT INTO booking (name, email, phone, departure_date, return_date, 
        departure_time, return_time, preferred_departure_time, 
        preferred_return_time, destination, country, hotel_preference, 
        num_adults, num_children, special_requirements) VALUES ('$full_name', '$email', '$phone', '$departure_date', '$return_date', 
    '$departure_time', '$return_time', '$preferred_departure_time', 
    '$preferred_return_time', '$destination', '$country', '$hotel_preference', 
    '$num_adults', '$num_children', '$special_requirements')");



    if ($query) {
        echo "<script>
                alert('New booking added successfully!');
                window.location.href='./payment.php';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
$connection->close();
?>