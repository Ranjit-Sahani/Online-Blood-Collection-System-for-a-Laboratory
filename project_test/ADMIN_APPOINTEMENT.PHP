<?php

session_start();


// DATABASE CONNECTION


require_once "db_connection.php";

?>

<!DOCTYPE html>

<html>

<head>

    <title>View Appointments</title>


    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }


        /* Header */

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


        /* Main Container */

        .container {
            width: 95%;
            margin: 30px auto;
        }

        .title {
            color: #1e293b;
            margin-bottom: 20px;
        }


        /* Search Box */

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


        /* Table Box */

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            overflow-x: auto;
        }


        /* Table */

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        table th {
            background: #334155;
            color: white;
            padding: 14px;
            text-align: center;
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


        /* No Data */

        .no-data {
            text-align: center;
            color: #dc2626;
            font-weight: bold;
            padding: 20px;
        }


        /* Loading */

        .loading {
            text-align: center;
            padding: 20px;
            color: #2563eb;
            font-weight: bold;
        }

    </style>

</head>


<body>


<!-- ======================================================
     HEADER
     ====================================================== -->

<div class="header">

    <h2>
        Appointment Management
    </h2>

    <a href="ADMIN_DASHBOARD.php">
        ← Dashboard
    </a>

</div>


<!-- ======================================================
     MAIN CONTAINER
     ====================================================== -->

<div class="container">

    <h2 class="title">
        All Appointment Details
    </h2>


    <!-- ==================================================
         SEARCH
         ================================================== -->

    <div class="search-box">

        <input
            type="text"
            id="search"
            placeholder="Search appointment by ID, patient name, date, time, test, status, phone or any detail..."
            autocomplete="off"
        >

    </div>


    <!-- ==================================================
         APPOINTMENT TABLE
         ================================================== -->

    <div class="table-box">

        <div id="appointmentTable">

            <div class="loading">
                Loading appointments...
            </div>

        </div>

    </div>


</div>


<!-- ======================================================
     AJAX SEARCH
     ====================================================== -->

<script>

function searchAppointments() {

    let search =
        document.getElementById("search").value;


    let xhr = new XMLHttpRequest();


    xhr.open(
        "GET",
        "ADMIN_APPOINTEMENT_SEARCH.php?search=" +
        encodeURIComponent(search),
        true
    );


    xhr.onreadystatechange = function() {

        if (xhr.readyState === 4) {

            if (xhr.status === 200) {

                document.getElementById(
                    "appointmentTable"
                ).innerHTML = xhr.responseText;

            }
            else {

                document.getElementById(
                    "appointmentTable"
                ).innerHTML =
                    "<div class='loading'>Unable to load appointments.</div>";

            }

        }

    };


    xhr.send();

}



// SEARCH WHILE TYPING


document
    .getElementById("search")
    .addEventListener("keyup", function() {

        searchAppointments();

    });



// LOAD ALL APPOINTMENTS WHEN PAGE OPENS


window.onload = function() {

    searchAppointments();

};

</script>


</body>

</html>
