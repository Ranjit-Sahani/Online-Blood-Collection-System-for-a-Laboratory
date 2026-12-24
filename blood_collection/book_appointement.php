<?php

session_start();


// ======================================================
// PHPMailer
// ======================================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";


// ======================================================
// CHECK PATIENT LOGIN
// ======================================================

if (!isset($_SESSION['P_ID'])) {

    header("Location: login.php");
    exit();

}

$p_id = $_SESSION['P_ID'];


// ======================================================
// GET PATIENT INFORMATION
// ======================================================

$p_id_safe = mysqli_real_escape_string(
    $conn,
    $p_id
);


$sql = "
    SELECT *
    FROM `paitents`
    WHERE P_ID = '$p_id_safe'
    LIMIT 1
";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "Patient Query Error: " .
        mysqli_error($conn)
    );

}


if (mysqli_num_rows($result) == 0) {

    die("Patient record not found.");

}


$patient = mysqli_fetch_assoc($result);


// ======================================================
// GET AVAILABLE TESTS
// ======================================================
//
// Only tests having STATUS = 'Available'
// will be displayed.
// ======================================================

$tests_sql = "
    SELECT
        TEST_ID,
        TEST_NAME,
        PRICE
    FROM `tests`
    WHERE STATUS = 'Available'
    ORDER BY TEST_ID ASC
";


$tests_result = mysqli_query(
    $conn,
    $tests_sql
);


if (!$tests_result) {

    die(
        "Test Query Error: " .
        mysqli_error($conn)
    );

}


// ======================================================
// VARIABLES
// ======================================================

$message = "";

$message_type = "";

$selected_date = "";

$selected_time = "";

$selected_test = "";


// ======================================================
// AVAILABLE TIME SLOTS
// ======================================================

$time_slots = array(

    "09:00:00" => "09:00 AM - 10:00 AM",

    "10:00:00" => "10:00 AM - 11:00 AM",

    "11:00:00" => "11:00 AM - 12:00 PM",

    "12:00:00" => "12:00 PM - 01:00 PM",

    "13:00:00" => "01:00 PM - 02:00 PM",

    "14:00:00" => "02:00 PM - 03:00 PM",

    "15:00:00" => "03:00 PM - 04:00 PM",

    "16:00:00" => "04:00 PM - 05:00 PM",

    "17:00:00" => "05:00 PM - 06:00 PM"

);


// ======================================================
// GET SELECTED DATE
// ======================================================

if (isset($_POST['check_slots'])) {

    $selected_date = isset($_POST['apt_date'])
        ? $_POST['apt_date']
        : "";

}


if (isset($_POST['book'])) {

    $selected_date = isset($_POST['apt_date'])
        ? $_POST['apt_date']
        : "";

    $selected_time = isset($_POST['apt_time'])
        ? $_POST['apt_time']
        : "";

    $selected_test = isset($_POST['test'])
        ? $_POST['test']
        : "";

}


// ======================================================
// VALIDATE DATE
// ======================================================

if (
    $selected_date != "" &&
    !preg_match(
        "/^\d{4}-\d{2}-\d{2}$/",
        $selected_date
    )
) {

    $selected_date = "";

}


// ======================================================
// GET BOOKED SLOTS FOR SELECTED DATE
// ======================================================

$booked_slots = array();


if ($selected_date != "") {

    $date_safe = mysqli_real_escape_string(
        $conn,
        $selected_date
    );


    $booked_sql = "
        SELECT APT_TIME
        FROM `appointements`
        WHERE APT_DATE = '$date_safe'
        AND (
            apt_status IS NULL
            OR LOWER(apt_status) != 'cancelled'
        )
    ";


    $booked_result = mysqli_query(
        $conn,
        $booked_sql
    );


    if (!$booked_result) {

        die(
            "Slot Query Error: " .
            mysqli_error($conn)
        );

    }


    while (
        $booked_row =
        mysqli_fetch_assoc($booked_result)
    ) {

        if (!empty($booked_row['APT_TIME'])) {

            $booked_time = date(
                "H:i:s",
                strtotime(
                    $booked_row['APT_TIME']
                )
            );


            $booked_slots[] = $booked_time;

        }

    }

}


