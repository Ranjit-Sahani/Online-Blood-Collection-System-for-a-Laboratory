<?php
session_start();

/* Database Connection */
require_once "db_connection.php";

/* Check Patient ID */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_patient.php");
    exit();
}

$p_id = intval($_GET['id']);

/* Delete Patient */
$sql = "DELETE FROM `paitents` WHERE P_ID = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Error : " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $p_id);

if (mysqli_stmt_execute($stmt)) {

    /* Patient deleted successfully */
    header("Location: PAITENT.php");
    exit();

} else {

    /* If delete fails */
    die("Error deleting patient : " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>