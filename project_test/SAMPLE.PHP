<?php

session_start();

// Uncomment after login is ready
// if(!isset($_SESSION['lab_assistant'])){
//     header("Location: login.php");
//     exit();
// }


// =====================================================
// DATABASE CONNECTION
// =====================================================

require_once "db_connection.php";

$message = "";
$error = "";


// =====================================================
// CHECK APPOINTMENT ID
// =====================================================

if (!isset($_GET['APT_ID']) || empty($_GET['APT_ID'])) {
    die("Appointment ID is missing.");
}

$apt_id = mysqli_real_escape_string(
    $conn,
    $_GET['APT_ID']
);


// =====================================================
// UPDATE APPOINTMENT STATUS TO IN PROCESS
// =====================================================

$update_status_sql = "
    UPDATE appointements
    SET APT_STATUS = 'in process'
    WHERE APT_ID = '$apt_id'
";


if (!mysqli_query($conn, $update_status_sql)) {

    die(
        "Error updating appointment status: " .
        mysqli_error($conn)
    );

}


// =====================================================
// FETCH APPOINTMENT
// =====================================================

$sql = "SELECT * FROM appointements
        WHERE APT_ID = '$apt_id'
        LIMIT 1";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 0) {
    die("Appointment not found.");
}

$appointment = mysqli_fetch_assoc($result);


// =====================================================
// GET APPOINTMENT DATA
// =====================================================

$p_id = $appointment['P_ID'];
$test = $appointment['TEST'];


// =====================================================
// GET PATIENT NAME
// =====================================================

$p_name = "";


// If P_NAME exists in appointment table
if (isset($appointment['P_NAME'])) {

    $p_name = $appointment['P_NAME'];

}


// If patient name is not in appointment table,
// get it from paitents table

if (empty($p_name)) {

    $patient_sql = "SELECT P_NAME
                    FROM paitents
                    WHERE P_ID = '$p_id'
                    LIMIT 1";

    $patient_result = mysqli_query(
        $conn,
        $patient_sql
    );

    if (
        $patient_result &&
        mysqli_num_rows($patient_result) > 0
    ) {

        $patient = mysqli_fetch_assoc(
            $patient_result
        );

        $p_name = $patient['P_NAME'];
    }
}


// =====================================================
// CANCEL SAMPLE
// =====================================================
// If Cancel is clicked:
// 1. Appointment status becomes pending
// 2. User goes back to APPOINTEMENT.php
// =====================================================

if (isset($_POST['cancel_appointment'])) {

    $cancel_apt_id = mysqli_real_escape_string(
        $conn,
        $_POST['apt_id']
    );


    $cancel_sql = "UPDATE appointements
                   SET apt_status = 'pending'
                   WHERE APT_ID = '$cancel_apt_id'";


    if (mysqli_query($conn, $cancel_sql)) {

        header("Location: APPOINTEMENT.php");
        exit();

    } else {

        $error = "Error updating appointment status: "
            . mysqli_error($conn);

    }
}


// =====================================================
// SAVE SAMPLE
// =====================================================

