<?php

session_start();





require_once "db_connection.php";


if (!isset($_SESSION['S_ID'])) {

    header("Location: LOGIN.php");
    exit();

}

$assistant_id = intval($_SESSION['S_ID']);





$assistant_sql = "

    SELECT
        S_ID,
        S_NAME,
        S_EMAIL,
        S_DESIGNATION

    FROM `lab_staff`

    WHERE S_ID = ?

    LIMIT 1

";


$assistant_stmt = mysqli_prepare(
    $conn,
    $assistant_sql
);


if (!$assistant_stmt) {

    die(
        "Assistant Query Error : "
        . mysqli_error($conn)
    );

}


mysqli_stmt_bind_param(
    $assistant_stmt,
    "i",
    $assistant_id
);


mysqli_stmt_execute(
    $assistant_stmt
);


$assistant_result =
    mysqli_stmt_get_result(
        $assistant_stmt
    );


if (
    mysqli_num_rows(
        $assistant_result
    ) == 1
) {

    $assistant =
        mysqli_fetch_assoc(
            $assistant_result
        );

    $assistant_name =
        $assistant['S_NAME'];

} else {

    session_unset();
    session_destroy();

    header("Location: LOGIN.php");
    exit();

}


mysqli_stmt_close(
    $assistant_stmt
);






$patient_count = mysqli_query(
    $conn,

    "SELECT COUNT(*) AS total
     FROM `paitents`"
);


if (!$patient_count) {

    die(
        "Patient Query Error : "
        . mysqli_error($conn)
    );

}


$patient_data =
    mysqli_fetch_assoc(
        $patient_count
    );


$total_patients =
    $patient_data['total'];





$appointment_count = mysqli_query(
    $conn,

    "SELECT COUNT(*) AS total
     FROM `appointements`"
);


if (!$appointment_count) {

    die(
        "Appointment Query Error : "
        . mysqli_error($conn)
    );

}


$appointment_data =
    mysqli_fetch_assoc(
        $appointment_count
    );


$total_appointments =
    $appointment_data['total'];





$pending_count = mysqli_query(
    $conn,

    "SELECT COUNT(*) AS total

     FROM `appointements`

     WHERE APT_STATUS = 'Pending'"
);


if (!$pending_count) {

    die(
        "Pending Query Error : "
        . mysqli_error($conn)
    );

}


$pending_data =
    mysqli_fetch_assoc(
        $pending_count
    );


$pending_appointments =
    $pending_data['total'];




$sample_count = mysqli_query(
    $conn,

    "SELECT COUNT(*) AS total

     FROM `sample`"
);


if (!$sample_count) {

    die(
        "Sample Query Error : "
        . mysqli_error($conn)
    );

}


$sample_data =
    mysqli_fetch_assoc(
        $sample_count
    );


$total_samples =
    $sample_data['total'];


$appointments = mysqli_query(
    $conn,

    "SELECT

        A.APT_ID,
        A.P_ID,
        P.P_NAME,
        A.APT_DATE,
        A.APT_TIME,
        A.P_ADDRESS,
        A.GENDER,
        A.AGE,
        A.PHONE_NO,
        A.TEST,
        A.APT_STATUS

     FROM `appointements` AS A

     LEFT JOIN `paitents` AS P

        ON A.P_ID = P.P_ID

     ORDER BY A.APT_ID DESC

     LIMIT 3"
);


if (!$appointments) {

    die(
        "Latest Appointment Query Error : "
        . mysqli_error($conn)
    );

}






$samples = mysqli_query(
    $conn,

    "SELECT *

     FROM `sample`

     ORDER BY SAMPLE_ID DESC

     LIMIT 3"
);


