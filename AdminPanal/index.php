<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting...</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f8f9fa;
        }

        .message {
            font-size: 24px;
            text-align: center;
            opacity: 1;
            transition: opacity 2s ease-in-out;
        }

        .fade-out {
            opacity: 0;
        }
    </style>
</head>

<style>
    /* Container to center the image */
    .image-container {
        width: 300px;
        height: 300px;
        perspective: 1000px;
        /* Adds depth to the 3D spin */
    }

    .spin-image {
        width: 100%;
        height: 100%;
        animation: spin 5s ease-in-out;
        /* Animation: 5 seconds infinite loop */
        transform-style: preserve-3d;
    }

    /* Keyframes for 3D spin animation */
    @keyframes spin {
        from {
            transform: rotateY(0deg);
        }

        to {
            transform: rotateY(360deg);
        }
    }

    .message {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .image-crop {
        margin-top: -20px;
        width: 300px;
        height: 40px;
        overflow: hidden;
        /* Hide any part of the image that overflows */
        position: relative;
    }

    .image-crop img {
        position: absolute;
        left: -53px;
        top: -80px;
        width: 400px;

    }
</style>

<body style="background:#ececec;">
    <div class="message">
        <div class="image-container">
            <img src="../logo.png" alt="Spinning Image" class="spin-image">
        </div>
        <!-- <img src="./logo.png" alt="logo"> -->
        <h1 style="color:black;">Welcome to <span style="color:orange;">Admin</span>Panel</h1>
        <div class="image-crop">
            <img src="../loading.gif" alt="loading" style="margin-top:-50px; z-index:-1;">
        </div>

    </div>

    <script>
        setTimeout(function () {
            document.querySelector('.message').classList.add('fade-out');

            setTimeout(function () {
                window.location.href = './phppages/login.php';
            }, 2000);
        }, 3000);
    </script>
</body>

</html>