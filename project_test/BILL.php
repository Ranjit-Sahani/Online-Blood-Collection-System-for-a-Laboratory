<?php

session_start();


// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";

?>

<!DOCTYPE html>

<html>

<head>

    <title>Bill Management</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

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

        .container {
            width: 95%;
            margin: 30px auto;
        }


        /* SEARCH BOX */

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


        /* TABLE */

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        table th {
            background: #334155;
            color: white;
            padding: 15px;
        }

        table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background: #f8fafc;
        }


        /* EDIT */

        .edit {
            background: #2563eb;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin: 2px;
        }

        .edit:hover {
            background: #1d4ed8;
        }


        /* DELETE */

        .delete {
            background: #dc2626;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin: 2px;
        }

        .delete:hover {
            background: #b91c1c;
        }


        /* STATUS */

        .status {
            padding: 6px 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 13px;
            display: inline-block;
        }

        .generated {
            background: #d1fae5;
            color: #065f46;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }


        /* NO DATA */

        .no-data {
            text-align: center;
            color: red;
            font-weight: bold;
            padding: 20px;
        }


        /* LOADING */

        .loading {
            text-align: center;
            padding: 20px;
            color: #2563eb;
            font-weight: bold;
        }


        /* RESPONSIVE */

        @media (max-width: 900px) {

            .container {
                width: 98%;
                overflow-x: auto;
            }

            table {
                min-width: 1000px;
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
        Bill Management
    </h2>

    <a href="ADMIN_DASHBOARD.php">
        ← Dashboard
    </a>

</div>



<!-- ==================================================
     MAIN CONTAINER
================================================== -->

<div class="container">


    <!-- SEARCH -->

    <div class="search-box">

        <input
            type="text"
            id="search"
            placeholder="Search bill by bill ID, patient name, appointment ID, test name or status..."
            autocomplete="off"
        >

    </div>



    <!-- BILL TABLE -->

    <div id="billTable">

        <div class="loading">
            Loading bills...
        </div>

    </div>


</div>



<!-- ==================================================
     AJAX SEARCH
================================================== -->

<script>

function searchBills() {

    let search =
        document.getElementById("search").value;


    let xhr =
        new XMLHttpRequest();


    xhr.open(
        "GET",
        "BILL_SEARCH.php?search=" +
        encodeURIComponent(search),
        true
    );


    xhr.onreadystatechange = function() {

        if (xhr.readyState === 4) {

            if (xhr.status === 200) {

                document.getElementById(
                    "billTable"
                ).innerHTML =
                    xhr.responseText;

            }

        }

    };


    xhr.send();

}


/* Search while typing */

document
    .getElementById("search")
    .addEventListener(
        "keyup",
        function() {

            searchBills();

        }
    );


/* Load bills */

window.onload = function() {

    searchBills();

};

</script>


</body>

</html>


<?php

mysqli_close($conn);

?>