if (!$samples) {

    die(
        "Latest Sample Query Error : "
        . mysqli_error($conn)
    );

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Lab Assistant Dashboard
    </title>
    <link rel="stylesheet" href="Assistent_Dashboard.css">

</head>


<body>




    <div class="sidebar">


        <div class="logo">

            <h2>
                🩸 BLOOD LAB
            </h2>

            <p>
                Lab Assistant Panel
            </p>

        </div>


        <ul>


            <li>

                <a href="AASSISTANT_DASHBOARD.php">

                    🏠 Dashboard

                </a>

            </li>


            <li>

                <a href="APPOINTEMENT.php?S_ID=<?php echo urlencode($assistant_id); ?>">
                    📅 Appointements
                </a>

            </li>


            <li>

                <a href="SAMPLES.php">

                    🧪 Samples

                </a>

            </li>


            <li>

                <a href="LOGIN.php">

                    🚪 Logout

                </a>

            </li>


        </ul>

    </div>






    <div class="main">


    

    

        <div class="header">


            <div class="welcome">

                <h1>

                    Welcome,

                    <?php

                    echo htmlspecialchars(
                        $assistant_name
                    );

                    ?>

                    👋

                </h1>


                <p>

                    Lab Assistant Dashboard

                </p>

            </div>


            <a href="LOGIN.php" class="logout">

                Logout

            </a>


        </div>




    

        <div class="cards">


            <div class="card">

                <h2>

                    <?php

                    echo $total_patients;

                    ?>

                </h2>

                <p>

                    Total Patients

                </p>

            </div>


            <div class="card">

                <h2>

                    <?php

                    echo $total_appointments;

                    ?>

                </h2>

                <p>

                    Total Appointments

                </p>

            </div>


            <div class="card">

                <h2>

                    <?php

                    echo $pending_appointments;

                    ?>

                </h2>

                <p>

                    Pending Appointments

                </p>

            </div>


            <div class="card">

                <h2>

                    <?php

                    echo $total_samples;

                    ?>

                </h2>

                <p>

                    Blood Samples

                </p>

            </div>


        </div>



    


        <div class="section" id="appointments">


            <h2>

                Latest 3 Appointments

            </h2>


            <div class="table-container">


                <table>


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
                            Gender
                        </th>

                        <th>
                            Age
                        </th>

                        <th>
                            Test
                        </th>

                        <th>
                            Status
                        </th>

                    </tr>


                    <?php

                    
        
                    

                    if (
                        mysqli_num_rows(
                            $appointments
                        ) > 0
                    ) {


                        while (
                            $row =
                            mysqli_fetch_assoc(
                                $appointments
                            )
                        ) {


                            /* ==============================================
                               GET STATUS
                            ============================================== */

                            $appointment_status =
                                !empty(
                                $row['APT_STATUS']
                            )
                                ? trim(
                                    $row['APT_STATUS']
                                )
                                : "Pending";


                            /* ==============================================
                               STATUS CLASS
                            ============================================== */

                            $status_class =
                                strtolower(
                                    str_replace(
                                        " ",
                                        "-",
                                        $appointment_status
                                    )
                                );

                            ?>

                            <tr>


                                <!-- PATIENT NAME -->

                                <td>

                                    <?php

                                    if (
                                        !empty(
                                        $row['P_NAME']
                                    )
                                    ) {

                                        echo htmlspecialchars(
                                            $row['P_NAME']
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>

                                </td>


                                <!-- DATE -->

                                <td>

                                    <?php

                                    if (
                                        !empty(
                                        $row['APT_DATE']
                                    )
                                        &&
                                        $row['APT_DATE']
                                        != "0000-00-00"
                                    ) {

                                        echo date(
                                            "d-m-Y",
                                            strtotime(
                                                $row['APT_DATE']
                                            )
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>

                                </td>


                                <!-- TIME -->

                                <td>

                                    <?php

                                    if (
                                        !empty(
                                        $row['APT_TIME']
                                    )
                                    ) {

                                        echo date(
                                            "h:i A",
                                            strtotime(
                                                $row['APT_TIME']
                                            )
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>

                                </td>


                                <!-- GENDER -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $row['GENDER']
                                    );

                                    ?>

                                </td>


                                <!-- AGE -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $row['AGE']
                                    );

                                    ?>

                                </td>


                                <!-- TEST -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $row['TEST']
                                    );

                                    ?>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span class="status
                            <?php

                            echo htmlspecialchars(
                                $status_class
                            );

                            ?>">

                                        <?php

                                        echo htmlspecialchars(
                                            $appointment_status
                                        );

                                        ?>

                                    </span>

                                </td>


                            </tr>


                            <?php

                        }


                    } else {

                        ?>

                        <tr>

                            <td colspan="7" class="no-data">

                                No Appointments Found.

                            </td>

                        </tr>

                        <?php

                    }

                    ?>


                </table>

            </div>

        </div>



    
 
    

        <div class="section" id="samples">


            <h2>

                Latest 3 Sample Records

            </h2>


            <div class="table-container">


                <table>


                    <tr>

                        <th>
                            Sample ID
                        </th>

                        <th>
                            Appointment ID
                        </th>

                        <th>
                            Patient ID
                        </th>

                        <th>
                            Sample Date
                        </th>

                        <th>
                            Sample Time
                        </th>

                        <th>
                            Result
                        </th>

                    </tr>


                    <?php

         

                    if (
                        mysqli_num_rows(
                            $samples
                        ) > 0
                    ) {


                        while (
                            $sample =
                            mysqli_fetch_assoc(
                                $samples
                            )
                        ) {

                            ?>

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
                                        $sample['P_ID']
                                    );

                                    ?>

                                </td>


                                <td>

                                    <?php

                                    if (
                                        !empty(
                                        $sample['SAMPLE_DATE']
                                    )
                                        &&
                                        $sample['SAMPLE_DATE']
                                        != "0000-00-00"
                                    ) {

                                        echo date(
                                            "d-m-Y",
                                            strtotime(
                                                $sample['SAMPLE_DATE']
                                            )
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>

                                </td>


                                <td>

                                    <?php

                                    if (
                                        !empty(
                                        $sample['SAMPLE_TIME']
                                    )
                                    ) {

                                        echo date(
                                            "h:i A",
                                            strtotime(
                                                $sample['SAMPLE_TIME']
                                            )
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>

                                </td>


                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $sample['RESULT']
                                    );

                                    ?>

                                </td>


                            </tr>


                            <?php

                        }


                    } else {

                        ?>

                        <tr>

                            <td colspan="6" class="no-data">

                                No Sample Records Found.

                            </td>

                        </tr>

                        <?php

                    }

                    ?>


                </table>

            </div>

        </div>


    </div>


</body>

</html>


<?php

mysqli_close(
    $conn
);

?>