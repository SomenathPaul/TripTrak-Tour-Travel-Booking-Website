<?php
include("../../database/database.php");

// Get the id of the record to delete
$id = $_GET['id'];

// Prepare the DELETE SQL query
$sql = "DELETE FROM signup WHERE id=$id";

// Execute the query and check if it was successful
if ($connection->query($sql) === TRUE) {
    echo "<script>
            alert('Record deleted successfully!');
            window.location.href='registration.php';  // Redirect back to the main page
          </script>";
} else {
    echo "Error deleting record: " . $connection->error;
}

// Close the database connection
$connection->close();
?>