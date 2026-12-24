<?php

/* =========================================================
   DATABASE CONNECTION
========================================================= */

require_once "db_connection.php";


/* =========================================================
   VARIABLES
========================================================= */

$message = "";
$message_type = "";


/* =========================================================
   VALIDATION FUNCTION
========================================================= */

function validateRegistration($name, $email, $phone, $age, $gender, $blood_group, $password, $confirm_password)
{

    $errors = [];


    /* =====================================================
       NAME VALIDATION
    ===================================================== */

    if ($name == "") {

        $errors[] = "Name is required.";

    }
    elseif (strlen($name) < 2) {

        $errors[] = "Name must contain at least 2 characters.";

    }
    elseif (strlen($name) > 50) {

        $errors[] = "Name cannot contain more than 50 characters.";

    }
    elseif (!preg_match("/^[A-Za-z ]+$/", $name)) {

        $errors[] = "Name can contain only letters and spaces.";

    }


    /* =====================================================
       EMAIL VALIDATION
       Using filter_var() from syllabus
    ===================================================== */

  
if ($email == "") {

    $errors[] = "Email is required.";

}
elseif (!preg_match('/^[a-z]/', $email)) {

    $errors[] = "Email must start with a lowercase letter.";

}
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $errors[] = "Please enter a valid email address.";

}




    /* =====================================================
       PHONE VALIDATION
       Using Regular Expression
    ===================================================== */

    if ($phone == "") {

        $errors[] = "Mobile number is required.";

    }
    elseif (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {

        $errors[] =
            "Mobile number must contain exactly 10 digits and start from 6 to 9.";

    }


    /* =====================================================
       AGE VALIDATION
       Using filter_var()
    ===================================================== */

    if ($age == "") {

        $errors[] = "Age is required.";

    }
    elseif (filter_var($age, FILTER_VALIDATE_INT) === false) {

        $errors[] = "Age must be a valid number.";

    }
    elseif ($age < 1 || $age > 120) {

        $errors[] = "Age must be between 1 and 120.";

    }


    /* =====================================================
       GENDER VALIDATION
       Using Array
    ===================================================== */

    $allowed_gender = [
        "Male",
        "Female",
        "Other"
    ];


    if (!in_array($gender, $allowed_gender)) {

        $errors[] = "Please select a valid gender.";

    }


    /* =====================================================
       BLOOD GROUP VALIDATION
       Using Array
    ===================================================== */

    $allowed_blood_groups = [
        "A+",
        "A-",
        "B+",
        "B-",
        "AB+",
        "AB-",
        "O+",
        "O-"
    ];


    if (!in_array($blood_group, $allowed_blood_groups)) {

        $errors[] = "Please select a valid blood group.";

    }


    /* =====================================================
       PASSWORD VALIDATION
       Using Regular Expressions
    ===================================================== */

    if ($password == "") {

        $errors[] = "Password is required.";

    }
    elseif (strlen($password) < 8) {

        $errors[] = "Password must contain at least 8 characters.";

    }
    elseif (!preg_match("/[A-Z]/", $password)) {

        $errors[] =
            "Password must contain at least one uppercase letter.";

    }
    elseif (!preg_match("/[a-z]/", $password)) {

        $errors[] =
            "Password must contain at least one lowercase letter.";

    }
    elseif (!preg_match("/[0-9]/", $password)) {

        $errors[] =
            "Password must contain at least one number.";

    }


    /* =====================================================
       CONFIRM PASSWORD
    ===================================================== */

    if ($password != $confirm_password) {

        $errors[] =
            "Password and Confirm Password do not match.";

    }


    return $errors;

}


/* =========================================================
   FORM SUBMISSION
========================================================= */

