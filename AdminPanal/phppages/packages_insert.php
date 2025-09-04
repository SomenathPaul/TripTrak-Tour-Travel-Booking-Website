<?php
include("../../database/database.php");

if (isset($_POST['submit'])) {
    $place_name = $_POST['place_name'];
    $country = $_POST['country'];
    $description = $_POST['description'];
    $per_day_cost = $_POST['per_day_cost'];

    $sql = "INSERT INTO tour_places (place_name, country, description, per_day_cost) 
            VALUES ('$place_name', '$country', '$description', '$per_day_cost')";

    if ($connection->query($sql) === TRUE) {
        echo "<script>
                alert('New place added successfully!');
                window.location.href='packages.php';  // Redirect to the main page
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $connection->error;
    }

    $connection->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Place</title>
</head>
<style>
body {
    font-family: Arial, sans-serif;
    background-image: url('background.jpg');
    background-size: cover;
    background-position: center;
}
h2 {
    text-align: center;
}
form {
    background-color: rgba(255, 255, 255, 0.8);
    max-width: 400px;
    margin: 50px auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

/* Style form labels and inputs */
label {
    display: block;
    margin-bottom: 10px;
    font-weight: bold;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 95%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

input[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: #5cb85c;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 10px;
}

input[type="submit"]:hover {
    background-color: #4cae4c;
}

</style>
<body>
    <h2>Add a New Tour Place</h2>
    <form method="post">
        <label for="place_name">Place Name:</label>
        <input type="text" name="place_name" required><br>

        <label for="country">Country:</label>
        <input type="text" name="country" required><br>

        <label for="description">Description:</label>
        <textarea name="description" required></textarea><br>

        <label for="per_day_cost">Per Day Cost ($):</label>
        <input type="number" name="per_day_cost" required><br>

        <input type="submit" name="submit" value="Add Place">
    </form>
</body>
</html>
