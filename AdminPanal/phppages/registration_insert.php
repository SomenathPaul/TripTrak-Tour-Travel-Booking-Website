<?php
include("../../database/database.php");

// Check if the form is submitted
if (isset($_POST['submit'])) {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare and execute the SQL insert query
    $sql = "INSERT INTO signup (name, email, password) 
            VALUES ('$name', '$email', '$password')";

    if ($connection->query($sql) === TRUE) {
        echo "<script>
                alert('User added successfully!');
                window.location.href='registration.php';  // Redirect to the main page
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $connection->error;
    }

    // Close the database connection
    $connection->close();
}
?>

<!-- HTML Form for Adding a New Place -->
<!DOCTYPE html>
<html>

<head>
    <title>Add New User</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        background-image: url('background.jpg');
        /* Replace with your image path */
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
    }

    input[type="submit"]:hover {
        background-color: #4cae4c;
    }
</style>

<body>
    <h2>Add a New User</h2>
    <form method="post">
        <label for="name">Name:</label>
        <input type="text" name="name" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" required><br>

        <input type="submit" name="submit" value="Add User">
    </form>
</body>

</html>