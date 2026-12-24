<?php

session_start();

// Uncomment after login is ready
// if(!isset($_SESSION['admin'])){
//     header("Location: login.php");
//     exit();
// }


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
// CHECK SAMPLE ID
// ======================================================

if (!isset($_GET['sample_id']) || empty($_GET['sample_id'])) {
    die("Sample ID is missing.");
}

$sample_id = mysqli_real_escape_string(
    $conn,
    $_GET['sample_id']
);


// ======================================================
// FETCH SAMPLE DATA
// ======================================================

$sql = "SELECT
            S.*,
            P.P_NAME,
            P.E_MAIL
        FROM sample AS S
        LEFT JOIN paitents AS P
            ON S.P_ID = P.P_ID
        WHERE S.SAMPLE_ID = '$sample_id'
        LIMIT 1";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die(
        "Error fetching sample: " .
        mysqli_error($conn)
    );
}

if (mysqli_num_rows($result) == 0) {
    die("Sample not found.");
}

$sample = mysqli_fetch_assoc($result);


// ======================================================
// APPOINTMENT ID
// ======================================================

$apt_id = $sample['APT_ID'];


// ======================================================
// FETCH APPOINTMENT DATA
// ======================================================

$appointment_sql = "SELECT *
                    FROM appointements
                    WHERE APT_ID = '$apt_id'
                    LIMIT 1";

$appointment_result = mysqli_query(
    $conn,
    $appointment_sql
);

if (!$appointment_result) {
    die(
        "Error fetching appointment: " .
        mysqli_error($conn)
    );
}

if (mysqli_num_rows($appointment_result) == 0) {
    die("Appointment not found.");
}

$appointment = mysqli_fetch_assoc(
    $appointment_result
);


// ======================================================
// GENERATE REPORT
// ======================================================

