<?php
include("../../database/database.php");

$id = $_GET['id']; // Get the ID from the URL

// Fetch the record to update
$sql = "SELECT * FROM booking WHERE booking_id=$id";
$result = $connection->query($sql);
$row = $result->fetch_assoc();

// Check if the form is submitted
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
    $num_children = $_POST['num_children'];
    $special_requirements = $_POST['special_requirements'];

    // Update the record
    $update_sql = "UPDATE booking SET 
                    name='$full_name', 
                    email='$email', 
                    phone='$phone', 
                    departure_date='$departure_date', 
                    return_date='$return_date', 
                    departure_time='$departure_time', 
                    return_time='$return_time', 
                    preferred_departure_time='$preferred_departure_time', 
                    preferred_return_time='$preferred_return_time', 
                    destination='$destination', 
                    country='$country', 
                    hotel_preference='$hotel_preference', 
                    num_adults='$num_adults', 
                    num_children='$num_children', 
                    special_requirements='$special_requirements' 
                    WHERE booking_id=$id";

    if ($connection->query($update_sql) === TRUE) {
        echo "<script>alert('Record updated successfully!'); window.location.href='bookingStatus.php';</script>";
    } else {
        echo "Error updating record: " . $connection->error;
    }
}
?>

<!-- Display the Update Form -->
<!DOCTYPE html>
<html>

<head>
    <title>Update Booking</title>
    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</head>
<style>
    /* General body styling */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-image: url('background.jpg'); /* Replace with your image path */
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: #333;
}

/* Container styling */
.container {
    padding: 40px;
}

/* Form container */
.form-container {
    background: rgba(255, 255, 255, 0.9);
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

/* Form heading */
.form-heading {
    font-size: 24px;
    margin-bottom: 20px;
    color: #007bff;
}

/* Form group */
.form-group {
    margin-bottom: 20px;
}

/* Labels */
label {
    font-weight: bold;
    display: block;
    margin-bottom: 5px;
}

/* Input fields and textarea */
input.form-control, textarea.form-control {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

textarea.form-control {
    resize: none;
}

/* Button styling */
.btn {
    padding: 10px 20px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn-primary {
    background-color: #007bff;
    color: #fff;
}

.btn-primary:hover {
    background-color: #0056b3;
}

/* Text alignment */
.text-center {
    text-align: center;
}

/* Responsive design */
@media (max-width: 768px) {
    .form-container {
        padding: 20px;
    }

    .form-heading {
        font-size: 20px;
    }

    input.form-control, textarea.form-control {
        font-size: 12px;
    }

    .btn {
        font-size: 14px;
    }
}

</style>
<body>
    <div class="container">
        <div class="form-container col-md-8 offset-md-2">
            <h2 class="form-heading text-center">Update Booking</h2>
            <form id="travelForm" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) . '?id=' . $id; ?>"
                method="post">

                <!-- Full Name -->
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name"
                        value="<?php echo $row['name']; ?>" required>
                </div>

                <!-- Email and Phone Number -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                value="<?php echo $row['email']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                value="<?php echo $row['phone']; ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Travel Dates -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="departure_date">Departure Date</label>
                            <input type="date" class="form-control" id="departure_date" name="departure_date"
                                value="<?php echo $row['departure_date']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="return_date">Return Date</label>
                            <input type="date" class="form-control" id="return_date" name="return_date"
                                value="<?php echo $row['return_date']; ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Travel Times -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="departure_time">Departure Time</label>
                            <input type="time" class="form-control" id="departure_time" name="departure_time"
                                value="<?php echo $row['departure_time']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="return_time">Return Time</label>
                            <input type="time" class="form-control" id="return_time" name="return_time"
                                value="<?php echo $row['return_time']; ?>">
                        </div>
                    </div>
                </div>

                <!-- Preferred Times -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="preferred_departure_time">Preferred Departure Time</label>
                            <input type="time" class="form-control" id="preferred_departure_time"
                                name="preferred_departure_time" value="<?php echo $row['preferred_departure_time']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="preferred_return_time">Preferred Return Time</label>
                            <input type="time" class="form-control" id="preferred_return_time"
                                name="preferred_return_time" value="<?php echo $row['preferred_return_time']; ?>">
                        </div>
                    </div>
                </div>

                <!-- Destination City and Country -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="destination_city">Destination</label>
                            <input type="text" class="form-control" id="destination_city" name="destination"
                                value="<?php echo $row['destination']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country">Country</label>
                            <input type="text" class="form-control" id="country" name="country"
                                value="<?php echo $row['country']; ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Hotel/Resort Preference -->
                <div class="form-group">
                    <label for="hotel_preference">Hotel/Resort Preference</label>
                    <input type="text" class="form-control" id="hotel_preference" name="hotel_preference"
                        value="<?php echo $row['hotel_preference']; ?>">
                </div>

                <!-- Number of Adults and Children -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="num_adults">Number of Adults</label>
                            <input type="number" class="form-control" id="num_adults" name="num_adults"
                                value="<?php echo $row['num_adults']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="num_children">Number of Children</label>
                            <input type="number" class="form-control" id="num_children" name="num_children"
                                value="<?php echo $row['num_children']; ?>">
                        </div>
                    </div>
                </div>

                <!-- Special Requirements/Requests -->
                <div class="form-group">
                    <label for="special_requirements">Special Requirements/Requests</label>
                    <textarea class="form-control" id="special_requirements" name="special_requirements"
                        rows="3"><?php echo $row['special_requirements']; ?></textarea>
                </div>

                <!-- Proceed to Payment Button -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary" name="submit" id="submitBtn">Update Booking</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>