<?php
session_start();

// Uncomment after login is ready
// if(!isset($_SESSION['admin'])){
//     header("Location: login.php");
//     exit();
// }


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";


// ======================================================
// CHECK APPOINTMENT ID
// ======================================================

if (!isset($_GET['apt_id']) || empty($_GET['apt_id'])) {

    die("Appointment ID is missing.");

}

$apt_id = mysqli_real_escape_string(
    $conn,
    $_GET['apt_id']
);


// ======================================================
// FETCH SAMPLE DATA
// ======================================================

$sql = "SELECT *
        FROM sample
        WHERE APT_ID = '$apt_id'
        ORDER BY SAMPLE_ID DESC
        LIMIT 1";

$result = mysqli_query($conn, $sql);


if (!$result) {

    die(
        "Error fetching sample: " .
        mysqli_error($conn)
    );

}


if (mysqli_num_rows($result) == 0) {

    die("No sample found for this appointment.");

}


$sample = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Generate Report</title>


    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }


        /* ================= HEADER ================= */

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


        /* ================= CONTAINER ================= */

        .container {

            width: 65%;

            margin: 30px auto;

        }


        /* ================= CARD ================= */

        .card {

            background: white;

            padding: 30px;

            border-radius: 8px;

        }


        .card h3 {

            margin-top: 0;

            color: #1e293b;

            border-bottom: 1px solid #ddd;

            padding-bottom: 12px;

        }


        /* ================= FORM ================= */

        .form-group {

            margin-bottom: 20px;

        }


        label {

            display: block;

            font-weight: bold;

            margin-bottom: 7px;

            color: #334155;

        }


        input,
        textarea {

            width: 100%;

            padding: 11px;

            box-sizing: border-box;

            border: 1px solid #cbd5e1;

            border-radius: 5px;

            font-size: 14px;

            background: #f1f5f9;

            color: #334155;

        }


        textarea {

            min-height: 140px;

            resize: vertical;

            white-space: pre-line;

        }


        input:disabled,
        textarea:disabled {

            opacity: 1;

            cursor: not-allowed;

        }


        /* ================= GENERATE BUTTON ================= */

        .print-btn {

            background: #16a34a;

            color: white;

            border: none;

            padding: 12px 22px;

            border-radius: 5px;

            cursor: pointer;

            font-size: 15px;

        }


        .print-btn:hover {

            background: #15803d;

        }


        /* ================= BACK BUTTON ================= */

        .back-btn {

            display: inline-block;

            margin-left: 10px;

            background: #64748b;

            color: white;

            padding: 12px 22px;

            border-radius: 5px;

            text-decoration: none;

        }


        .back-btn:hover {

            background: #475569;

        }


        /* ================= RESPONSIVE ================= */

        @media screen and (max-width: 800px) {

            .container {

                width: 90%;

            }

        }

    </style>

</head>


<body>


<!-- ==================================================
     HEADER
================================================== -->

<div class="header">

    <h2>
        Generate Report
    </h2>


    <a href="REPORT.php">
        ← Back
    </a>

</div>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<div class="container">


    <div class="card">


        <h3>
            Sample Details
        </h3>



        <!-- ==================================================
             FORM
        ================================================== -->

        <form>


            <!-- ==========================================
                 SAMPLE ID
            =========================================== -->

            <div class="form-group">

                <label>
                    Sample ID
                </label>

                <input
                    type="text"
                    value="<?php

                    echo htmlspecialchars(
                        $sample['SAMPLE_ID']
                    );

                    ?>"
                    disabled
                >

            </div>



            <!-- ==========================================
                 APPOINTMENT ID
            =========================================== -->

            <div class="form-group">

                <label>
                    Appointment ID
                </label>

                <input
                    type="text"
                    value="<?php

                    echo htmlspecialchars(
                        $sample['APT_ID']
                    );

                    ?>"
                    disabled
                >

            </div>



            <!-- ==========================================
                 PATIENT ID
            =========================================== -->

            <div class="form-group">

                <label>
                    Patient ID
                </label>

                <input
                    type="text"
                    value="<?php

                    echo htmlspecialchars(
                        $sample['P_ID']
                    );

                    ?>"
                    disabled
                >

            </div>



            <!-- ==========================================
                 SAMPLE DATE
            =========================================== -->

            <div class="form-group">

                <label>
                    Sample Date
                </label>

                <input
                    type="text"
                    value="<?php

                    echo htmlspecialchars(
                        $sample['SAMPLE_DATE']
                    );

                    ?>"
                    disabled
                >

            </div>



            <!-- ==========================================
                 SAMPLE TIME
            =========================================== -->

            <div class="form-group">

                <label>
                    Sample Time
                </label>

                <input
                    type="text"
                    value="<?php

                    echo htmlspecialchars(
                        $sample['SAMPLE_TIME']
                    );

                    ?>"
                    disabled
                >

            </div>



            <!-- ==========================================
                 RESULT
            =========================================== -->

            <div class="form-group">

                <label>
                    Result
                </label>

                <textarea disabled><?php

                    echo htmlspecialchars(
                        $sample['RESULT']
                    );

                    ?></textarea>

            </div>



            <!-- ==========================================
                 BUTTONS
            =========================================== -->

            <button
                type="button"
                class="print-btn"
                onclick="window.location.href='REPORTS.php?apt_id=<?php echo urlencode($sample['APT_ID']); ?>&sample_id=<?php echo urlencode($sample['SAMPLE_ID']); ?>';"
            >

                Generate Report

            </button>


            <a
                href="REPORT.php"
                class="back-btn"
            >

                Back

            </a>


        </form>


    </div>


</div>


</body>

</html>