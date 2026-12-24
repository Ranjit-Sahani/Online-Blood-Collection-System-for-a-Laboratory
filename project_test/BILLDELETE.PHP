<?php

session_start();


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";


// ======================================================
// CHECK BILL ID
// ======================================================

if (
    !isset($_GET['id']) ||
    empty($_GET['id'])
) {

    header("Location: BILL.php");
    exit();

}


$bill_id = intval(
    $_GET['id']
);


// ======================================================
// DELETE BILL
// ======================================================

$sql = "
    DELETE FROM `bill`
    WHERE BILL_ID = ?
";


$stmt = mysqli_prepare(
    $conn,
    $sql
);


if (!$stmt) {

    die(
        "SQL Error : " .
        mysqli_error($conn)
    );

}


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $bill_id
);


if (
    mysqli_stmt_execute($stmt)
) {

    header(
        "Location: BILL.php"
    );

    exit();

} else {

    die(
        "Error deleting bill : " .
        mysqli_stmt_error($stmt)
    );

}


mysqli_stmt_close($stmt);

mysqli_close($conn);

?>