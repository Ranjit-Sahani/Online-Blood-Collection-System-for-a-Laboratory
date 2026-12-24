<?php

session_start();

/* ======================================================
   DATABASE CONNECTION
====================================================== */

require_once "db_connection.php";

$message = "";


/* ======================================================
   LOGIN
====================================================== */

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "
        SELECT *
        FROM `lab_staff`
        WHERE S_EMAIL = ?
        AND PASSWORD = ?
        LIMIT 1
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {

        die(
            "Login Query Error : "
            . mysqli_error($conn)
        );

    }

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $email,
        $password
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        /* ==================================================
           STORE LOGIN DETAILS
        ================================================== */

        $_SESSION['S_ID'] =
            $row['S_ID'];

        $_SESSION['S_EMAIL'] =
            $row['S_EMAIL'];

        $_SESSION['S_NAME'] =
            $row['S_NAME'];

        $_SESSION['S_DESIGNATION'] =
            $row['S_DESIGNATION'];


        /* ==================================================
           ADMIN
        ================================================== */

        if (
            strtolower(
                trim(
                    $row['S_DESIGNATION']
                )
            ) == "admin"
        ) {

            header(
                "Location: ADMIN_DASHBOARD.php"
            );

            exit();

        }


        /* ==================================================
           LAB ASSISTANT
        ================================================== */

        /* ==================================================
    LAB ASSISTANT
================================================== */
        if (
            strtolower(
                trim(
                    $row['S_DESIGNATION']
                )
            ) == "lab assistant"
        ) {

            header(
                "Location: AASSISTANT_DASHBOARD.php" // Fixed spelling
            );

            exit();

        }


        $message =
            "Invalid staff designation.";

    } else {

        $message =
            "Invalid email or password.";

    }

    mysqli_stmt_close($stmt);

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blood Collection System | Login</title>

    <style>
        * {

            margin: 0;
            padding: 0;
            box-sizing: border-box;

            font-family:
                'Segoe UI',
                sans-serif;

        }

        body {

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            background:
                linear-gradient(rgba(0, 0, 0, .45),
                    rgba(0, 0, 0, .45)),
                url("Images/img1.png");

            background-size: cover;

            background-position: center;

        }

        .main-box {

            width: 1000px;

            height: 560px;

            display: flex;

            background:
                rgba(255, 255, 255, .10);

            backdrop-filter:
                blur(15px);

            border:
                1px solid rgba(255, 255, 255, .18);

            border-radius: 20px;

            overflow: hidden;

            box-shadow:
                0 15px 40px rgba(0, 0, 0, .30);

        }

        .left-side {

            width: 50%;

            padding: 60px;

            display: flex;

            flex-direction: column;

            justify-content: center;

            background:
                rgba(255, 255, 255, .18);

            color: white;

        }

        .left-side h1 {

            font-size: 38px;

            margin-bottom: 15px;

        }

        .left-side p {

            line-height: 28px;

            margin-bottom: 30px;

        }

        .feature {

            margin-bottom: 18px;

            font-size: 17px;

        }

        .right-side {

            width: 50%;

            display: flex;

            justify-content: center;

            align-items: center;

        }

        .login-card {

            width: 80%;

            padding: 40px;

            background:
                rgba(255, 255, 255, .18);

            backdrop-filter:
                blur(18px);

            border-radius: 20px;

        }

        .login-card h2 {

            text-align: center;

            color: white;

            margin-bottom: 30px;

        }

        .form-control {

            width: 100%;

            height: 50px;

            border: none;

            border-radius: 10px;

            padding: 0 15px;

            margin-bottom: 20px;

        }

        .btn-login {

            width: 100%;

            height: 50px;

            border: none;

            border-radius: 10px;

            background: #0f4c81;

            color: white;

            font-size: 17px;

            cursor: pointer;

        }

        .message {

            text-align: center;

            color: #ffdddd;

            margin-top: 15px;

        }

        .footer-text {

            text-align: center;

            color: white;

            margin-top: 20px;

            font-size: 14px;

        }
    </style>

</head>

<body>

    <div class="main-box">

        <div class="left-side">

            <h1>
                BloodCare
                <span>
                Laboratory
                </span>
            </h1>

            <p>
                Manage appointments, laboratory
                testing and reports through one
                secure platform.
            </p>

            <div class="feature">
                🛡 Secure Role Based Login
            </div>

            <div class="feature">
                🧪 Manage Blood Tests
            </div>

            <div class="feature">
                📄 Generate Reports
            </div>

            <div class="feature">
                📅 Appointment Management
            </div>

        </div>


        <div class="right-side">

            <div class="login-card">

                <h2>
                    Login
                </h2>

                <form method="POST">

                    <input type="email" name="email" class="form-control" placeholder="Email Address" required>

                    <input type="password" name="password" class="form-control" placeholder="Password" required>

                    <button type="submit" name="login" class="btn-login">
                        Login
                    </button>

                </form>

                <?php

                if (!empty($message)) {

                    echo
                        '<div class="message">'
                        . htmlspecialchars($message)
                        . '</div>';

                }

                ?>

                <div class="footer-text">
                    © 2026 Blood Collection System
                </div>

            </div>

        </div>

    </div>

</body>

</html>

<?php

mysqli_close($conn);

?>