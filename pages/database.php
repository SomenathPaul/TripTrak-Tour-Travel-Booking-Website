<?php
    $database_server = 'localhost';
    $database_user = 'root';
    $database_password = '';
    $database_name = 'tour_travel_website';
    $connection = '';

    try {
        $connection = mysqli_connect($database_server, $database_user, $database_password, $database_name);
    } catch (mysqli_sql_exception) {
        echo "Not connected";
    }
?>