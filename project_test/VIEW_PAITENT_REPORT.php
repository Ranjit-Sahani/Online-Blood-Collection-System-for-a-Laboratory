<?php

session_start();


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";

// ======================================================
// CHECK REPORT ID
// ======================================================

if (
    !isset($_GET['report_id']) ||
    empty($_GET['report_id'])
) {

    die("Report ID is missing.");

}


$report_id = mysqli_real_escape_string(
    $conn,
    $_GET['report_id']
);


// ======================================================
// FETCH REPORT
// ======================================================

$sql = "SELECT *
        FROM `report`
        WHERE REPORT_ID = '$report_id'
        LIMIT 1";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "Report Query Error: " .
        mysqli_error($conn)
    );

}


if (mysqli_num_rows($result) == 0) {

    die(
        "Report not found or report is not generated yet."
    );

}


$report = mysqli_fetch_assoc(
    $result
);


// ======================================================
// GET PATIENT ID
// ======================================================

$p_id = mysqli_real_escape_string(
    $conn,
    $report['P_ID']
);


// ======================================================
// GET APPOINTMENT ID
// ======================================================

$apt_id = mysqli_real_escape_string(
    $conn,
    $report['APT_ID']
);


// ======================================================
// FETCH APPOINTMENT
// ======================================================

$appointment_sql = "SELECT *
                    FROM `appointements`
                    WHERE APT_ID = '$apt_id'
                    LIMIT 1";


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


if (
    mysqli_num_rows(
        $appointment_result
    ) == 0
) {

    die(
        "Appointment information not found."
    );

}


$appointment = mysqli_fetch_assoc(
    $appointment_result
);


// ======================================================
// FETCH PATIENT
// ======================================================

$patient_sql = "SELECT *
                FROM `paitents`
                WHERE P_ID = '$p_id'
                LIMIT 1";


$patient_result = mysqli_query(
    $conn,
    $patient_sql
);


if (!$patient_result) {

    die(
        "Patient Query Error: " .
        mysqli_error($conn)
    );

}


if (
    mysqli_num_rows(
        $patient_result
    ) == 0
) {

    die(
        "Patient information not found."
    );

}


$patient = mysqli_fetch_assoc(
    $patient_result
);


// ======================================================
// FORMAT REPORT DATE
// ======================================================

$report_date = $report['REPORT_DATE'];


