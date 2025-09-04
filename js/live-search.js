$(document).ready(function(){
    $("#search").keyup(function() {
        let input = $(this).val();
        if (input !== "") {
            $.ajax({
                url: "../search.php",
                method: "POST",
                data: { query: input },
                success: function(data) {
                    $("#result").html(data);
                }
            });
        } else {
            $("#result").css("display", "none");
        }
    });
});