if (isset($_POST['register'])) {


    /* =====================================================
       GET DATA USING $_POST
    ===================================================== */

    $name = trim($_POST['name']);

    $email = trim($_POST['email']);

    $phone = trim($_POST['phone']);

    $age = trim($_POST['age']);

    $gender = trim($_POST['gender']);

    $blood_group = trim($_POST['blood_group']);

    $password = $_POST['password'];

    $confirm_password = $_POST['confirm_password'];


    /* =====================================================
       BASIC SANITIZATION
    ===================================================== */

    $name = htmlspecialchars($name);

    $email = htmlspecialchars($email);

    $phone = htmlspecialchars($phone);

    $gender = htmlspecialchars($gender);

    $blood_group = htmlspecialchars($blood_group);


    /* =====================================================
       CALL VALIDATION FUNCTION
    ===================================================== */

    $errors = validateRegistration(
        $name,
        $email,
        $phone,
        $age,
        $gender,
        $blood_group,
        $password,
        $confirm_password
    );


    /* =====================================================
       CHECK EMAIL ALREADY EXISTS
    ===================================================== */

    if (empty($errors)) {


        $email_sql = "SELECT P_ID
                      FROM `paitents`
                      WHERE E_MAIL = '$email'
                      LIMIT 1";


        $email_result = mysqli_query(
            $conn,
            $email_sql
        );


        if (mysqli_num_rows($email_result) > 0) {

            $errors[] =
                "This email address is already registered.";

        }

    }


    /* =====================================================
       CHECK MOBILE ALREADY EXISTS
    ===================================================== */

    if (empty($errors)) {


        $phone_sql = "SELECT P_ID
                      FROM `paitents`
                      WHERE PHONE_NO = '$phone'
                      LIMIT 1";


        $phone_result = mysqli_query(
            $conn,
            $phone_sql
        );


        if (mysqli_num_rows($phone_result) > 0) {

            $errors[] =
                "This mobile number is already registered.";

        }

    }


    /* =====================================================
       INSERT DATA
    ===================================================== */

    if (empty($errors)) {


        $sql = "INSERT INTO `paitents`
        (
            P_NAME,
            GENDER,
            AGE,
            BLOOD_GROUP,
            PHONE_NO,
            E_MAIL,
            PASSWORD
        )
        VALUES
        (
            '$name',
            '$gender',
            '$age',
            '$blood_group',
            '$phone',
            '$email',
            '$password'
        )";


        $result = mysqli_query(
            $conn,
            $sql
        );


        if ($result) {


            echo "<script>

                    alert('Registration Successful!');

                    window.location.href = 'login.php';

                  </script>";

            exit();


        }
        else {

            $errors[] =
                "Registration failed: " .
                mysqli_error($conn);

        }

    }


    /* =====================================================
       DISPLAY ERRORS
    ===================================================== */

    if (!empty($errors)) {

        $message =
            implode("<br>", $errors);

        $message_type = "error";

    }

}


mysqli_close($conn);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Patient Registration | BloodCare
    </title>


    <link
        rel="stylesheet"
        href="register.css"
    >


    <style>

        .message {

            padding: 12px;

            margin-bottom: 18px;

            border-radius: 6px;

            text-align: center;

            font-size: 14px;

            line-height: 1.6;

        }


        .error {

            background: #f8d7da;

            color: #721c24;

            border: 1px solid #f5c6cb;

        }


        .success {

            background: #d4edda;

            color: #155724;

            border: 1px solid #c3e6cb;

        }

    </style>

</head>


<body>


