<?php
session_start();
$name = $_SESSION['name'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="tab icon" href="../imgs/admin-icon.png">
    <title><?php echo $name ?> (Settings) - TripTrak</title>
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</head>

<body>
    <div class="container mt-5">
        <h2 class="text-center">User Settings</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="user_setting.php" method="POST" class="p-4 border rounded bg-light">
                    <div class="form-group">
                        <label for="email" class="d-flex gap-2">Email <p class="text-danger">*email can't be changed</p>
                            </label>
                        <input type="email" id="email" class="form-control" value="<?php echo $_SESSION['email']; ?>"
                            disabled>
                    </div>
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="<?php echo $_SESSION['name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Enter new password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block my-2">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>