if (isset($_POST['save_sample'])) {

    $apt_id_post = mysqli_real_escape_string(
        $conn,
        $_POST['apt_id']
    );


    $p_id_post = mysqli_real_escape_string(
        $conn,
        $_POST['p_id']
    );


    $sample_date = mysqli_real_escape_string(
        $conn,
        $_POST['sample_date']
    );


    $sample_time = mysqli_real_escape_string(
        $conn,
        $_POST['sample_time']
    );


    // =================================================
    // CREATE RESULT
    // =================================================

    $result_text = "";


    // =================================================
    // COMPLETE BLOOD COUNT
    // =================================================

    if ($test == "Complete Blood Count (CBC)") {

        $hemoglobin = mysqli_real_escape_string(
            $conn,
            $_POST['hemoglobin']
        );


        $rbc = mysqli_real_escape_string(
            $conn,
            $_POST['rbc']
        );


        $wbc = mysqli_real_escape_string(
            $conn,
            $_POST['wbc']
        );


        $platelets = mysqli_real_escape_string(
            $conn,
            $_POST['platelets']
        );


        $result_text =
            "Hemoglobin: " . $hemoglobin . "\n" .
            "RBC: " . $rbc . "\n" .
            "WBC: " . $wbc . "\n" .
            "Platelets: " . $platelets;
    }


    // =================================================
    // BLOOD SUGAR TEST
    // =================================================
    elseif ($test == "Blood Sugar Test") {

        $blood_sugar = mysqli_real_escape_string(
            $conn,
            $_POST['blood_sugar']
        );


        $result_text =
            "Blood Sugar Level: " .
            $blood_sugar;
    }


    // =================================================
    // BLOOD GROUP TEST
    // =================================================
    elseif ($test == "Blood Group Test") {

        $blood_group = mysqli_real_escape_string(
            $conn,
            $_POST['blood_group']
        );


        $result_text =
            "Blood Group: " .
            $blood_group;
    }


    // =================================================
    // HEMOGLOBIN TEST
    // =================================================
    elseif ($test == "Hemoglobin Test") {

        $hemoglobin = mysqli_real_escape_string(
            $conn,
            $_POST['hemoglobin']
        );


        $result_text =
            "Hemoglobin Level: " .
            $hemoglobin;
    }


    // =================================================
    // UNKNOWN TEST
    // =================================================
    else {

        $error = "Unknown test selected.";

    }


    // =================================================
    // SAVE DATA
    // =================================================

    if (empty($error)) {

        // Start transaction
        mysqli_begin_transaction($conn);


        try {


            // =========================================
            // INSERT SAMPLE
            // =========================================

            $insert_sql = "INSERT INTO sample
            (
                APT_ID,
                P_ID,
                SAMPLE_DATE,
                SAMPLE_TIME,
                RESULT
            )
            VALUES
            (
                '$apt_id_post',
                '$p_id_post',
                '$sample_date',
                '$sample_time',
                '$result_text'
            )";


            if (!mysqli_query($conn, $insert_sql)) {

                throw new Exception(
                    "Error saving sample: " .
                    mysqli_error($conn)
                );

            }


            // =========================================
            // UPDATE APPOINTMENT STATUS
            // =========================================

            $update_sql = "UPDATE appointements
                           SET apt_status = 'completed'
                           WHERE APT_ID = '$apt_id_post'";


            if (!mysqli_query($conn, $update_sql)) {

                throw new Exception(
                    "Error updating appointment status: " .
                    mysqli_error($conn)
                );

            }


            // =========================================
            // COMMIT
            // =========================================

            mysqli_commit($conn);


            // =========================================
            // REDIRECT TO SAMPLES.PHP
            // =========================================

            header("Location: samples.php");
            exit();


        } catch (Exception $e) {

            // Undo changes if anything fails
            mysqli_rollback($conn);

            $error = $e->getMessage();

        }

    }

}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Add Sample Result</title>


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

            width: 70%;

            margin: 30px auto;

        }


        /* ================= CARD ================= */

        .card {

            background: white;

            padding: 30px;

            border-radius: 8px;

            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);

        }


        .card h3 {

            margin-top: 0;

            color: #1e293b;

            border-bottom: 1px solid #ddd;

            padding-bottom: 12px;

        }


        /* ================= MESSAGE ================= */

        .message {

            background: #dcfce7;

            color: #166534;

            padding: 12px;

            border-radius: 5px;

            margin-bottom: 20px;

        }


        .error {

            background: #fee2e2;

            color: #991b1b;

            padding: 12px;

            border-radius: 5px;

            margin-bottom: 20px;

        }


        /* ================= APPOINTMENT INFO ================= */

        .info-grid {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 15px;

            margin-bottom: 25px;

        }


        .info-box {

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            padding: 12px;

            border-radius: 5px;

        }


        .info-box strong {

            display: block;

            margin-bottom: 5px;

            color: #475569;

        }


        /* ================= FORM ================= */

        .form-group {

            margin-bottom: 18px;

        }


        label {

            display: block;

            font-weight: bold;

            margin-bottom: 7px;

            color: #334155;

        }


        input,
        select {

            width: 100%;

            padding: 11px;

            border: 1px solid #cbd5e1;

            border-radius: 5px;

            box-sizing: border-box;

            font-size: 14px;

        }


        input:focus,
        select:focus {

            outline: none;

            border-color: #2563eb;

        }


        /* ================= TEST SECTION ================= */

        .test-section {

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            padding: 20px;

            border-radius: 6px;

            margin-bottom: 20px;

        }


        .test-section h4 {

            margin-top: 0;

            color: #1e293b;

        }


        /* ================= BUTTONS ================= */

        .save-btn {

            background: #16a34a;

            color: white;

            border: none;

            padding: 12px 22px;

            border-radius: 5px;

            cursor: pointer;

            font-size: 15px;

        }


        .save-btn:hover {

            background: #15803d;

        }


        .back-btn {

            display: inline-block;

            margin-left: 10px;

            background: #64748b;

            color: white;

            padding: 12px 22px;

            border-radius: 5px;

            text-decoration: none;

            border: none;

            cursor: pointer;

            font-size: 15px;

        }


        .back-btn:hover {

            background: #475569;

        }


        /* ================= RESPONSIVE ================= */

        @media screen and (max-width: 800px) {

            .container {

                width: 90%;

            }


            .info-grid {

                grid-template-columns: 1fr;

            }

        }
    </style>

</head>


<body>


    <!-- =====================================================
     HEADER
===================================================== -->

    <div class="header">

        <h2>
            Add Sample Result
        </h2>


        <a href="APPOINTEMENT.php">
            ← Appointments
        </a>

    </div>



    <!-- =====================================================
     MAIN CONTAINER