if (isset($_POST['generate_report'])) {

    $p_id = mysqli_real_escape_string(
        $conn,
        $sample['P_ID']
    );

    $sample_result = mysqli_real_escape_string(
        $conn,
        $sample['RESULT']
    );

    /*
     * IMPORTANT:
     * Keep the date format compatible with your database.
     * If REPORT_DATE is VARCHAR, d-m-Y is okay.
     */
    $report_date = date("Y-m-d");

    $patient_email = trim($sample['E_MAIL']);

    $patient_name = $sample['P_NAME'];


    // ==================================================
    // CHECK PATIENT EMAIL
    // ==================================================

    if (empty($patient_email)) {

        die(
            "Report cannot be emailed because the patient's E_MAIL field is empty."
        );

    }

    if (!filter_var($patient_email, FILTER_VALIDATE_EMAIL)) {

        die(
            "Invalid patient email address: " .
            htmlspecialchars($patient_email)
        );

    }


    // ==================================================
    // CHECK IF REPORT ALREADY EXISTS
    // ==================================================

    $check_sql = "SELECT REPORT_ID
                  FROM report
                  WHERE SAMPLE_ID = '$sample_id'
                  LIMIT 1";

    $check_result = mysqli_query(
        $conn,
        $check_sql
    );

    if (!$check_result) {

        die(
            "Error checking report: " .
            mysqli_error($conn)
        );

    }


    // ==================================================
    // REPORT ID
    // ==================================================

    $report_id_to_send = 0;


    // ==================================================
    // IF REPORT ALREADY EXISTS
    // ==================================================

    if (mysqli_num_rows($check_result) > 0) {

        $existing_report = mysqli_fetch_assoc(
            $check_result
        );

        $report_id_to_send =
            $existing_report['REPORT_ID'];


        // ==================================================
        // UPDATE REPORT STATUS
        // ==================================================

        $update_report_sql = "UPDATE report
                              SET REPORT_STATUS = 'Generated'
                              WHERE REPORT_ID = '$report_id_to_send'";

        if (!mysqli_query($conn, $update_report_sql)) {

            die(
                "Report status update failed: " .
                mysqli_error($conn)
            );

        }

    }

    // ==================================================
    // CREATE NEW REPORT
    // ==================================================

    else {

        $insert_sql = "INSERT INTO report
                       (
                           SAMPLE_ID,
                           APT_ID,
                           P_ID,
                           RESULT,
                           REPORT_DATE,
                           REPORT_STATUS
                       )
                       VALUES
                       (
                           '$sample_id',
                           '$apt_id',
                           '$p_id',
                           '$sample_result',
                           '$report_date',
                           'Generated'
                       )";


        if (!mysqli_query($conn, $insert_sql)) {

            die(
                "Error generating report: " .
                mysqli_error($conn)
            );

        }


        // ==================================================
        // GET NEW REPORT ID
        // ==================================================

        $report_id_to_send = mysqli_insert_id(
            $conn
        );

    }


    // ======================================================
    // SEND EMAIL
    // ======================================================

    $mail = new PHPMailer(true);

    try {

        // ==================================================
        // SMTP CONFIGURATION
        // ==================================================

        $mail->isSMTP();

        $mail->Host = 'smtp.gmail.com';

        $mail->SMTPAuth = true;

        $mail->Username = 'ladyash2510@gmail.com';

        /*
         * IMPORTANT:
         *
         * Put your NEW Gmail App Password here.
         *
         * Example:
         *
         * $mail->Password = 'abcdefghijklmnop';
         *
         * DO NOT use your normal Gmail password.
         *
         * Enter the App Password WITHOUT spaces.
         */
        $mail->Password = 'eilt bmmr ozvn hiwp';


        $mail->SMTPSecure =
            PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = 587;


        // ==================================================
        // TEMPORARY SMTP DEBUGGING
        // ==================================================

        /*
         * Keep this enabled while testing.
         *
         * 0 = disabled
         * 2 = client/server communication
         */
        $mail->SMTPDebug = 0;


        // ==================================================
        // SENDER
        // ==================================================

        $mail->setFrom(
            'ladyash2510@gmail.com',
            'BloodCare Laboratory'
        );


        // ==================================================
        // RECEIVER
        // ==================================================

        $mail->addAddress(
            $patient_email,
            $patient_name
        );


        // ==================================================
        // EMAIL CONTENT
        // ==================================================

        $mail->isHTML(true);

        $mail->Subject =
            'Your Blood Test Report is Ready';


        $mail->Body = "

            <div style='
                font-family:Arial,sans-serif;
                padding:20px;
            '>

                <h2>
                    Your Blood Test Report is Ready
                </h2>

                <p>
                    Dear
                    <strong>" .
                    htmlspecialchars($patient_name) .
                    "</strong>,
                </p>

                <p>
                    Your blood test report has been
                    generated successfully.
                </p>

                <p>
                    <strong>Report Date:</strong>
                    " .
                    htmlspecialchars($report_date) .
                    "
                </p>

                <p>
                    You can log in to the
                    <strong>
                        BloodCare Laboratory
                    </strong>
                    to view your report.
                </p>

                <br>

                <p>
                    Thank you,<br>
                    <strong>
                        BloodCare Laboratory
                    </strong>
                </p>

            </div>

        ";


        // ==================================================
        // PLAIN TEXT EMAIL
        // ==================================================

        $mail->AltBody =
            "Dear " .
            $patient_name .
            ",\n\n" .

            "Your blood test report has been generated successfully.\n\n" .

            "Report ID: " .
            $report_id_to_send .
            "\n" .

            "Sample ID: " .
            $sample_id .
            "\n" .

            "Report Date: " .
            $report_date .
            "\n\n" .

            "You can log in to the BloodCare Laboratory Website to view your report.\n\n" .

            "Thank you,\n" .

            "BloodCare Laboratory";


        // ==================================================
        // SEND
        // ==================================================

        $mail->send();


        // ==================================================
        // EMAIL SUCCESS
        // ==================================================

        header(
            "Location: REPORT.php?report_id=" .
            urlencode($report_id_to_send)
        );

        exit();


    } catch (Exception $e) {

        echo "
        <div style='
            width:80%;
            margin:30px auto;
            padding:20px;
            background:#fee2e2;
            color:#991b1b;
            border:1px solid #fecaca;
            border-radius:8px;
            font-family:Arial;
        '>

            <h2>Email Sending Failed</h2>

            <p>
                <strong>Patient Email:</strong>
                " .
                htmlspecialchars($patient_email) .
                "
            </p>

            <p>
                <strong>PHPMailer Error:</strong>
                " .
                htmlspecialchars($mail->ErrorInfo) .
                "
            </p>

            <p>
                The report itself has already been generated
                and saved in the database.
            </p>

        </div>
        ";

        exit();

    }

}


// ======================================================
// CHECK REPORT STATUS
// ======================================================

$report_check_sql = "SELECT
                        REPORT_ID,
                        REPORT_STATUS
                     FROM report
                     WHERE SAMPLE_ID = '$sample_id'
                     LIMIT 1";

$report_check_result = mysqli_query(
    $conn,
    $report_check_sql
);


$report_exists = false;

$report_id = "";

$report_status = "";


if (
    $report_check_result &&
    mysqli_num_rows($report_check_result) > 0
) {

    $report_data = mysqli_fetch_assoc(
        $report_check_result
    );

    $report_exists = true;

    $report_id =
        $report_data['REPORT_ID'];

    $report_status =
        $report_data['REPORT_STATUS'];

}

?>


<!DOCTYPE html>

<html>