<div class="register-container">


    <!-- =================================================
         LEFT SIDE
    ================================================= -->

    <div class="register-image">


        <h1>
            🩸 BloodCare Laboratory
        </h1>


        <p class="tagline">

            Fast, Accurate & Trusted Diagnostic Services

        </p>


        <div class="features">


            <div class="feature">

                ✔ NABL Certified Laboratory

            </div>


            <div class="feature">

                ✔ 24/7 Blood Tests Available

            </div>


            <div class="feature">

                ✔ Home Sample Collection

            </div>


            <div class="feature">

                ✔ Digital Reports in 24 Hours

            </div>


            <div class="feature">

                ✔ Secure Patient Dashboard

            </div>


        </div>

    </div>



    <!-- =================================================
         REGISTRATION BOX
    ================================================= -->

    <div class="register-box">


        <h2>
            Create Patient Account
        </h2>


        <p class="subtitle">
            Register to manage your tests and reports
        </p>


        <!-- =================================================
             ERROR MESSAGE
        ================================================= -->

        <?php if (!empty($message)) { ?>

            <div class="message <?php echo $message_type; ?>">

                <?php
                echo $message;
                ?>

            </div>

        <?php } ?>


        <form method="POST">


            <!-- =================================================
                 NAME & EMAIL
            ================================================= -->

            <div class="row">


                <div class="input-group">

                    <label>
                        Full Name
                    </label>


                    <input
                        type="text"
                        name="name"
                        placeholder="Enter your name"
                        maxlength="50"
                        value="<?php
                        echo isset($_POST['name'])
                            ? htmlspecialchars($_POST['name'])
                            : '';
                        ?>"
                        required
                    >

                </div>



                <div class="input-group">

                    <label>
                        Email
                    </label>


                    <input
                        type="email"
                        name="email"
                        placeholder="Enter email"
                        value="<?php
                        echo isset($_POST['email'])
                            ? htmlspecialchars($_POST['email'])
                            : '';
                        ?>"
                        required
                    >

                </div>


            </div>



            <!-- =================================================
                 MOBILE & AGE
            ================================================= -->

            <div class="row">


                <div class="input-group">

                    <label>
                        Mobile Number
                    </label>


                    <input
                        type="tel"
                        name="phone"
                        placeholder="Enter mobile number"
                        maxlength="10"
                        value="<?php
                        echo isset($_POST['phone'])
                            ? htmlspecialchars($_POST['phone'])
                            : '';
                        ?>"
                        required
                    >

                </div>



                <div class="input-group">

                    <label>
                        Age
                    </label>


                    <input
                        type="number"
                        name="age"
                        placeholder="Enter your age"
                        min="1"
                        max="120"
                        value="<?php
                        echo isset($_POST['age'])
                            ? htmlspecialchars($_POST['age'])
                            : '';
                        ?>"
                        required
                    >

                </div>


            </div>



            <!-- =================================================
                 GENDER & BLOOD GROUP
            ================================================= -->

            <div class="row">


                <div class="input-group">

                    <label>
                        Gender
                    </label>


                    <select
                        name="gender"
                        required
                    >

                        <option value="">
                            Select Gender
                        </option>


                        <option value="Male">
                            Male
                        </option>


                        <option value="Female">
                            Female
                        </option>


                        <option value="Other">
                            Other
                        </option>


                    </select>

                </div>



                <div class="input-group">

                    <label>
                        Blood Group
                    </label>


                    <select
                        name="blood_group"
                        required
                    >

                        <option value="">
                            Select Blood Group
                        </option>


                        <option value="A+">
                            A+
                        </option>


                        <option value="A-">
                            A-
                        </option>


                        <option value="B+">
                            B+
                        </option>


                        <option value="B-">
                            B-
                        </option>


                        <option value="AB+">
                            AB+
                        </option>


                        <option value="AB-">
                            AB-
                        </option>


                        <option value="O+">
                            O+
                        </option>


                        <option value="O-">
                            O-
                        </option>


                    </select>

                </div>


            </div>



            <!-- =================================================
                 PASSWORD
            ================================================= -->

            <div class="input-group">

                <label>
                    Password
                </label>


                <input
                    type="password"
                    name="password"
                    placeholder="Create password"
                    required
                >

            </div>



            <!-- =================================================
                 CONFIRM PASSWORD
            ================================================= -->

            <div class="input-group">

                <label>
                    Confirm Password
                </label>


                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm password"
                    required
                >

            </div>



            <!-- =================================================
                 REGISTER BUTTON
            ================================================= -->

            <button
                type="submit"
                name="register"
                class="register-btn"
            >

                Register

            </button>


            <p class="login-link">

                Already have an account?

                <a href="login.php">
                    Login
                </a>

            </p>


        </form>


    </div>


</div>


</body>

</html>