<?php

session_start();

require_once "db_connection.php";

if (isset($_POST['login'])) {

    $login = $_POST['login_value'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM `paitents`
            WHERE E_MAIL = '$login'
            OR PHONE_NO = '$login'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $patient = mysqli_fetch_assoc($result);

        if ($password == $patient['PASSWORD']) {

            // Store patient ID in session
            $_SESSION['P_ID'] = $patient['P_ID'];

            echo "<script>
                    alert('Login Successful!');
                    window.location.href = 'paitents.php';
                  </script>";

            exit();

        } else {

            echo "<script>
                    alert('Invalid Password!');
                  </script>";
        }

    } else {

        echo "<script>
                alert('Email or Mobile Number not found!');
              </script>";
    }
}

mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login | BloodCare</title>

    <link rel="stylesheet" href="login.css">
</head>

<body>


    <div class="login-container">

        <div class="login-image">

            <div class="overlay">

                <h1>
                    BloodCare Laboratory
                </h1>

                <p>
                    Book blood tests online and get
                    professional home sample collection
                    services.
                </p>

            </div>

        </div>

        <div class="login-box">

            <h2>
                Patient Login
            </h2>

            <p class="subtitle">
                Login to manage your appointments and reports
            </p>
            <form method="POST">
                <div class="input-group">

                    <label>
                        Email / Mobile Number
                    </label>

                    <input type="text" name="login_value" placeholder="Enter email or mobile number" required>

                </div>
                <div class="input-group">

                    <label>
                        Password
                    </label>

                    <input type="password" name="password" placeholder="Enter password" required>

                </div>
                <div class="options">
                    <label>
                        <input type="checkbox">
                        Remember me
                    </label>
                    <a href="#">
                        Forgot Password?
                    </a>
                </div>
                <button type="submit" name="login" class="login-btn">
                    Login
                </button>
                <p class="register">

                    Don't have an account?
                    <a href="register.php">
                        Create Account
                    </a>
                </p>
            </form>
        </div>
    </div>
</body>

</html>