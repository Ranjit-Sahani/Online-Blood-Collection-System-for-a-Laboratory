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

?>

<!DOCTYPE html>

<html>

<head>

    <title>Report Management</title>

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
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
        }


        /* ================= TABLE CONTAINER ================= */

        .table-container {
            width: 100%;
            overflow-x: auto;
        }


        /* ================= TABLE ================= */

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            min-width: 1200px;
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
        }


        table tr:hover {
            background: #f8fafc;
        }


        /* ================= STATUS ================= */

        .status {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #22c55e;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 13px;
            display: inline-block;
        }


        /* ================= GENERATE REPORT ================= */

        .report-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }


        .report-btn:hover {
            background: #1d4ed8;
        }


        /* ================= NO RECORD ================= */

        .no-record {
            text-align: center;
            padding: 20px;
            color: #64748b;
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
        Reports Management
    </h2>

    <a href="ADMIN_DASHBOARD.php">
        ← Dashboard
    </a>

</div>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<div class="container">


    <!-- SEARCH BOX -->

    <div class="search-box">

        <input
            type="text"
            id="search"
            placeholder="Search by appointment ID, patient ID, patient name, date, test, phone or any detail..."
            autocomplete="off"
        >

    </div>



    <!-- RESULTS TABLE -->

    <div class="table-container">

        <div id="resultsTable">

            <div class="loading">
                Loading completed appointments...
            </div>

        </div>

    </div>


</div>



<!-- ==================================================
     AJAX SEARCH
================================================== -->

<script>

function searchResults() {

    let search =
        document.getElementById("search").value;


    let xhr = new XMLHttpRequest();


    xhr.open(
        "GET",
        "REPORT_SEARCH.php?search=" +
        encodeURIComponent(search),
        true
    );


    xhr.onreadystatechange = function() {

        if (xhr.readyState === 4) {

            if (xhr.status === 200) {

                document.getElementById("resultsTable").innerHTML =
                    xhr.responseText;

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

        searchResults();

    });


/*
 * Load all completed appointments
 * when page opens
 */

window.onload = function() {

    searchResults();

};

</script>


</body>

</html>