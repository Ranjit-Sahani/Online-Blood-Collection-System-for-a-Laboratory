<?php

session_start();

/* ======================================================
   DATABASE CONNECTION
====================================================== */

require_once "db_connection.php";

/* ======================================================
   CHECK PATIENT LOGIN
====================================================== */

if (!isset($_SESSION['P_ID'])) {

    header("Location: login.php");
    exit();

}

$P_ID = $_SESSION['P_ID'];


/* ======================================================
   GET PATIENT INFORMATION
====================================================== */

$P_ID_SAFE = mysqli_real_escape_string(
    $conn,
    $P_ID
);

$sql = "SELECT *
        FROM `paitents`
        WHERE P_ID = '$P_ID_SAFE'
        LIMIT 1";

$result = mysqli_query($conn, $sql);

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


/* ======================================================
   GET PATIENT APPOINTMENTS
====================================================== */

$appointment_sql = "SELECT *
                    FROM `appointements`
                    WHERE P_ID = '$P_ID_SAFE'
                    ORDER BY APT_ID DESC";

$appointment_result = mysqli_query(
    $conn,
    $appointment_sql
);

if (!$appointment_result) {

    die(
        "Appointment Query Error: " .
        mysqli_error($conn)
    );

}

$appointment_count = mysqli_num_rows(
    $appointment_result
);


/* ======================================================
   GET PATIENT REPORTS
   JOIN WITH PAITENTS TABLE TO GET PATIENT NAME
====================================================== */

$report_sql = "SELECT
                    r.*,
                    p.P_NAME
               FROM `report` AS r
               LEFT JOIN `paitents` AS p
                    ON r.P_ID = p.P_ID
               WHERE r.P_ID = '$P_ID_SAFE'
               ORDER BY r.REPORT_ID DESC";

$report_result = mysqli_query(
    $conn,
    $report_sql
);

if (!$report_result) {

    die(
        "Report Query Error: " .
        mysqli_error($conn)
    );

}

