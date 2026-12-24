<?php
session_start();

/* Database Connection */

require_once "db_connection.php";

/* Check Patient ID */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: ASSISTANT.php");
    exit();
}

$p_id = intval($_GET['id']);

/* Delete Patient */
$sql = "DELETE FROM `lab_staff` WHERE S_ID = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Error : " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $p_id);

if (mysqli_stmt_execute($stmt)) {

    /* Patient deleted successfully */
    header("Location: ASSISTANT.php");
    exit();

} else {

    /* If delete fails */
    die("Error deleting staff : " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>