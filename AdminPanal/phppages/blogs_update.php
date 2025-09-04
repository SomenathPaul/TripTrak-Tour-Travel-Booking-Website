<?php
include("../../database/database.php");

$id = $_GET['id']; // Get the ID from the URL

$sql = "SELECT * FROM blogs WHERE id=$id";
$result = $connection->query($sql);
$row = $result->fetch_assoc();

if (isset($_POST['submit'])) {
    $heading = $_POST['heading'];
    $description = $_POST['description'];

    // Update the record
    $update_sql = "UPDATE blogs SET heading='$heading', description='$description' WHERE id=$id";

    if ($connection->query($update_sql) === TRUE) {
        echo "<script>alert('Record updated successfully!'); window.location.href='blogs.php';</script>";
    } else {
        echo "Error updating record: " . $connection->error;
    }
}
?>

<!-- Display the Update Form -->
<!DOCTYPE html>
<html>
<head>
    <title>Update Blog</title>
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
    <h2>Update Blog</h2>
    <form method="post">
        <label for="heading">Name:</label>
        <input type="text" name="heading" value="<?php echo $row['heading']; ?>" required><br>

        <label for="description">Email:</label>
        <input type="text" name="description" value="<?php echo $row['description']; ?>" required><br>

        <input type="submit" name="submit" value="Update Blog">
    </form>
</body>
</html>