===================================================== -->

    <div class="container">


        <?php

        if (!empty($message)) {

            echo "
        <div class='message'>
            " .
                htmlspecialchars($message) .
                "
        </div>
        ";

        }


        if (!empty($error)) {

            echo "
        <div class='error'>
            " .
                htmlspecialchars($error) .
                "
        </div>
        ";

        }

        ?>


        <div class="card">


            <h3>
                Appointment Details
            </h3>


            <!-- =================================================
             APPOINTMENT INFORMATION
        ================================================== -->

            <div class="info-grid">


                <div class="info-box">

                    <strong>
                        Appointment ID
                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $appointment['APT_ID']
                    );

                    ?>

                </div>


                <div class="info-box">

                    <strong>
                        Patient ID
                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $appointment['P_ID']
                    );

                    ?>

                </div>


                <div class="info-box">

                    <strong>
                        Patient Name
                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $p_name
                    );

                    ?>

                </div>


                <div class="info-box">

                    <strong>
                        Test
                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $test
                    );

                    ?>

                </div>


                <div class="info-box">

                    <strong>
                        Appointment Date
                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $appointment['APT_DATE']
                    );

                    ?>

                </div>


                <div class="info-box">

                    <strong>
                        Appointment Time
                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $appointment['APT_TIME']
                    );

                    ?>

                </div>


            </div>



            <!-- =================================================
             SAMPLE FORM
        ================================================== -->

            <form method="POST">


                <!-- =============================================
                 APPOINTMENT ID
            ============================================== -->

                <input type="hidden" name="apt_id" value="<?php

                echo htmlspecialchars(
                    $appointment['APT_ID']
                );

                ?>">


                <!-- =============================================
                 PATIENT ID
            ============================================== -->

                <input type="hidden" name="p_id" value="<?php

                echo htmlspecialchars(
                    $appointment['P_ID']
                );

                ?>">



                <!-- =============================================
                 SAMPLE DATE
            ============================================== -->

                <div class="form-group">

                    <label>
                        Sample Date
                    </label>


                    <input type="date" name="sample_date" value="<?php
                    echo date('Y-m-d');
                    ?>" required>

                </div>



                <!-- =============================================
                 SAMPLE TIME
            ============================================== -->

                <div class="form-group">

                    <label>
                        Sample Time
                    </label>


                    <input type="time" name="sample_time" value="<?php
                    echo date('H:i');
                    ?>" required>

                </div>



                <!-- =============================================
                 CBC
            ============================================== -->

                <?php

                if (
                    $test ==
                    "Complete Blood Count (CBC)"
                ) {

                    ?>

                    <div class="test-section">

                        <h4>
                            Complete Blood Count (CBC)
                        </h4>


                        <div class="form-group">

                            <label>
                                Hemoglobin
                            </label>


                            <input type="text" name="hemoglobin" placeholder="Enter Hemoglobin" required>

                        </div>


                        <div class="form-group">

                            <label>
                                RBC
                            </label>


                            <input type="text" name="rbc" placeholder="Enter RBC" required>

                        </div>


                        <div class="form-group">

                            <label>
                                WBC
                            </label>


                            <input type="text" name="wbc" placeholder="Enter WBC" required>

                        </div>


                        <div class="form-group">

                            <label>
                                Platelets
                            </label>


                            <input type="text" name="platelets" placeholder="Enter Platelets" required>

                        </div>

                    </div>

                    <?php

                }


                // =============================================
                // BLOOD SUGAR
                // =============================================
                elseif (
                    $test ==
                    "Blood Sugar Test"
                ) {

                    ?>

                    <div class="test-section">

                        <h4>
                            Blood Sugar Test
                        </h4>


                        <div class="form-group">

                            <label>
                                Blood Sugar Level
                            </label>


                            <input type="text" name="blood_sugar" placeholder="Enter Blood Sugar Level" required>

                        </div>

                    </div>

                    <?php

                }


                // =============================================
                // BLOOD GROUP
                // =============================================
                elseif (
                    $test ==
                    "Blood Group Test"
                ) {

                    ?>

                    <div class="test-section">

                        <h4>
                            Blood Group Test
                        </h4>


                        <div class="form-group">

                            <label>
                                Blood Group
                            </label>


                            <select name="blood_group" required>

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

                    <?php

                }


                // =============================================
                // HEMOGLOBIN
                // =============================================
                elseif (
                    $test ==
                    "Hemoglobin Test"
                ) {

                    ?>

                    <div class="test-section">

                        <h4>
                            Hemoglobin Test
                        </h4>


                        <div class="form-group">

                            <label>
                                Hemoglobin Level
                            </label>


                            <input type="text" name="hemoglobin" placeholder="Enter Hemoglobin Level" required>

                        </div>

                    </div>

                    <?php

                }


                // =============================================
                // UNKNOWN TEST
                // =============================================
                else {

                    ?>

                    <div class="error">

                        Unknown Test:

                        <strong>

                            <?php

                            echo htmlspecialchars(
                                $test
                            );

                            ?>

                        </strong>

                    </div>

                    <?php

                }

                ?>



                <!-- =================================================
                 BUTTONS
            ================================================== -->

                <button type="submit" name="save_sample" class="save-btn">
                    Save Sample
                </button>



                <!-- =================================================
                 CANCEL BUTTON
            ================================================== -->

                <button type="submit" name="cancel_appointment" class="back-btn"
                    onclick="return confirm('Are you sure you want to cancel?');">
                    Cancel
                </button>


            </form>


        </div>


    </div>


</body>

</html>