<?php

// ======================================================
// DATABASE CONNECTION
// ======================================================


require_once "db_connection.php";


// ======================================================
// CHECK POST DATA
// ======================================================

if (
    !isset($_POST['APT_ID']) ||
    !isset($_POST['ASSIGNED_TO'])
) {

    die("Invalid request.");

}


// ======================================================
// GET APPOINTMENT ID
// ======================================================

$apt_id = (int)$_POST['APT_ID'];


// ======================================================
// GET ASSISTANT ID
// ======================================================

$assigned_to = (int)$_POST['ASSIGNED_TO'];


// ======================================================
// CHECK APPOINTMENT ID
// ======================================================

if ($apt_id <= 0) {

    die("Invalid Appointment ID.");

}


// ======================================================
// CHECK ASSISTANT ID
// ======================================================

if ($assigned_to <= 0) {

    die("Invalid Lab Assistant selected.");

}


// ======================================================
// CHECK APPOINTMENT
// ======================================================

$appointment_sql = "

    SELECT

        APT_ID,
        APT_STATUS

    FROM appointements

    WHERE APT_ID = $apt_id

    LIMIT 1

";


$appointment_result = mysqli_query(
    $conn,
    $appointment_sql
);


if (!$appointment_result) {

    die(
        "Appointment SQL Error: " .
        mysqli_error($conn)
    );

}


if (
    mysqli_num_rows($appointment_result)
    == 0
) {

    die("Appointment not found.");

}


$appointment =
    mysqli_fetch_assoc(
        $appointment_result
    );


// ======================================================
// CHECK APPOINTMENT STATUS
// ======================================================

$apt_status =
    trim(
        $appointment['APT_STATUS']
    );


if (
    strtolower($apt_status)
    !==
    "pending"
) {

    die(
        "Only pending appointments can be assigned."
    );

}


// ======================================================
// CHECK LAB ASSISTANT
// ======================================================

$assistant_sql = "

    SELECT

        S_ID,
        S_NAME

    FROM lab_staff

    WHERE

        S_ID = $assigned_to

        AND S_DESIGNATION = 'Lab Assistant'

    LIMIT 1

";


$assistant_result = mysqli_query(
    $conn,
    $assistant_sql
);


if (!$assistant_result) {

    die(
        "Assistant SQL Error: " .
        mysqli_error($conn)
    );

}


if (
    mysqli_num_rows($assistant_result)
    == 0
) {

    die(
        "Invalid Lab Assistant selected."
    );

}


$assistant =
    mysqli_fetch_assoc(
        $assistant_result
    );


// ======================================================
// UPDATE ASSIGNED_TO
// ======================================================

$update_sql = "

    UPDATE appointements

    SET

        ASSIGNED_TO = $assigned_to

    WHERE

        APT_ID = $apt_id

";


if (
    !mysqli_query(
        $conn,
        $update_sql
    )
) {

    die(
        "Error updating appointment: " .
        mysqli_error($conn)
    );

}


// ======================================================
// CHECK THAT DATA WAS SAVED
// ======================================================

$verify_sql = "

    SELECT

        ASSIGNED_TO

    FROM appointements

    WHERE APT_ID = $apt_id

    LIMIT 1

";


$verify_result = mysqli_query(
    $conn,
    $verify_sql
);


if (!$verify_result) {

    die(
        "Verification Error: " .
        mysqli_error($conn)
    );

}


$verify =
    mysqli_fetch_assoc(
        $verify_result
    );


if (
    (int)$verify['ASSIGNED_TO']
    !==
    $assigned_to
) {

    die(
        "Assistant ID was not saved."
    );

}


// ======================================================
// CLOSE DATABASE
// ======================================================

mysqli_close($conn);


// ======================================================
// RETURN TO APPOINTMENT PAGE
// ======================================================
//
// CHANGE THE FILE NAME BELOW IF YOUR
// APPOINTMENT PAGE HAS A DIFFERENT NAME.
//
// Example:
// appointment.php
// appointments.php
// admin_appointments.php
//
// ======================================================

header(
    "Location: ADMIN_APPOINTEMENT.php"
);

exit();

?>