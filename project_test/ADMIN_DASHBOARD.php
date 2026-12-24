<?php

session_start();


/* =====================================================
   DATABASE CONNECTION
===================================================== */

require_once "db_connection.php";


/* =====================================================
   REAL DASHBOARD COUNTS
===================================================== */


/* ================= TOTAL PATIENTS ================= */

$patient_sql = "
    SELECT COUNT(*) AS total_patients
    FROM `paitents`
";

$patient_result = mysqli_query(
    $conn,
    $patient_sql
);


if ($patient_result) {

    $patient_data =
        mysqli_fetch_assoc(
            $patient_result
        );

    $total_patients =
        $patient_data['total_patients'];

} else {

    $total_patients = 0;

}


/* ================= TOTAL LAB ASSISTANTS ================= */

$assistant_sql = "
    SELECT COUNT(*) AS total_assistants
    FROM `lab_staff`
    WHERE S_DESIGNATION = 'Lab Assistant'
";

$assistant_result = mysqli_query(
    $conn,
    $assistant_sql
);


if ($assistant_result) {

    $assistant_data =
        mysqli_fetch_assoc(
            $assistant_result
        );

    $total_assistants =
        $assistant_data['total_assistants'];

} else {

    $total_assistants = 0;

}


/* ================= TOTAL APPOINTMENTS ================= */

$appointment_sql = "
    SELECT COUNT(*) AS total_appointments
    FROM `appointements`
";

$appointment_result = mysqli_query(
    $conn,
    $appointment_sql
);


if ($appointment_result) {

    $appointment_data =
        mysqli_fetch_assoc(
            $appointment_result
        );

    $total_appointments =
        $appointment_data['total_appointments'];

} else {

    $total_appointments = 0;

}


/* ================= PENDING REPORTS ================= */

$report_sql = "
    SELECT COUNT(*) AS pending_reports
    FROM `report`
    WHERE REPORT_STATUS = 'Pending'
";

$report_result = mysqli_query(
    $conn,
    $report_sql
);


if ($report_result) {

    $report_data =
        mysqli_fetch_assoc(
            $report_result
        );

    $pending_reports =
        $report_data['pending_reports'];

} else {

    $pending_reports = 0;

}


/* =====================================================
   REAL RECENT PATIENTS
===================================================== */

/*
   Latest 3 patients according to P_ID
*/

$recent_patient_sql = "
    SELECT
        P_ID,
        P_NAME,
        GENDER,
        BLOOD_GROUP,
        PHONE_NO
    FROM `paitents`
    ORDER BY P_ID DESC
    LIMIT 3
";


