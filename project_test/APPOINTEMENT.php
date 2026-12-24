<?php

session_start();

/* Uncomment after login is ready
if(!isset($_SESSION['lab_assistant'])){
    header("Location: login.php");
    exit();
}
*/


/* ======================================================
   DATABASE CONNECTION
====================================================== */

require_once "db_connection.php";

/* ======================================================
   UPDATE APPOINTMENT STATUS
====================================================== */

$message = "";

if (isset($_POST['update_status'])) {

    $APT_ID = isset($_POST['APT_ID'])
        ? intval($_POST['APT_ID'])
        : 0;

    $APT_STATUS = isset($_POST['APT_STATUS'])
        ? trim($_POST['APT_STATUS'])
        : "";


    /* ==================================================
       ALLOWED STATUS
    ================================================== */

    $allowed_status = array(
        "Pending",
        "In Process",
        "Completed"
    );


    if ($APT_ID <= 0) {

        $message = "Invalid Appointment ID.";

    }

    elseif (!in_array($APT_STATUS, $allowed_status)) {

        $message = "Invalid appointment status.";

    }

    else {

        /* ==================================================
           CHECK CURRENT DATABASE STATUS
        ================================================== */

        $check_sql = "
            SELECT APT_STATUS
            FROM `appointements`
            WHERE APT_ID = ?
            LIMIT 1
        ";

        $check_stmt = mysqli_prepare(
            $conn,
            $check_sql
        );


        if ($check_stmt) {

            mysqli_stmt_bind_param(
                $check_stmt,
                "i",
                $APT_ID
            );

            mysqli_stmt_execute(
                $check_stmt
            );

            $check_result =
                mysqli_stmt_get_result(
                    $check_stmt
                );


            if (
                mysqli_num_rows(
                    $check_result
                ) > 0
            ) {

                $appointment_data =
                    mysqli_fetch_assoc(
                        $check_result
                    );

                $CURRENT_STATUS =
                    trim(
                        $appointment_data['APT_STATUS']
                    );


                /* ==================================================
                   CANCELLED APPOINTMENT CANNOT BE UPDATED
                ================================================== */

                if (
                    strtolower($CURRENT_STATUS)
                    == "cancelled"
                ) {

                    $message =
                        "Cancelled appointment cannot be updated.";

                }

                else {

                    /* ==================================================
                       UPDATE STATUS
                    ================================================== */

                    $update_sql = "
                        UPDATE `appointements`
                        SET APT_STATUS = ?
                        WHERE APT_ID = ?
                    ";

                    $update_stmt =
                        mysqli_prepare(
                            $conn,
                            $update_sql
                        );


                    if ($update_stmt) {

                        mysqli_stmt_bind_param(
                            $update_stmt,
                            "si",
                            $APT_STATUS,
                            $APT_ID
                        );


                        if (
                            mysqli_stmt_execute(
                                $update_stmt
                            )
                        ) {

                            mysqli_stmt_close(
                                $update_stmt
                            );

                            mysqli_stmt_close(
                                $check_stmt
                            );


                            /* ==================================================
                               IF IN PROCESS → SAMPLE PAGE
                            ================================================== */

                            if (
                                $APT_STATUS ==
                                "In Process"
                            ) {

                                header(
                                    "Location: SAMPLE.PHP?APT_ID="
                                    .urlencode($APT_ID)
                                );

                                exit();

                            }


                            $message =
                                "Appointment status updated successfully.";

                        }

                        else {
                                header(
                                    "Location: APPOINTEMENT.PHP?APT_ID="
                                    . urlencode($APT_ID)
                                );
                            
                        }

                    }

                    else {

                        $message =
                            "Unable to update appointment.";

                    }

                }

            }

            else {

                $message =
                    "Appointment not found.";

            }


            mysqli_stmt_close(
                $check_stmt
            );

        }

        else {

            $message =
                "Database Error.";

        }

    }

}

?>

<!DOCTYPE html>

<html>

<head>

    <title>
        Appointment Management
    </title>

    <link rel="stylesheet" href="Appointment.css">

</head>


<body>


<!-- ==================================================
     HEADER
================================================== -->

<div class="header">

    <h2>
        Appointment Management
    </h2>


    <a href="AASSISTANT_DASHBOARD.php">
        ← Dashboard
    </a>

</div>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<div class="container">


    <?php

    if (!empty($message)) {

        echo "
        <div class='message'>
            "
            . htmlspecialchars($message)
            .
            "
        </div>
        ";

    }

    ?>


    <!-- ==================================================
         SEARCH
    ================================================== -->

    <div class="search-box">

        <input
            type="text"
            id="search"
            placeholder="Search appointment by ID, patient name, date, time, address, gender, age, phone, test or status..."
            autocomplete="off"
        >

    </div>


    <!-- ==================================================
         APPOINTMENT TABLE
    ================================================== -->

    <div class="table-container">

        <div id="appointmentTable">

            <div class="loading">
                Loading appointments...
            </div>

        </div>

    </div>


</div>



<script>


function searchAppointments() {

    let search =
        document.getElementById(
            "search"
        ).value;


    let xhr =
        new XMLHttpRequest();


    xhr.open(
        "GET",
        "APPOINTEMENT_SEARCH.php?search="
        +
        encodeURIComponent(search),
        true
    );


    xhr.onreadystatechange =
        function() {

            if (
                xhr.readyState === 4
            ) {

                if (
                    xhr.status === 200
                ) {

                    document.getElementById(
                        "appointmentTable"
                    ).innerHTML =
                        xhr.responseText;

                }

            }

        };


    xhr.send();

}


/* ==================================================
   SEARCH WHILE TYPING
================================================== */

document
    .getElementById("search")
    .addEventListener(
        "keyup",
        function() {

            searchAppointments();

        }
    );


/* ==================================================
   LOAD APPOINTMENTS
================================================== */

window.onload =
    function() {

        searchAppointments();

    };


</script>


</body>

</html>


<?php

mysqli_close($conn);

?>