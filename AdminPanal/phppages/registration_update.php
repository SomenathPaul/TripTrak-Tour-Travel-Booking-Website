<?php
include("../../database/database.php");

$id = $_GET['id']; // Get the ID from the URL

// Fetch the record to update
$sql = "SELECT * FROM signup WHERE id=$id";
$result = $connection->query($sql);
$row = $result->fetch_assoc();

// Check if the form is submitted
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Update the record
    $update_sql = "UPDATE signup SET name='$name', email='$email', password='$password' WHERE id=$id";

    if ($connection->query($update_sql) === TRUE) {
        echo "<script>alert('Record updated successfully!'); window.location.href='registration.php';</script>";
    } else {
        echo "Error updating record: " . $connection->error;
    }
}
?>

<!-- Display the Update Form -->
<!DOCTYPE html>
<html>

<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
body {
    font-family: Arial, sans-serif;
    background-image: url('background.jpg'); /* Replace with your image path */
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
}

input[type="submit"]:hover {
    background-color: #4cae4c;
}

</style>
<body>
    <h2>Update User</h2>
    <form method="post">
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br>


        <label for="password">Description:</label>
        <input type="password" id="password" name="password" value="<?php echo $row['password']; ?>" required><br>
        <button type="button" id="togglePassword" style="cursor: pointer;">Show Password</button>

        <input type="submit" name="submit" value="Update User">
    </form>
</body>

</html>



<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        // Toggle the type attribute
        const type = password.type === 'password' ? 'text' : 'password';
        password.type = type;

        // Change button text based on visibility
        this.textContent = type === 'password' ? 'Show Password' : 'Hide Password';
    });
</script>