$recent_patient_result = mysqli_query(
    $conn,
    $recent_patient_sql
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
        Admin Dashboard
    </title>

    <link rel="stylesheet" href="Admin_Dashboard.css">

</head>


<body>


    <!-- =====================================================
         SIDEBAR
    ===================================================== -->

    <div class="sidebar">


        <div class="logo">


            <h2>
                🩸 BLOOD LAB
            </h2>


            <p>
                Admin Panel
            </p>


        </div>


        <ul>


            <li>

                <a href="ADMIN_DASHBOARD.PHP">

                    🏠 Dashboard

                </a>

            </li>


            <li>

                <a href="PAITENT.php">

                    👨 Patients

                </a>

            </li>


            <li>

                <a href="ASSISTANT.php">

                    🧑‍🔬 Lab Assistants

                </a>

            </li>


            <li>

                <a href="ADMIN_APPOINTEMENT.php">

                    📅 Appointments

                </a>

            </li>


            <li>

                <a href="TEST.php">

                    🧪 Tests

                </a>

            </li>


            <li>

                <a href="REPORT.php">

                    📄 Reports

                </a>

            </li>


            <li>

                <a href="BILL.PHP">

                    💳 Bills

                </a>

            </li>


            <li>

                <a href="LOGIN.php">

                    🚪 Logout

                </a>

            </li>


        </ul>


    </div>



    <!-- =====================================================
         MAIN
    ===================================================== -->

    <div class="main">


        <!-- =================================================
             HEADER
        ================================================= -->

        <div class="header">


            <h1>

                Welcome, Admin👋

            </h1>


            <a
                href="LOGIN.PHP"
                class="logout"
            >

                Logout

            </a>


        </div>



        <!-- =================================================
             DASHBOARD CARDS
        ================================================= -->

        <div class="cards">


            <!-- TOTAL PATIENTS -->

            <div class="card">


                <h2>

                    <?php

                    echo htmlspecialchars(
                        $total_patients
                    );

                    ?>

                </h2>


                <p>

                    Total Patients

                </p>


            </div>



            <!-- LAB ASSISTANTS -->

            <div class="card">


                <h2>

                    <?php

                    echo htmlspecialchars(
                        $total_assistants
                    );

                    ?>

                </h2>


                <p>

                    Lab Assistants

                </p>


            </div>



            <!-- APPOINTMENTS -->

            <div class="card">


                <h2>

                    <?php

                    echo htmlspecialchars(
                        $total_appointments
                    );

                    ?>

                </h2>


                <p>

                    Appointments

                </p>


            </div>



            <!-- PENDING REPORTS -->

            <div class="card">


                <h2>

                    <?php

                    echo htmlspecialchars(
                        $pending_reports
                    );

                    ?>

                </h2>


                <p>

                    Pending Reports

                </p>


            </div>


        </div>



        <!-- =================================================
             REAL RECENT PATIENTS
        ================================================= -->

        <div class="section">


            <h2>

                Recent Patients

            </h2>


            <table>


                <tr>


                    <th>
                        ID
                    </th>


                    <th>
                        Name
                    </th>


                    <th>
                        Gender
                    </th>


                    <th>
                        Blood Group
                    </th>


                    <th>
                        Phone
                    </th>


                    <th>
                        Action
                    </th>


                </tr>



                <?php


                if (
                    $recent_patient_result &&
                    mysqli_num_rows(
                        $recent_patient_result
                    ) > 0
                ) {


                    while (
                        $patient =
                        mysqli_fetch_assoc(
                            $recent_patient_result
                        )
                    ) {


                ?>


                    <tr>


                        <!-- ID -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $patient['P_ID']
                            );

                            ?>

                        </td>



                        <!-- NAME -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $patient['P_NAME']
                            );

                            ?>

                        </td>



                        <!-- GENDER -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $patient['GENDER']
                            );

                            ?>

                        </td>



                        <!-- BLOOD GROUP -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $patient['BLOOD_GROUP']
                            );

                            ?>

                        </td>



                        <!-- PHONE -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $patient['PHONE_NO']
                            );

                            ?>

                        </td>



                        <!-- ACTION -->

                        <td>


                            <a
                                href="PAITENTUPDATE.php?id=<?php

                                echo urlencode(
                                    $patient['P_ID']
                                );

                                ?>"
                                class="btn view"
                            >

                                View

                            </a>



                            <a
                                href="PAITENTDELETE.php?id=<?php

                                echo urlencode(
                                    $patient['P_ID']
                                );

                                ?>"
                                class="btn delete"

                                onclick="
                                    return confirm(
                                        'Are you sure you want to delete this patient?'
                                    );
                                "
                            >

                                Delete

                            </a>


                        </td>


                    </tr>


                <?php


                    }


                } else {


                ?>


                    <tr>


                        <td
                            colspan="6"
                            class="no-data"
                        >

                            No Patients Found.

                        </td>


                    </tr>


                <?php


                }


                ?>


            </table>


        </div>



        <!-- =================================================
             QUICK ACTIONS
        ================================================= -->

        <div class="section">


            <h2>

                Quick Actions

            </h2>


            <table>


                <tr>


                    <th>
                        Module
                    </th>


                    <th>
                        Actions
                    </th>


                </tr>



                <!-- PATIENTS -->

                <tr>


                    <td>
                        Patients
                    </td>


                    <td>


                        <a
                            href="PAITENT.php"
                            class="btn manage"
                        >

                            Manage Patients

                        </a>


                    </td>


                </tr>



                <!-- LAB ASSISTANTS -->

                <tr>


                    <td>
                        Lab Assistants
                    </td>


                    <td>


                        <a
                            href="ASSISTANT_ADD.php"
                            class="btn add"
                        >

                            Add Assistant

                        </a>


                        <a
                            href="ASSISTANT.php"
                            class="btn manage"
                        >

                            Manage Assistants

                        </a>


                    </td>


                </tr>



                <!-- TESTS -->

                <tr>


                    <td>
                        Tests
                    </td>


                    <td>


                        <a
                            href="TEST_ADD.php"
                            class="btn add"
                        >

                            Add Test

                        </a>


                        <a
                            href="TEST.php"
                            class="btn manage"
                        >

                            Manage Tests

                        </a>


                    </td>


                </tr>



                <!-- REPORTS -->

                <tr>


                    <td>
                        Reports
                    </td>


                    <td>


                        <a
                            href="REPORT.php"
                            class="btn view"
                        >

                            Generate Report

                        </a>


                    </td>


                </tr>



                <!-- BILLS -->

                <tr>


                    <td>
                        Bills
                    </td>


                    <td>


                        <a
                            href="#"
                            class="btn bill"
                        >

                            Generate Bill

                        </a>


                    </td>


                </tr>


            </table>


        </div>


    </div>


</body>


</html>


<?php

/* =====================================================
   CLOSE DATABASE CONNECTION
===================================================== */

mysqli_close($conn);

?>