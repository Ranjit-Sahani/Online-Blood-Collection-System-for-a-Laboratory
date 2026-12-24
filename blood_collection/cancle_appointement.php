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
   CHECK APPOINTMENT ID
====================================================== */

if (
    !isset($_GET['APT_ID']) ||
    $_GET['APT_ID'] === '' ||
    !is_numeric($_GET['APT_ID'])
) {

    echo "<script>

        alert('Invalid Appointment ID!');

        window.location.href = 'PATIENT_DASHBOARD.php';

    </script>";

    exit();

}


/* ======================================================
   GET APPOINTMENT ID
====================================================== */

$APT_ID = (int) $_GET['APT_ID'];


/* ======================================================
   CHECK APPOINTMENT BELONGS TO PATIENT
====================================================== */

$check_sql = "
    SELECT APT_ID, APT_STATUS
    FROM `appointements`
    WHERE APT_ID = ?
    AND P_ID = ?
";

$check_stmt = mysqli_prepare(
    $conn,
    $check_sql
);

if (!$check_stmt) {

    die("Database Error: " . mysqli_error($conn));

}

mysqli_stmt_bind_param(
    $check_stmt,
    "ii",
    $APT_ID,
    $P_ID
);

mysqli_stmt_execute($check_stmt);

$check_result = mysqli_stmt_get_result(
    $check_stmt
);


/* ======================================================
   APPOINTMENT NOT FOUND
====================================================== */

if (mysqli_num_rows($check_result) == 0) {

    mysqli_stmt_close($check_stmt);
    mysqli_close($conn);

    echo "<script>

        alert('Appointment not found!');

        window.location.href = 'paitents.php';

    </script>";

    exit();

}


$appointment = mysqli_fetch_assoc(
    $check_result
);

mysqli_stmt_close($check_stmt);


/* ======================================================
   CHECK CURRENT STATUS
====================================================== */

$current_status = strtolower(
    trim($appointment['APT_STATUS'])
);


/* ======================================================
   ALREADY CANCELLED
====================================================== */

if ($current_status == 'cancelled') {

    mysqli_close($conn);

    echo "<script>

        alert('Appointment is already cancelled!');

        window.location.href = 'paitents.php';

    </script>";

    exit();

}


/* ======================================================
   COMPLETED APPOINTMENT CANNOT BE CANCELLED
====================================================== */

if ($current_status == 'completed') {

    mysqli_close($conn);

    echo "<script>

        alert('Completed appointment cannot be cancelled!');

        window.location.href = 'paitents.php';

    </script>";

    exit();

}


/* ======================================================
   UPDATE APPOINTMENT STATUS
====================================================== */

$update_sql = "
    UPDATE `appointements`
    SET APT_STATUS = 'Cancelled'
    WHERE APT_ID = ?
    AND P_ID = ?
";


$update_stmt = mysqli_prepare(
    $conn,
    $update_sql
);

if (!$update_stmt) {

    mysqli_close($conn);

    echo "<script>

        alert('Unable to cancel appointment!');

        window.location.href = 'paitents.php';

    </script>";

    exit();

}


mysqli_stmt_bind_param(
    $update_stmt,
    "ii",
    $APT_ID,
    $P_ID
);


/* ======================================================
   EXECUTE UPDATE
====================================================== */

if (mysqli_stmt_execute($update_stmt)) {

    mysqli_stmt_close($update_stmt);
    mysqli_close($conn);

    echo "<script>

        alert('Appointment cancelled successfully!');

        window.location.href = 'paitents.php';

    </script>";

    exit();

}


/* ======================================================
   UPDATE FAILED
====================================================== */

mysqli_stmt_close($update_stmt);
mysqli_close($conn);

echo "<script>

    alert('Failed to cancel appointment!');

    window.location.href = 'paitents.php';

</script>";

exit();

?>