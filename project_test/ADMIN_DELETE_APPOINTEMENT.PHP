<?php

session_start();


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";


// ======================================================
// CHECK APPOINTMENT ID
// ======================================================

if (
    !isset($_GET['apt_id']) ||
    $_GET['apt_id'] === '' ||
    !is_numeric($_GET['apt_id'])
) {

    echo "<script>

        alert('Invalid Appointment ID!');

        window.location.href = 'ADMIN_APPOINTEMENT.php';

    </script>";

    exit();

}


// ======================================================
// GET APPOINTMENT ID
// ======================================================

$APT_ID = (int) $_GET['apt_id'];


// ======================================================
// CHECK WHETHER APPOINTMENT EXISTS
// ======================================================

$check_sql = "
    SELECT APT_ID
    FROM `appointements`
    WHERE APT_ID = ?
";


$check_stmt = mysqli_prepare(
    $conn,
    $check_sql
);


if (!$check_stmt) {

    echo "<script>

        alert('Database Error!');

        window.location.href = 'ADMIN_APPOINTEMENT.php';

    </script>";

    exit();

}


mysqli_stmt_bind_param(
    $check_stmt,
    "i",
    $APT_ID
);


mysqli_stmt_execute($check_stmt);


$check_result =
    mysqli_stmt_get_result($check_stmt);


// ======================================================
// APPOINTMENT NOT FOUND
// ======================================================

if (
    mysqli_num_rows($check_result) == 0
) {

    mysqli_stmt_close($check_stmt);
    mysqli_close($conn);

    echo "<script>

        alert('Appointment not found!');

        window.location.href = 'ADMIN_APPOINTEMENT.php';

    </script>";

    exit();

}


mysqli_stmt_close($check_stmt);


// ======================================================
// DELETE APPOINTMENT
// ======================================================

$delete_sql = "
    DELETE FROM `appointements`
    WHERE APT_ID = ?
";


$delete_stmt = mysqli_prepare(
    $conn,
    $delete_sql
);


if (!$delete_stmt) {

    mysqli_close($conn);

    echo "<script>

        alert('Unable to delete appointment!');

        window.location.href = 'ADMIN_APPOINTEMENT.php';

    </script>";

    exit();

}


mysqli_stmt_bind_param(
    $delete_stmt,
    "i",
    $APT_ID
);


$delete_result =
    mysqli_stmt_execute($delete_stmt);


// ======================================================
// DELETE SUCCESSFUL
// ======================================================

if ($delete_result) {

    mysqli_stmt_close($delete_stmt);

    mysqli_close($conn);

    echo "<script>

        alert('Appointment deleted successfully!');

        window.location.href = 'ADMIN_APPOINTEMENT.php';

    </script>";

    exit();

}


// ======================================================
// DELETE FAILED
// ======================================================

else {

    mysqli_stmt_close($delete_stmt);

    mysqli_close($conn);

    echo "<script>

        alert('Failed to delete appointment!');

        window.location.href = 'ADMIN_APPOINTEMENT.php';

    </script>";

    exit();

}

?>