// ======================================================
// BOOK APPOINTMENT
// ======================================================

if (isset($_POST['book'])) {


    $apt_date = isset($_POST['apt_date'])
        ? trim($_POST['apt_date'])
        : "";


    $apt_time = isset($_POST['apt_time'])
        ? trim($_POST['apt_time'])
        : "";


    $p_address = isset($_POST['p_address'])
        ? trim($_POST['p_address'])
        : "";


    $test = isset($_POST['test'])
        ? trim($_POST['test'])
        : "";


    // ==================================================
    // BASIC VALIDATION
    // ==================================================

    if (
        $apt_date == "" ||
        $apt_time == "" ||
        $p_address == "" ||
        $test == ""
    ) {

        $message =
            "Please fill all required fields.";

        $message_type = "error";

    }


    // ==================================================
    // CHECK VALID TIME SLOT
    // ==================================================

    elseif (
        !array_key_exists(
            $apt_time,
            $time_slots
        )
    ) {

        $message =
            "Invalid appointment time slot.";

        $message_type = "error";

    }


    else {


        // ==============================================
        // CHECK TEST AND GET PRICE
        // ==============================================

        $test_safe = mysqli_real_escape_string(
            $conn,
            $test
        );


        $test_check_sql = "
            SELECT
                TEST_ID,
                TEST_NAME,
                PRICE
            FROM `tests`
            WHERE TEST_NAME = '$test_safe'
            AND STATUS = 'Available'
            LIMIT 1
        ";


        $test_check_result = mysqli_query(
            $conn,
            $test_check_sql
        );


        if (!$test_check_result) {

            $message =
                "Error checking test availability: " .
                mysqli_error($conn);

            $message_type = "error";

        }


        elseif (
            mysqli_num_rows(
                $test_check_result
            ) == 0
        ) {

            $message =
                "Sorry! The selected test is currently unavailable. Please select another test.";

            $message_type = "error";

        }


        else {


            // ==========================================
            // GET TEST INFORMATION
            // ==========================================

            $test_row =
                mysqli_fetch_assoc(
                    $test_check_result
                );


            $test_price =
                (float)$test_row['PRICE'];


            $test_name =
                $test_row['TEST_NAME'];


            // ==========================================
            // ESCAPE VALUES
            // ==========================================

            $apt_date_safe = mysqli_real_escape_string(
                $conn,
                $apt_date
            );


            $apt_time_safe = mysqli_real_escape_string(
                $conn,
                $apt_time
            );


            $p_address_safe = mysqli_real_escape_string(
                $conn,
                $p_address
            );


            $p_name_safe = mysqli_real_escape_string(
                $conn,
                $patient['P_NAME']
            );


            $gender_safe = mysqli_real_escape_string(
                $conn,
                $patient['GENDER']
            );


            $age_safe = mysqli_real_escape_string(
                $conn,
                $patient['AGE']
            );


            $phone_safe = mysqli_real_escape_string(
                $conn,
                $patient['PHONE_NO']
            );


            $email_safe = mysqli_real_escape_string(
                $conn,
                $patient['E_MAIL']
            );


            $test_name_safe = mysqli_real_escape_string(
                $conn,
                $test_name
            );


            // ==========================================
            // CHECK SLOT AGAIN
            // ==========================================

            $check_slot_sql = "
                SELECT APT_ID
                FROM `appointements`
                WHERE APT_DATE = '$apt_date_safe'
                AND APT_TIME = '$apt_time_safe'
                AND (
                    apt_status IS NULL
                    OR LOWER(apt_status) != 'cancelled'
                )
                LIMIT 1
            ";


            $check_slot_result = mysqli_query(
                $conn,
                $check_slot_sql
            );


            if (!$check_slot_result) {

                $message =
                    "Error checking time slot: " .
                    mysqli_error($conn);

                $message_type = "error";

            }


            // ==========================================
            // SLOT ALREADY BOOKED
            // ==========================================

            elseif (
                mysqli_num_rows(
                    $check_slot_result
                ) > 0
            ) {

                $message =
                    "Sorry! This time slot is already booked for the selected date. Please select another time slot.";

                $message_type = "error";

            }


            // ==========================================
            // SLOT AVAILABLE
            // ==========================================

            else {


                // ======================================
                // START DATABASE TRANSACTION
                // ======================================

                mysqli_begin_transaction($conn);


                try {


                    // ==================================
                    // INSERT APPOINTMENT
                    // ==================================

                    $insert_sql = "
                        INSERT INTO `appointements`
                        (
                            P_ID,
                            P_NAME,
                            APT_DATE,
                            APT_TIME,
                            P_ADDRESS,
                            GENDER,
                            AGE,
                            PHONE_NO,
                            TEST,
                            apt_status
                        )
                        VALUES
                        (
                            '$p_id_safe',
                            '$p_name_safe',
                            '$apt_date_safe',
                            '$apt_time_safe',
                            '$p_address_safe',
                            '$gender_safe',
                            '$age_safe',
                            '$phone_safe',
                            '$test_name_safe',
                            'Pending'
                        )
                    ";


                    if (!mysqli_query(
                        $conn,
                        $insert_sql
                    )) {

                        throw new Exception(
                            "Error booking appointment: " .
                            mysqli_error($conn)
                        );

                    }


                    // ==================================
                    // GET NEW APPOINTMENT ID
                    // ==================================

                    $apt_id =
                        mysqli_insert_id($conn);


                    // ==================================
                    // INSERT BILL
                    // ==================================

                    $bill_amount =
                        number_format(
                            $test_price,
                            2,
                            '.',
                            ''
                        );


                    $bill_sql = "
                        INSERT INTO `bill`
                        (
                            APT_ID,
                            P_ID,
                            TEST_NAME,
                            AMOUNT,
                            BILL_DATE,
                            BILL_STATUS
                        )
                        VALUES
                        (
                            '$apt_id',
                            '$p_id_safe',
                            '$test_name_safe',
                            '$bill_amount',
                            CURDATE(),
                            'Generated'
                        )
                    ";


                    if (!mysqli_query(
                        $conn,
                        $bill_sql
                    )) {

                        throw new Exception(
                            "Error creating bill: " .
                            mysqli_error($conn)
                        );

                    }


                    // ==================================
                    // GET BILL ID
                    // ==================================

                    $bill_id =
                        mysqli_insert_id($conn);


                    // ==================================
                    // COMMIT DATABASE CHANGES
                    // ==================================

                    mysqli_commit($conn);


                    // ==================================
                    // SEND BILL EMAIL
                    // ==================================
                    //
                    // The appointment and bill are already
                    // saved successfully.
                    //
                    // If email fails, the appointment and
                    // bill will still remain in database.
                    // ==================================

                    $mail = new PHPMailer(true);


                    try {


                        // ==================================
                        // SMTP SETTINGS
                        // ==================================

                        $mail->isSMTP();

                        $mail->Host =
                            'smtp.gmail.com';

                        $mail->SMTPAuth =
                            true;


                        /*
                         * PUT YOUR GMAIL ADDRESS HERE
                         */

                        $mail->Username =
                            'ladyash2510@gmail.com';


                        /*
                         * PUT YOUR GMAIL APP PASSWORD HERE
                         * NOT YOUR NORMAL GMAIL PASSWORD
                         */

                        $mail->Password =
                            'eilt bmmr ozvn hiwp';


                        $mail->SMTPSecure =
                            PHPMailer::ENCRYPTION_STARTTLS;

                        $mail->Port = 587;


                        // ==================================
                        // SENDER
                        // ==================================

                        $mail->setFrom(
                            'ladyash2510@gmail.com',
                            'BloodCare Laboratory'
                        );


                        // ==================================
                        // RECEIVER
                        // ==================================

                        $mail->addAddress(
                            $patient['E_MAIL'],
                            $patient['P_NAME']
                        );


                        // ==================================
                        // EMAIL FORMAT
                        // ==================================

                        $mail->isHTML(true);


                        $mail->Subject =
                            'BloodCare Laboratory - Appointment Bill';


                        $formatted_date =
                            date(
                                "d-m-Y",
                                strtotime($apt_date)
                            );


                        $formatted_time =
                            date(
                                "h:i A",
                                strtotime($apt_time)
                            );


                        $formatted_amount =
                            number_format(
                                $test_price,
                                2
                            );


                        // ==================================
                        // EMAIL BODY
                        // ==================================

                        $mail->Body = "

                        <div style=\"
                            font-family: Arial, sans-serif;
                            max-width: 600px;
                            margin: auto;
                            border: 1px solid #ddd;
                            border-radius: 8px;
                            overflow: hidden;
                        \">

                            <div style=\"
                                background: #c62828;
                                color: white;
                                padding: 20px;
                                text-align: center;
                            \">

                                <h2 style=\"
                                    margin: 0;
                                \">
                                    🩸 BloodCare Laboratory
                                </h2>

                            </div>


                            <div style=\"
                                padding: 25px;
                            \">

                                <h3>
                                    Appointment Booked Successfully
                                </h3>


                                <p>
                                    Dear
                                    <strong>
                                        " .
                                        htmlspecialchars(
                                            $patient['P_NAME']
                                        ) .
                                    "
                                    </strong>,
                                </p>


                                <p>
                                    Your blood test appointment
                                    has been booked successfully.
                                    Please find your bill details
                                    below.
                                </p>


                                <table style=\"
                                    width: 100%;
                                    border-collapse: collapse;
                                    margin-top: 20px;
                                \">

                                    <tr>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                            font-weight: bold;
                                        \">
                                            Bill ID
                                        </td>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                        \">
                                            " .
                                            htmlspecialchars(
                                                $bill_id
                                            ) .
                                        "
                                        </td>

                                    </tr>


                                    <tr>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                            font-weight: bold;
                                        \">
                                            Appointment ID
                                        </td>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                        \">
                                            " .
                                            htmlspecialchars(
                                                $apt_id
                                            ) .
                                        "
                                        </td>

                                    </tr>


                                    <tr>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                            font-weight: bold;
                                        \">
                                            Patient Name
                                        </td>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                        \">
                                            " .
                                            htmlspecialchars(
                                                $patient['P_NAME']
                                            ) .
                                        "
                                        </td>

                                    </tr>


                                    <tr>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                            font-weight: bold;
                                        \">
                                            Test
                                        </td>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                        \">
                                            " .
                                            htmlspecialchars(
                                                $test_name
                                            ) .
                                        "
                                        </td>

                                    </tr>


                                    <tr>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                            font-weight: bold;
                                        \">
                                            Appointment Date
                                        </td>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                        \">
                                            " .
                                            $formatted_date .
                                        "
                                        </td>

                                    </tr>


                                    <tr>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                            font-weight: bold;
                                        \">
                                            Appointment Time
                                        </td>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                        \">
                                            " .
                                            $formatted_time .
                                        "
                                        </td>

                                    </tr>


                                    <tr>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                            font-weight: bold;
                                        \">
                                            Amount
                                        </td>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                            font-weight: bold;
                                        \">
                                            ₹" .
                                            $formatted_amount .
                                        "
                                        </td>

                                    </tr>


                                    <tr>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                            font-weight: bold;
                                        \">
                                            Bill Status
                                        </td>

                                        <td style=\"
                                            padding: 10px;
                                            border: 1px solid #ddd;
                                        \">
                                            Generated
                                        </td>

                                    </tr>

                                </table>


                                <p style=\"
                                    margin-top: 25px;
                                \">

                                    Thank you for choosing
                                    BloodCare Laboratory.

                                </p>


                                <p style=\"
                                    color: #777;
                                    font-size: 13px;
                                \">

                                    This is an automatically
                                    generated email. Please do
                                    not reply to this email.

                                </p>

                            </div>

                        </div>
                        ";


                        // ==================================
                        // ALTERNATIVE TEXT VERSION
                        // ==================================

                        $mail->AltBody =
                            "BloodCare Laboratory\n\n" .
                            "Appointment Booked Successfully\n\n" .
                            "Patient Name: " .
                            $patient['P_NAME'] . "\n" .
                            "Bill ID: " .
                            $bill_id . "\n" .
                            "Appointment ID: " .
                            $apt_id . "\n" .
                            "Test: " .
                            $test_name . "\n" .
                            "Appointment Date: " .
                            $formatted_date . "\n" .
                            "Appointment Time: " .
                            $formatted_time . "\n" .
                            "Amount: ₹" .
                            $formatted_amount . "\n" .
                            "Bill Status: Generated\n";


                        $mail->send();


                        // ==================================
                        // SUCCESS
                        // ==================================

                        echo "
                        <script>

                            alert(
                                'Appointment booked successfully! Your bill has been sent to your email.'
                            );

                            window.location.href =
                                'paitents.php';

                        </script>
                        ";

                        exit();


                    } catch (
                        Exception $mail_exception
                    ) {


                        // ==================================
                        // APPOINTMENT + BILL SUCCESSFUL
                        // EMAIL FAILED
                        // ==================================

                        echo "
                        <script>

                            alert(
                                'Appointment booked and bill generated successfully, but the bill email could not be sent. Please check your email settings.'
                            );

                            window.location.href =
                                'paitents.php';

                        </script>
                        ";

                        exit();

                    }


                } catch (
                    Exception $exception
                ) {


                    // ==================================
                    // ROLLBACK
                    // ==================================

                    mysqli_rollback($conn);


                    $message =
                        $exception->getMessage();

                    $message_type = "error";

                }

            }

        }

    }

}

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
        Book Appointment | BloodCare
    </title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }


        body {
            background: #f5f6fa;
        }


        /* ==================================================
           NAVBAR
        ================================================== */

        .navbar {

            height: 65px;

            background: white;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 30px;

            border-bottom: 1px solid #ddd;

        }


        .logo {

            font-size: 22px;

            font-weight: bold;

            color: #c62828;

        }


        .back-btn {

            text-decoration: none;

            background: #555;

            color: white;

            padding: 10px 18px;

            border-radius: 6px;

        }


        .back-btn:hover {

            background: #333;

        }


        /* ==================================================
           CONTAINER
        ================================================== */

        .container {

            width: 700px;

            max-width: 95%;

            margin: 40px auto;

        }


        /* ==================================================
           FORM BOX
        ================================================== */

        .form-box {

            background: white;

            padding: 30px;

            border-radius: 10px;

            box-shadow:
                0 2px 8px
                rgba(0, 0, 0, 0.08);

        }


        .form-box h2 {

            color: #333;

            margin-bottom: 8px;

        }


        .subtitle {

            color: #777;

            margin-bottom: 25px;

        }


        /* ==================================================
           MESSAGE
        ================================================== */

        .message {

            padding: 12px;

            margin-bottom: 20px;

            border-radius: 6px;

            text-align: center;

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


        /* ==================================================
           ROW
        ================================================== */

        .row {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 20px;

        }


        /* ==================================================
           INPUT GROUP
        ================================================== */

        .input-group {

            margin-bottom: 20px;

        }


        .input-group label {

            display: block;

            margin-bottom: 7px;

            color: #555;

            font-size: 14px;

            font-weight: 500;

        }


        .input-group input,
        .input-group select,
        .input-group textarea {

            width: 100%;

            padding: 11px 12px;

            border: 1px solid #ccc;

            border-radius: 6px;

            font-size: 14px;

            outline: none;

        }


        .input-group input:focus,
        .input-group select:focus,
        .input-group textarea:focus {

            border-color: #c62828;

        }


        .input-group textarea {

            height: 90px;

            resize: vertical;

        }


        /* ==================================================
           READONLY
        ================================================== */

        .readonly {

            background: #f5f5f5;

            color: #666;

        }


        /* ==================================================
           CHECK SLOT BUTTON
        ================================================== */

        .check-btn {

            width: 100%;

            border: none;

            background: #555;

            color: white;

            padding: 12px;

            border-radius: 6px;

            font-size: 15px;

            cursor: pointer;

            margin-bottom: 20px;

        }


        .check-btn:hover {

            background: #333;

        }


        /* ==================================================
           BOOK BUTTON
        ================================================== */

        .book-btn {

            width: 100%;

            border: none;

            background: #c62828;

            color: white;

            padding: 13px;

            border-radius: 6px;

            font-size: 16px;

            cursor: pointer;

        }


        .book-btn:hover {

            background: #a91f1f;

        }


        /* ==================================================
           SLOT INFORMATION
        ================================================== */

        .slot-info {

            background: #f5f6fa;

            border: 1px solid #ddd;

            padding: 15px;

            border-radius: 6px;

            margin-bottom: 20px;

        }


        .slot-info h3 {

            color: #333;

            margin-bottom: 8px;

            font-size: 16px;

        }


        .slot-info p {

            color: #777;

            font-size: 13px;

        }


        /* ==================================================
           NO TEST
        ================================================== */

        .no-test {

            background: #fff3cd;

            color: #856404;

            border: 1px solid #ffeeba;

            padding: 12px;

            border-radius: 6px;

            text-align: center;

            margin-bottom: 20px;

        }


        /* ==================================================
           RESPONSIVE
        ================================================== */

        @media (max-width: 600px) {

            .row {

                grid-template-columns: 1fr;

                gap: 0;

            }


            .container {

                margin: 20px auto;

            }


            .form-box {

                padding: 20px;

            }


            .navbar {

                padding: 0 20px;

            }


            .logo {

                font-size: 18px;

            }

        }

    </style>

</head>


<body>


<!-- ==================================================
     NAVBAR
================================================== -->

<div class="navbar">

    <div class="logo">

        🩸 BloodCare Laboratory

    </div>


    <a
        href="paitents.php"
        class="back-btn"
    >

        Back to Dashboard

    </a>

</div>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<div class="container">


    <div class="form-box">


        <h2>

            Book Appointment

        </h2>


        <p class="subtitle">

            Select a date and available time slot
            for your blood test.

        </p>



        <!-- ==================================================
             MESSAGE
        ================================================== -->

        <?php

        if (!empty($message)) {

        ?>

            <div
                class="message
                <?php
                echo htmlspecialchars(
                    $message_type
                );
                ?>"
            >

                <?php

                echo htmlspecialchars(
                    $message
                );

                ?>

            </div>

        <?php

        }

        ?>



        <!-- ==================================================
             DATE CHECK FORM
        ================================================== -->

        <form method="POST">


            <!-- ==================================================
                 PATIENT ID & NAME
            ================================================== -->

            <div class="row">


                <div class="input-group">

                    <label>
                        Patient ID
                    </label>


                    <input
                        type="text"
                        value="<?php
                        echo htmlspecialchars(
                            $patient['P_ID']
                        );
                        ?>"
                        class="readonly"
                        readonly
                    >

                </div>



                <div class="input-group">

                    <label>
                        Patient Name
                    </label>


                    <input
                        type="text"
                        value="<?php
                        echo htmlspecialchars(
                            $patient['P_NAME']
                        );
                        ?>"
                        class="readonly"
                        readonly
                    >

                </div>


            </div>



            <!-- ==================================================
                 APPOINTMENT DATE
            ================================================== -->

            <div class="input-group">

                <label>
                    Appointment Date
                </label>


                <input
                    type="date"
                    name="apt_date"
                    value="<?php
                    echo htmlspecialchars(
                        $selected_date
                    );
                    ?>"
                    min="<?php
                    echo date('Y-m-d');
                    ?>"
                    required
                >

            </div>



            <!-- ==================================================
                 CHECK AVAILABLE SLOTS
            ================================================== -->

            <button
                type="submit"
                name="check_slots"
                class="check-btn"
            >

                Check Available Time Slots

            </button>



            <?php

            if ($selected_date != "") {

            ?>


                <!-- ==================================================
                     SLOT INFORMATION
                ================================================== -->

                <div class="slot-info">

                    <h3>
                        Available Time Slots
                    </h3>


                    <p>

                        Slots already booked for

                        <strong>

                            <?php

                            echo date(
                                "d-m-Y",
                                strtotime(
                                    $selected_date
                                )
                            );

                            ?>

                        </strong>

                        are disabled.

                    </p>

                </div>



                <!-- ==================================================
                     TIME SLOT
                ================================================== -->

                <div class="input-group">

                    <label>
                        Select Time Slot
                    </label>


                    <select
                        name="apt_time"
                        required
                    >


                        <option value="">

                            Select Available Time Slot

                        </option>


                        <?php

                        foreach (
                            $time_slots
                            as $slot_time =>
                            $slot_label
                        ) {


                            $is_booked =
                                in_array(
                                    $slot_time,
                                    $booked_slots
                                );

                        ?>


                            <option
                                value="<?php
                                echo htmlspecialchars(
                                    $slot_time
                                );
                                ?>"

                                <?php

                                if (
                                    $selected_time ==
                                    $slot_time
                                ) {

                                    echo "selected";

                                }

                                ?>

                                <?php

                                if ($is_booked) {

                                    echo "disabled";

                                }

                                ?>
                            >

                                <?php

                                echo htmlspecialchars(
                                    $slot_label
                                );


                                if ($is_booked) {

                                    echo " - BOOKED";

                                }

                                ?>

                            </option>


                        <?php

                        }

                        ?>


                    </select>

                </div>



                <!-- ==================================================
                     GENDER & AGE
                ================================================== -->

                <div class="row">


                    <div class="input-group">

                        <label>
                            Gender
                        </label>


                        <input
                            type="text"
                            value="<?php
                            echo htmlspecialchars(
                                $patient['GENDER']
                            );
                            ?>"
                            class="readonly"
                            readonly
                        >

                    </div>



                    <div class="input-group">

                        <label>
                            Age
                        </label>


                        <input
                            type="number"
                            value="<?php
                            echo htmlspecialchars(
                                $patient['AGE']
                            );
                            ?>"
                            class="readonly"
                            readonly
                        >

                    </div>


                </div>



                <!-- ==================================================
                     PHONE
                ================================================== -->

                <div class="input-group">

                    <label>
                        Phone Number
                    </label>


                    <input
                        type="text"
                        value="<?php
                        echo htmlspecialchars(
                            $patient['PHONE_NO']
                        );
                        ?>"
                        class="readonly"
                        readonly
                    >

                </div>



                <!-- ==================================================
                     ADDRESS
                ================================================== -->

                <div class="input-group">

                    <label>
                        Patient Address
                    </label>


                    <textarea
                        name="p_address"
                        placeholder="Enter your address"
                        required
                    ></textarea>

                </div>



                <!-- ==================================================
                     TEST
                ================================================== -->

                <div class="input-group">

                    <label>
                        Select Test
                    </label>


                    <?php

                    if (
                        mysqli_num_rows(
                            $tests_result
                        ) > 0
                    ) {

                    ?>


                        <select
                            name="test"
                            required
                        >


                            <option value="">

                                Select Test

                            </option>


                            <?php

                            while (
                                $test_row =
                                mysqli_fetch_assoc(
                                    $tests_result
                                )
                            ) {

                            ?>


                                <option
                                    value="<?php
                                    echo htmlspecialchars(
                                        $test_row['TEST_NAME']
                                    );
                                    ?>"

                                    <?php

                                    if (
                                        $selected_test ==
                                        $test_row['TEST_NAME']
                                    ) {

                                        echo "selected";

                                    }

                                    ?>
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $test_row['TEST_NAME']
                                    );

                                    ?>

                                    - ₹<?php

                                    echo number_format(
                                        $test_row['PRICE'],
                                        2
                                    );

                                    ?>

                                </option>


                            <?php

                            }

                            ?>


                        </select>


                    <?php

                    } else {

                    ?>


                        <div class="no-test">

                            Currently no tests are available.
                            Please try again later.

                        </div>


                    <?php

                    }

                    ?>

                </div>



                <!-- ==================================================
                     BOOK BUTTON
                ================================================== -->

                <?php

                if (
                    mysqli_num_rows(
                        $tests_result
                    ) > 0
                ) {

                ?>


                    <button
                        type="submit"
                        name="book"
                        class="book-btn"
                    >

                        Book Appointment

                    </button>


                <?php

                }

                ?>


            <?php

            }

            ?>


        </form>


    </div>

</div>


</body>

</html>


<?php

mysqli_close($conn);

?>

