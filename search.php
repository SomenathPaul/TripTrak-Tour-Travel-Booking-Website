<?php

include "./database/database.php";

$input = $_POST['query'];

$query = "select * from tour_places where place_name like '%{$input}%'";

$query_run = mysqli_query($connection, $query);
if (mysqli_num_rows($query_run) > 0) {

    while ($row = mysqli_fetch_assoc($query_run)) {
        echo "<div class='search_item'>
            <p class='search_place'>" .$row['place_name']. "</p>
            <p class='search_price'>" .$row['per_day_cost']. " $ </p>
            <a href='packages_more.php' class='search_btn'>></a>
        </div>";

    }

} else {

    echo "<p class='search_not_found'>:( no place found</p>";

}
?>

<style>
.search_item {
    display: flex;
    text-align: center;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.search_place {
    font-family: system-ui;
    font-weight: 500;
    text-transform: uppercase;
    color: black;
}
.search_price {
    color: green;
}
.search_not_found {
    color: red;
    padding: 10px;
}
.search_btn {
    background-color: green;
    color: white;
    padding: 0 10px;
    border-radius: 5px;
}
</style>