$report_count = mysqli_num_rows(
    $report_result
);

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
        Patient Dashboard | BloodCare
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
            background: #ffffff;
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

        .logout {
            text-decoration: none;
            background: #c62828;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .logout:hover {
            background: #a91f1f;
        }


        /* ==================================================
           MAIN CONTAINER
        ================================================== */

        .container {
            padding: 30px;
        }


        /* ==================================================
           WELCOME
        ================================================== */

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            color: #333;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #777;
        }


        /* ==================================================
           CARDS
        ================================================== */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow:
                0 2px 8px
                rgba(0, 0, 0, 0.08);
        }

        .card h3 {
            color: #777;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 22px;
            font-weight: bold;
            color: #333;
        }


        /* ==================================================
           COMMON SECTIONS
        ================================================== */

        .profile,
        .appointment,
        .my-appointments,
        .my-reports {

            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow:
                0 2px 8px
                rgba(0, 0, 0, 0.08);

            margin-bottom: 30px;
        }

        .profile h2,
        .appointment h2,
        .my-appointments h2,
        .my-reports h2 {

            margin-bottom: 20px;
            color: #333;
        }


        /* ==================================================
           PATIENT DETAILS
        ================================================== */

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .detail {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .detail label {
            display: block;
            color: #777;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .detail span {
            font-size: 16px;
            font-weight: 500;
            color: #333;
        }


        /* ==================================================
           BOOK APPOINTMENT
        ================================================== */

        .appointment p {
            color: #777;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .book-btn {
            display: inline-block;
            text-decoration: none;
            background: #c62828;
            color: white;
            padding: 12px 22px;
            border-radius: 6px;
        }

        .book-btn:hover {
            background: #a91f1f;
        }


        /* ==================================================
           NO APPOINTMENT / NO REPORT
        ================================================== */

        .no-appointment,
        .no-report {
            text-align: center;
            padding: 35px 20px;
        }

        .no-appointment h3,
        .no-report h3 {
            color: #555;
            margin-bottom: 8px;
            font-size: 18px;
        }

        .no-appointment p,
        .no-report p {
            color: #888;
            font-size: 14px;
        }


        /* ==================================================
           TABLE CONTAINER
        ================================================== */

        .table-container {
            width: 100%;
            overflow-x: auto;
        }


        /* ==================================================
           APPOINTMENT TABLE
        ================================================== */

        .appointment-table {
            width: 100%;
            border-collapse: collapse;
        }

        .appointment-table th {
            background: #f5f5f5;
            color: #555;
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
        }

        .appointment-table td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            color: #444;
            white-space: nowrap;
        }

        .appointment-table tr:hover {
            background: #fafafa;
        }


        /* ==================================================
           APPOINTMENT STATUS
        ================================================== */

        .status {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .in-process {
            background: #cfe2ff;
            color: #084298;
        }

        .completed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .confirmed {
            background: #d4edda;
            color: #155724;
        }

        .cancelled {
            background: #f8d7da;
            color: #721c24;
        }


        /* ==================================================
           CANCEL APPOINTMENT BUTTON
        ================================================== */

        .cancel-btn {
            display: inline-block;
            text-decoration: none;
            background: #dc2626;
            color: white;
            padding: 8px 14px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .cancel-btn:hover {
            background: #b91c1c;
        }


        /* ==================================================
           REPORT TABLE
        ================================================== */

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th {
            background: #f5f5f5;
            color: #555;
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
        }

        .report-table td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            color: #444;
        }

        .report-table tr:hover {
            background: #fafafa;
        }


        /* ==================================================
           REPORT RESULT
        ================================================== */

        .report-result {
            max-width: 350px;
            white-space: pre-line;
            word-wrap: break-word;
        }


        /* ==================================================
           REPORT STATUS
        ================================================== */

        .report-status {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }

        .generated {
            background: #d4edda;
            color: #155724;
        }

        .report-pending {
            background: #fff3cd;
            color: #856404;
        }


        /* ==================================================
           VIEW REPORT BUTTON
        ================================================== */

        .view-report-btn {
            display: inline-block;
            text-decoration: none;
            background: #c62828;
            color: white;
            padding: 8px 14px;
            border-radius: 5px;
            font-size: 13px;
            white-space: nowrap;
        }

        .view-report-btn:hover {
            background: #a91f1f;
        }


        /* ==================================================
           NOT AVAILABLE
        ================================================== */

        .not-ready {
            color: #888;
            font-size: 13px;
        }


        /* ==================================================
           MOBILE
        ================================================== */

        @media (max-width: 768px) {

            .cards {
                grid-template-columns: 1fr;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px;
            }

            .navbar {
                padding: 0 20px;
            }

            .logo {
                font-size: 18px;
            }

            .report-table,
            .appointment-table {
                min-width: 1100px;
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
        href="login.php"
        class="logout"
    >
        Logout
    </a>

</div>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<div class="container">


    <!-- ==================================================
         WELCOME
    ================================================== -->

    <div class="welcome">

        <h1>

            Welcome,
            <?php

            echo htmlspecialchars(
                $patient['P_NAME']
            );

            ?>!

        </h1>

        <p>
            Manage your appointments, tests
            and reports from your dashboard.
        </p>

    </div>



    <!-- ==================================================
         CARDS
    ================================================== -->

    <div class="cards">


        <div class="card">

            <h3>
                Patient ID
            </h3>

            <p>

                <?php

                echo htmlspecialchars(
                    $patient['P_ID']
                );

                ?>

            </p>

        </div>


        <div class="card">

            <h3>
                Blood Group
            </h3>

            <p>

                <?php

                echo htmlspecialchars(
                    $patient['BLOOD_GROUP']
                );

                ?>

            </p>

        </div>


        <div class="card">

            <h3>
                Age
            </h3>

            <p>

                <?php

                echo htmlspecialchars(
                    $patient['AGE']
                );

                ?>

            </p>

        </div>

    </div>



    <!-- ==================================================
         PATIENT INFORMATION
    ================================================== -->

    <div class="profile">

        <h2>
            Patient Information
        </h2>

        <div class="details">


            <div class="detail">

                <label>
                    Patient ID
                </label>

                <span>

                    <?php

                    echo htmlspecialchars(
                        $patient['P_ID']
                    );

                    ?>

                </span>

            </div>


            <div class="detail">

                <label>
                    Full Name
                </label>

                <span>

                    <?php

                    echo htmlspecialchars(
                        $patient['P_NAME']
                    );

                    ?>

                </span>

            </div>


            <div class="detail">

                <label>
                    Email
                </label>

                <span>

                    <?php

                    echo htmlspecialchars(
                        $patient['E_MAIL']
                    );

                    ?>

                </span>

            </div>


            <div class="detail">

                <label>
                    Mobile Number
                </label>

                <span>

                    <?php

                    echo htmlspecialchars(
                        $patient['PHONE_NO']
                    );

                    ?>

                </span>

            </div>


            <div class="detail">

                <label>
                    Age
                </label>

                <span>

                    <?php

                    echo htmlspecialchars(
                        $patient['AGE']
                    );

                    ?>

                </span>

            </div>


            <div class="detail">

                <label>
                    Gender
                </label>

                <span>

                    <?php

                    echo htmlspecialchars(
                        $patient['GENDER']
                    );

                    ?>

                </span>

            </div>


            <div class="detail">

                <label>
                    Blood Group
                </label>

                <span>

                    <?php

                    echo htmlspecialchars(
                        $patient['BLOOD_GROUP']
                    );

                    ?>

                </span>

            </div>


        </div>

    </div>



    <!-- ==================================================
         BOOK APPOINTMENT
    ================================================== -->

    <div class="appointment">

        <h2>
            Book an Appointment
        </h2>

        <p>
            Schedule your blood test appointment
            and choose your preferred sample
            collection option.
        </p>

        <a
            href="book_appointement.php"
            class="book-btn"
        >
            Book Appointment
        </a>

    </div>



    <!-- ==================================================
         MY APPOINTMENTS
    ================================================== -->

    <div class="my-appointments">

        <h2>
            My Appointments
        </h2>


        <?php

        if ($appointment_count == 0) {

        ?>

            <div class="no-appointment">

                <h3>
                    No Appointments Found
                </h3>

                <p>
                    You have not booked any
                    appointments yet.
                </p>

            </div>

        <?php

        } else {

        ?>


            <div class="table-container">

                <table class="appointment-table">


                    <thead>

                        <tr>

                            <th>
                                Patient Name
                            </th>

                            <th>
                                Appointment Date
                            </th>

                            <th>
                                Appointment Time
                            </th>

                            <th>
                                Address
                            </th>

                            <th>
                                Gender
                            </th>

                            <th>
                                Age
                            </th>

                            <th>
                                Phone Number
                            </th>

                            <th>
                                Test
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php

                        while (
                            $appointment =
                            mysqli_fetch_assoc(
                                $appointment_result
                            )
                        ) {

                        ?>

                            <tr>


                                <!-- PATIENT NAME -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $appointment['P_NAME']
                                    );

                                    ?>

                                </td>


                                <!-- APPOINTMENT DATE -->

                                <td>

                                    <?php

                                    if (
                                        !empty(
                                            $appointment['APT_DATE']
                                        ) &&
                                        $appointment['APT_DATE']
                                        != '0000-00-00'
                                    ) {

                                        echo date(
                                            "d-m-Y",
                                            strtotime(
                                                $appointment['APT_DATE']
                                            )
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>

                                </td>


                                <!-- APPOINTMENT TIME -->

                                <td>

                                    <?php

                                    if (
                                        !empty(
                                            $appointment['APT_TIME']
                                        )
                                    ) {

                                        echo date(
                                            "h:i A",
                                            strtotime(
                                                $appointment['APT_TIME']
                                            )
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>

                                </td>


                                <!-- ADDRESS -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $appointment['P_ADDRESS']
                                    );

                                    ?>

                                </td>


                                <!-- GENDER -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $appointment['GENDER']
                                    );

                                    ?>

                                </td>


                                <!-- AGE -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $appointment['AGE']
                                    );

                                    ?>

                                </td>


                                <!-- PHONE NUMBER -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $appointment['PHONE_NO']
                                    );

                                    ?>

                                </td>


                                <!-- TEST -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $appointment['TEST']
                                    );

                                    ?>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <?php

                                    $status =
                                        trim(
                                            $appointment['apt_status']
                                        );

                                    $status_class =
                                        strtolower(
                                            str_replace(
                                                ' ',
                                                '-',
                                                $status
                                            )
                                        );

                                    ?>

                                    <span
                                        class="status <?php
                                        echo htmlspecialchars(
                                            $status_class
                                        );
                                        ?>"
                                    >

                                        <?php

                                        echo htmlspecialchars(
                                            $status
                                        );

                                        ?>

                                    </span>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <?php

                                    $status_lower =
                                        strtolower(
                                            trim($status)
                                        );


                                    /*
                                     * Patient can cancel only if
                                     * appointment is not completed,
                                     * generated or already cancelled.
                                     */

                                    if (
                                        $status_lower != 'completed' &&
                                        $status_lower != 'generated' &&
                                        $status_lower != 'cancelled'
                                    ) {

                                    ?>

                                        <a
                                            href="cancle_appointement.php?APT_ID=<?php
                                            echo urlencode(
                                                $appointment['APT_ID']
                                            );
                                            ?>"
                                            class="cancel-btn"
                                            onclick="return confirm('Are you sure you want to cancel this appointment?');"
                                        >
                                            Cancel
                                        </a>

                                    <?php

                                    } elseif (
                                        $status_lower == 'cancelled'
                                    ) {

                                    ?>

                                        <span class="status cancelled">
                                            Cancelled
                                        </span>

                                    <?php

                                    } else {

                                    ?>

                                        <span class="not-ready">
                                            Not Available
                                        </span>

                                    <?php

                                    }

                                    ?>

                                </td>


                            </tr>

                        <?php

                        }

                        ?>

                    </tbody>


                </table>

            </div>


        <?php

        }

        ?>

    </div>



    <!-- ==================================================
         MY REPORTS
    ================================================== -->

    <div class="my-reports">

        <h2>
            My Reports
        </h2>


        <?php

        if ($report_count == 0) {

        ?>

            <div class="no-report">

                <h3>
                    No Reports Available
                </h3>

                <p>
                    Your laboratory reports will
                    appear here after they are generated.
                </p>

            </div>

        <?php

        } else {

        ?>


            <div class="table-container">

                <table class="report-table">


                    <thead>

                        <tr>

                            <th>
                                Patient Name
                            </th>

                            <th>
                                Result
                            </th>

                            <th>
                                Report Date
                            </th>

                            <th>
                                Report Status
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php

                        while (
                            $report =
                            mysqli_fetch_assoc(
                                $report_result
                            )
                        ) {

                        ?>

                            <tr>


                                <!-- PATIENT NAME -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $report['P_NAME']
                                    );

                                    ?>

                                </td>


                                <!-- RESULT -->

                                <td class="report-result">

                                    <?php

                                    echo nl2br(
                                        htmlspecialchars(
                                            $report['RESULT']
                                        )
                                    );

                                    ?>

                                </td>


                                <!-- REPORT DATE -->

                                <td>

                                    <?php

                                    if (
                                        !empty(
                                            $report['REPORT_DATE']
                                        ) &&
                                        $report['REPORT_DATE']
                                        != '0000-00-00'
                                    ) {

                                        echo date(
                                            "d-m-Y",
                                            strtotime(
                                                $report['REPORT_DATE']
                                            )
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>

                                </td>


                                <!-- REPORT STATUS -->

                                <td>

                                    <?php

                                    $current_report_status =
                                        trim(
                                            $report['REPORT_STATUS']
                                        );

                                    if (
                                        strtolower(
                                            $current_report_status
                                        ) == 'generated'
                                    ) {

                                    ?>

                                        <span
                                            class="report-status generated"
                                        >
                                            Generated
                                        </span>

                                    <?php

                                    } else {

                                    ?>

                                        <span
                                            class="report-status report-pending"
                                        >

                                            <?php

                                            echo htmlspecialchars(
                                                $current_report_status
                                            );

                                            ?>

                                        </span>

                                    <?php

                                    }

                                    ?>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <?php

                                    if (
                                        strtolower(
                                            $current_report_status
                                        ) == 'generated'
                                    ) {

                                    ?>

                                        <a
                                            href="PAITENT_REPORT.php?report_id=<?php
                                            echo urlencode(
                                                $report['REPORT_ID']
                                            );
                                            ?>"
                                            class="view-report-btn"
                                        >
                                            View Report
                                        </a>

                                    <?php

                                    } else {

                                    ?>

                                        <span class="not-ready">
                                            Not Available
                                        </span>

                                    <?php

                                    }

                                    ?>

                                </td>


                            </tr>

                        <?php

                        }

                        ?>

                    </tbody>


                </table>

            </div>


        <?php

        }

        ?>


    </div>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>
```
