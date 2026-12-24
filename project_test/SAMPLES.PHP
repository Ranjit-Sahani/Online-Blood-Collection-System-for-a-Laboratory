<?php
session_start();

// Uncomment after login is ready
// if(!isset($_SESSION['lab_assistant'])){
//     header("Location: login.php");
//     exit();
// }


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";


// ======================================================
// MESSAGE
// ======================================================

$message = "";


// ======================================================
// DELETE SAMPLE
// ======================================================

if (isset($_POST['delete_sample'])) {

    $sample_id = mysqli_real_escape_string(
        $conn,
        $_POST['sample_id']
    );


    // Delete sample

    $delete_sql = "DELETE FROM sample
                   WHERE SAMPLE_ID = '$sample_id'";


    if (mysqli_query($conn, $delete_sql)) {

        $message = "Sample deleted successfully.";

    } else {

        $message = "Error deleting sample: " .
                   mysqli_error($conn);

    }

}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Sample Management</title>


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
            width: 95%;
            margin: 30px auto;
        }


        /* ================= MESSAGE ================= */

        .message {
            background: #dcfce7;

            color: #166534;

            padding: 12px 15px;

            border-radius: 5px;

            margin-bottom: 20px;

            border: 1px solid #bbf7d0;
        }


        /* ================= SEARCH ================= */

        .search-box {
            margin-bottom: 20px;
        }


        .search-box input {
            width: 100%;

            padding: 14px 18px;

            box-sizing: border-box;

            border: 1px solid #cbd5e1;

            border-radius: 6px;

            font-size: 16px;

            outline: none;

            background: white;
        }


        .search-box input:focus {
            border-color: #2563eb;

            box-shadow:
                0 0 0 2px
                rgba(37, 99, 235, 0.1);
        }


        /* ================= TABLE ================= */

        table {
            width: 100%;

            border-collapse: collapse;

            background: white;

            min-width: 900px;
        }


        table th {
            background: #334155;

            color: white;

            padding: 15px;

            white-space: nowrap;
        }


        table td {
            padding: 12px;

            text-align: center;

            border-bottom: 1px solid #ddd;

            white-space: nowrap;

            vertical-align: middle;
        }


        table tr:hover {
            background: #f8fafc;
        }


        /* ================= RESULT ================= */

        .result {
            white-space: pre-line;

            text-align: left;

            min-width: 250px;

            color: #334155;
        }


        /* ================= ACTION ================= */

        td:last-child {
            white-space: nowrap;
        }


        /* ================= UPDATE BUTTON ================= */

        .update-btn {

            display: inline-block;

            background: #2563eb;

            color: white;

            text-decoration: none;

            padding: 8px 15px;

            border-radius: 5px;

            font-size: 14px;

            margin-right: 5px;

        }


        .update-btn:hover {

            background: #1d4ed8;

        }


        /* ================= DELETE BUTTON ================= */

        .delete-btn {

            background: #dc2626;

            color: white;

            border: none;

            padding: 8px 15px;

            border-radius: 5px;

            cursor: pointer;

            font-size: 14px;

        }


        .delete-btn:hover {

            background: #b91c1c;

        }


        /* ================= DELETE FORM ================= */

        .delete-form {

            display: inline-block;

            margin: 0;

        }


        /* ================= TABLE CONTAINER ================= */

        .table-container {

            width: 100%;

            overflow-x: auto;

        }


        /* ================= NO DATA ================= */

        .no-data {

            text-align: center;

            padding: 20px;

            color: #dc2626;

            font-weight: bold;

        }


        /* ================= LOADING ================= */

        .loading {

            text-align: center;

            padding: 20px;

            color: #2563eb;

            font-weight: bold;

        }


        /* ================= RESPONSIVE ================= */

        @media screen and (max-width: 900px) {

            .container {
                width: 98%;
            }

        }

    </style>

</head>


<body>


<!-- ==================================================
     HEADER
================================================== -->

<div class="header">

    <h2>
        Sample Management
    </h2>


    <a href="AASSISTANT_DASHBOARD.php">
        ← Dashboard
    </a>

</div>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<div class="container">


    <!-- ==================================================
         MESSAGE
    ================================================== -->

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

    ?>


    <!-- ==================================================
         SEARCH BOX
    ================================================== -->

    <div class="search-box">

        <input
            type="text"
            id="search"
            placeholder="Search by sample ID, appointment ID, patient name, date, time or result..."
            autocomplete="off"
        >

    </div>



    <!-- ==================================================
         SAMPLE TABLE
    ================================================== -->

    <div class="table-container">

        <div id="sampleTable">

            <div class="loading">
                Loading samples...
            </div>

        </div>

    </div>


</div>



<!-- ==================================================
     AJAX SEARCH
================================================== -->

<script>

function searchSamples() {

    let search =
        document.getElementById("search").value;


    let xhr = new XMLHttpRequest();


    xhr.open(
        "GET",
        "SAMPLE_SEARCH.php?search=" +
        encodeURIComponent(search),
        true
    );


    xhr.onreadystatechange = function() {

        if (xhr.readyState === 4) {

            if (xhr.status === 200) {

                document.getElementById(
                    "sampleTable"
                ).innerHTML = xhr.responseText;

            }

        }

    };


    xhr.send();

}


/*
 * Search while typing
 */

document
    .getElementById("search")
    .addEventListener("keyup", function() {

        searchSamples();

    });


/*
 * Load all samples
 * when page opens
 */

window.onload = function() {

    searchSamples();

};

</script>


</body>

</html>