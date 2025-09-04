<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Search</title>
</head>

<body>
    <h2>Live Search</h2>
    <input type="text" id="search" placeholder="Type a name..." autocomplete="off">
    <div id="result"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#search").on("input", function () {
                let query = $(this).val();
                if (query !== "") {
                    $.ajax({
                        url: "./search.php",
                        method: "POST",
                        data: { query: query },
                        success: function (data) {
                            $("#result").html(data);
                        }
                    });
                } else {
                    $("#result").html("");
                }
            });
        });
    </script>
</body>

</html>