<head>

    <title>Results Management</title>

    <style>

        body {

            margin: 0;

            font-family: Arial, sans-serif;

            background: #f4f7fb;

        }


        .header {

            background: #1e293b;

            color: white;

            padding: 18px 30px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .header h2 {

            margin: 0;

        }


        .header a {

            color: white;

            text-decoration: none;

            background: #2563eb;

            padding: 10px 18px;

            border-radius: 5px;

        }


        .header a:hover {

            background: #1d4ed8;

        }


        .container {

            width: 95%;

            margin: 30px auto;

        }


        .table-container {

            width: 100%;

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

            background: white;

        }


        table th {

            background: #334155;

            color: white;

            padding: 15px;

            white-space: nowrap;

        }


        table td {

            padding: 12px;

            text-align: center;

            border-bottom: 1px solid #ddd;

        }


        table tr:hover {

            background: #f8fafc;

        }


        .result {

            max-width: 300px;

            white-space: pre-line;

            word-wrap: break-word;

            text-align: left;

        }


        .status {

            display: inline-block;

            padding: 7px 12px;

            border-radius: 5px;

            background: #dcfce7;

            color: #166534;

            border: 1px solid #22c55e;

            font-size: 13px;

        }


        .not-generated {

            display: inline-block;

            padding: 7px 12px;

            border-radius: 5px;

            background: #fef3c7;

            color: #92400e;

            border: 1px solid #f59e0b;

            font-size: 13px;

        }


        .generate-btn {

            background: #16a34a;

            color: white;

            border: none;

            padding: 8px 15px;

            border-radius: 5px;

            cursor: pointer;

            font-size: 14px;

        }


        .generate-btn:hover {

            background: #15803d;

        }


        .view-btn {

            display: inline-block;

            background: #2563eb;

            color: white;

            padding: 8px 15px;

            border-radius: 5px;

            text-decoration: none;

            font-size: 14px;

        }


        .view-btn:hover {

            background: #1d4ed8;

        }


        @media screen and (max-width: 900px) {

            .container {

                width: 98%;

            }

            table {

                min-width: 1200px;

            }

        }

    </style>

</head>


<body>


<div class="header">

    <h2>
        Results Management
    </h2>

    <a href="ADMIN_DASHBOARD.php">
        ← Dashboard
    </a>

</div>


<div class="container">

    <div class="table-container">

        <table>

            <tr>

                <th>Sample ID</th>

                <th>Appointment ID</th>

                <th>Patient Name</th>

                <th>Appointment Date</th>

                <th>Appointment Time</th>

                <th>Test</th>

                <th>Sample Date</th>

                <th>Sample Time</th>

                <th>Result</th>

                <th>Report Status</th>

                <th>Action</th>

            </tr>


            <tr>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $sample['SAMPLE_ID']
                    );
                    ?>
                </td>


                <td>
                    <?php
                    echo htmlspecialchars(
                        $sample['APT_ID']
                    );
                    ?>
                </td>


                <td>
                    <?php
                    echo htmlspecialchars(
                        $sample['P_NAME']
                    );
                    ?>
                </td>


                <td>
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
                </td>


                <td>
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
                </td>


                <td>
                    <?php
                    echo htmlspecialchars(
                        $appointment['TEST']
                    );
                    ?>
                </td>


                <td>
                    <?php
                    echo htmlspecialchars(
                        date(
                            "d-m-Y",
                            strtotime(
                                $sample['SAMPLE_DATE']
                            )
                        )
                    );
                    ?>
                </td>


                <td>
                    <?php
                    echo htmlspecialchars(
                        date(
                            "h:i A",
                            strtotime(
                                $sample['SAMPLE_TIME']
                            )
                        )
                    );
                    ?>
                </td>


                <td class="result">
                    <?php
                    echo nl2br(
                        htmlspecialchars(
                            $sample['RESULT']
                        )
                    );
                    ?>
                </td>


                <td>

                    <?php

                    if (
                        $report_exists &&
                        $report_status == "Generated"
                    ) {

                    ?>

                        <span class="status">
                            Generated
                        </span>

                    <?php

                    } else {

                    ?>

                        <span class="not-generated">
                            Not Generated
                        </span>

                    <?php

                    }

                    ?>

                </td>


                <td>

                    <?php

                    if (
                        $report_exists &&
                        $report_status == "Generated"
                    ) {

                    ?>

                        <a
                            href="report.php?report_id=<?php
                            echo urlencode(
                                $report_id
                            );
                            ?>"
                            class="view-btn"
                        >
                            View Report
                        </a>

                    <?php

                    } else {

                    ?>

                        <form
                            method="POST"
                            style="margin:0;"
                        >

                            <button
                                type="submit"
                                name="generate_report"
                                class="generate-btn"
                            >
                                Generate Report
                            </button>

                        </form>

                    <?php

                    }

                    ?>

                </td>

            </tr>

        </table>

    </div>

</div>


</body>

</html>