// If database date is YYYY-MM-DD
if (
    !empty($report_date) &&
    strtotime($report_date) !== false
) {

    $formatted_report_date = date(
        "d-m-Y",
        strtotime($report_date)
    );

} else {

    $formatted_report_date = $report_date;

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
        Digital Laboratory Report
    </title>


    <style>


        /* ==================================================
           GENERAL
        ================================================== */

        * {

            box-sizing: border-box;

            font-family: Arial, sans-serif;

        }


        body {

            margin: 0;

            background: #f4f7fb;

            color: #333;

        }


        /* ==================================================
           TOP BAR
        ================================================== */

        .top-bar {

            background: #1e293b;

            color: white;

            padding: 18px 30px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .top-bar h2 {

            margin: 0;

        }


        .top-bar a {

            text-decoration: none;

            color: white;

            background: #2563eb;

            padding: 10px 18px;

            border-radius: 5px;

        }


        .top-bar a:hover {

            background: #1d4ed8;

        }


        /* ==================================================
           REPORT CONTAINER
        ================================================== */

        .container {

            width: 850px;

            max-width: 94%;

            margin: 30px auto;

        }


        /* ==================================================
           REPORT
        ================================================== */

        .report {

            background: white;

            padding: 40px;

            border-radius: 8px;

            box-shadow:
                0 2px 8px rgba(0, 0, 0, 0.08);

        }


        /* ==================================================
           REPORT HEADER
        ================================================== */

        .report-header {

            text-align: center;

            border-bottom: 2px solid #c62828;

            padding-bottom: 20px;

            margin-bottom: 25px;

        }


        .report-header h1 {

            margin: 0 0 8px;

            color: #c62828;

            font-size: 28px;

        }


        .report-header h2 {

            margin: 0;

            color: #333;

            font-size: 18px;

        }


        .report-header p {

            margin: 7px 0 0;

            color: #777;

            font-size: 13px;

        }


        /* ==================================================
           REPORT TITLE
        ================================================== */

        .report-title {

            text-align: center;

            margin-bottom: 25px;

        }


        .report-title h2 {

            margin: 0;

            color: #333;

            font-size: 22px;

        }


        .report-title p {

            margin-top: 6px;

            color: #777;

            font-size: 13px;

        }


        /* ==================================================
           SECTION TITLE
        ================================================== */

        .section-title {

            background: #f5f5f5;

            border-left: 4px solid #c62828;

            padding: 10px 12px;

            margin-bottom: 15px;

            color: #333;

            font-weight: bold;

        }


        /* ==================================================
           PATIENT INFORMATION
        ================================================== */

        .details {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 12px 30px;

            margin-bottom: 25px;

        }


        .detail {

            padding: 9px 0;

            border-bottom: 1px solid #eee;

        }


        .detail label {

            display: block;

            font-size: 12px;

            color: #777;

            margin-bottom: 4px;

        }


        .detail span {

            font-size: 15px;

            color: #333;

            font-weight: 500;

        }


        /* ==================================================
           TEST INFORMATION
        ================================================== */

        .test-box {

            border: 1px solid #ddd;

            border-radius: 6px;

            overflow: hidden;

            margin-bottom: 25px;

        }


        .test-row {

            display: grid;

            grid-template-columns: 1fr 2fr;

            border-bottom: 1px solid #ddd;

        }


        .test-row:last-child {

            border-bottom: none;

        }


        .test-label {

            background: #f8fafc;

            padding: 13px;

            font-weight: bold;

            color: #555;

        }


        .test-value {

            padding: 13px;

            color: #333;

        }


        /* ==================================================
           RESULT
        ================================================== */

        .result-box {

            border: 1px solid #ddd;

            border-radius: 6px;

            padding: 20px;

            margin-bottom: 25px;

            min-height: 120px;

        }


        .result-box h3 {

            margin-top: 0;

            color: #c62828;

            font-size: 17px;

            border-bottom: 1px solid #eee;

            padding-bottom: 10px;

        }


        .result-text {

            white-space: pre-line;

            line-height: 1.7;

            color: #333;

            font-size: 15px;

        }


        /* ==================================================
           GENERATED STATUS
        ================================================== */

        .generated {

            display: inline-block;

            background: #d4edda;

            color: #155724;

            border: 1px solid #b7dfc0;

            padding: 6px 12px;

            border-radius: 5px;

            font-size: 12px;

            font-weight: bold;

        }


        /* ==================================================
           FOOTER
        ================================================== */

        .report-footer {

            margin-top: 35px;

            padding-top: 20px;

            border-top: 1px solid #ddd;

            display: flex;

            justify-content: space-between;

            font-size: 12px;

            color: #777;

        }


        /* ==================================================
           BUTTONS
        ================================================== */

        .buttons {

            text-align: center;

            margin-top: 25px;

        }


        .print-btn {

            background: #16a34a;

            color: white;

            border: none;

            padding: 12px 22px;

            border-radius: 5px;

            cursor: pointer;

            font-size: 14px;

            margin-right: 8px;

        }


        .print-btn:hover {

            background: #15803d;

        }


        .back-btn {

            display: inline-block;

            background: #64748b;

            color: white;

            padding: 12px 22px;

            border-radius: 5px;

            text-decoration: none;

            font-size: 14px;

        }


        .back-btn:hover {

            background: #475569;

        }


        /* ==================================================
           PRINT
        ================================================== */

        @media print {


            body {

                background: white;

            }


            .top-bar,
            .buttons {

                display: none;

            }


            .container {

                width: 100%;

                max-width: 100%;

                margin: 0;

            }


            .report {

                box-shadow: none;

                border-radius: 0;

                padding: 20px;

            }


        }


        /* ==================================================
           MOBILE
        ================================================== */

        @media screen and (max-width: 700px) {


            .container {

                width: 95%;

            }


            .report {

                padding: 20px;

            }


            .details {

                grid-template-columns: 1fr;

            }


            .test-row {

                grid-template-columns: 1fr;

            }


            .test-label {

                border-bottom: 1px solid #ddd;

            }


            .report-footer {

                flex-direction: column;

                gap: 10px;

            }


        }


    </style>

</head>


<body>


<!-- ==================================================
     TOP BAR
================================================== -->

<div class="top-bar">


    <h2>

        Digital Laboratory Report

    </h2>


    <a href="REPORT.php">

        ← Results Management

    </a>


</div>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<div class="container">


    <div class="report">


        <!-- ==================================================
             REPORT HEADER
        ================================================== -->

        <div class="report-header">


            <h1>

                🩸 BloodCare Laboratory

            </h1>


            <h2>

                Online Blood Collection System

            </h2>


            <p>

                Digital Laboratory Test Report

            </p>


        </div>



        <!-- ==================================================
             REPORT TITLE
        ================================================== -->

        <div class="report-title">


            <h2>

                LABORATORY REPORT

            </h2>


            <p>

                Report ID:

                <strong>

                    <?php

                    echo htmlspecialchars(
                        $report['REPORT_ID']
                    );

                    ?>

                </strong>

            </p>


        </div>



        <!-- ==================================================
             PATIENT INFORMATION
        ================================================== -->

        <div class="section-title">

            Patient Information

        </div>


        <div class="details">


            <!-- PATIENT ID -->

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



            <!-- PATIENT NAME -->

            <div class="detail">

                <label>
                    Patient Name
                </label>

                <span>

                    <?php

                    echo htmlspecialchars(
                        $patient['P_NAME']
                    );

                    ?>

                </span>

            </div>



            <!-- GENDER -->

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



            <!-- AGE -->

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



            <!-- BLOOD GROUP -->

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



            <!-- PHONE -->

            <div class="detail">

                <label>
                    Phone Number
                </label>

                <span>

                    <?php

                    echo htmlspecialchars(
                        $patient['PHONE_NO']
                    );

                    ?>

                </span>

            </div>


        </div>



        <!-- ==================================================
             TEST INFORMATION
        ================================================== -->

        <div class="section-title">

            Test Information

        </div>


        <div class="test-box">


            <!-- APPOINTMENT ID -->

            <div class="test-row">


                <div class="test-label">

                    Appointment ID

                </div>


                <div class="test-value">

                    <?php

                    echo htmlspecialchars(
                        $report['APT_ID']
                    );

                    ?>

                </div>


            </div>



            <!-- SAMPLE ID -->

            <div class="test-row">


                <div class="test-label">

                    Sample ID

                </div>


                <div class="test-value">

                    <?php

                    echo htmlspecialchars(
                        $report['SAMPLE_ID']
                    );

                    ?>

                </div>


            </div>



            <!-- TEST NAME -->

            <div class="test-row">


                <div class="test-label">

                    Test Name

                </div>


                <div class="test-value">

                    <?php

                    echo htmlspecialchars(
                        $appointment['TEST']
                    );

                    ?>

                </div>


            </div>



            <!-- APPOINTMENT DATE -->

            <div class="test-row">


                <div class="test-label">

                    Appointment Date

                </div>


                <div class="test-value">

                    <?php

                    echo htmlspecialchars(
                        date(
                            "d-m-Y",
                            strtotime(
                                $appointment['APT_DATE']
                            )
                        )
                    );

                    ?>

                </div>


            </div>



            <!-- APPOINTMENT TIME -->

            <div class="test-row">


                <div class="test-label">

                    Appointment Time

                </div>


                <div class="test-value">

                    <?php

                    echo htmlspecialchars(
                        date(
                            "h:i A",
                            strtotime(
                                $appointment['APT_TIME']
                            )
                        )
                    );

                    ?>

                </div>


            </div>



            <!-- REPORT DATE -->

            <div class="test-row">


                <div class="test-label">

                    Report Date

                </div>


                <div class="test-value">

                    <?php

                    echo htmlspecialchars(
                        $formatted_report_date
                    );

                    ?>

                </div>


            </div>



            <!-- REPORT STATUS -->

            <div class="test-row">


                <div class="test-label">

                    Report Status

                </div>


                <div class="test-value">


                    <span class="generated">

                        Generated

                    </span>


                </div>


            </div>


        </div>



        <!-- ==================================================
             TEST RESULT
        ================================================== -->

        <div class="section-title">

            Test Result

        </div>


        <div class="result-box">


            <h3>

                Laboratory Result

            </h3>


            <div class="result-text">

                <?php

                echo nl2br(
                    htmlspecialchars(
                        $report['RESULT']
                    )
                );

                ?>

            </div>


        </div>



        <!-- ==================================================
             REPORT FOOTER
        ================================================== -->

        <div class="report-footer">


            <div>

                Report Date:

                <?php

                echo htmlspecialchars(
                    $formatted_report_date
                );

                ?>

            </div>


            <div>

                Report ID:

                <?php

                echo htmlspecialchars(
                    $report['REPORT_ID']
                );

                ?>

            </div>


        </div>



        <!-- ==================================================
             BUTTONS
        ================================================== -->

        <div class="buttons">


            <button
                type="button"
                class="print-btn"
                onclick="window.print();"
            >

                🖨 Print / Save Report

            </button>


            <a
                href="REPORT.php"
                class="back-btn"
            >

                Back to Results

            </a>


        </div>


    </div>


</div>


</body>

</html>
```
