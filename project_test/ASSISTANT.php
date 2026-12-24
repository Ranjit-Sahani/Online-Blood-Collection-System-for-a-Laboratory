<?php
session_start();

// Uncomment after login is ready
// if(!isset($_SESSION['admin'])){
//     header("Location: login.php");
//     exit();
// }

// Database Connection
require_once "db_connection.php";
?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Lab Assistants</title>

    <style>

        body {
            margin: 0;
            font-family: Arial;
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

        .add {
            display: inline-block;
            margin-bottom: 20px;
            background: #16a34a;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 5px;
        }

        .add:hover {
            background: #15803d;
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
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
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

        /* BUTTONS */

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

        /* NO DATA */

        .no-data {
            text-align: center;
            color: red;
            font-weight: bold;
            padding: 20px;
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #2563eb;
            font-weight: bold;
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {

            .container {
                width: 98%;
                overflow-x: auto;
            }

            table {
                min-width: 700px;
            }

        }

    </style>

</head>

<body>


    <!-- HEADER -->

    <div class="header">

        <h2>Lab Assistant Management</h2>

        <a href="ADMIN_DASHBOARD.php">
            ← Dashboard
        </a>

    </div>


    <!-- MAIN CONTAINER -->

    <div class="container">


        <!-- ADD ASSISTANT -->

        <a class="add" href="ASSISTANT_ADD.php">
            + Add New Lab Assistant
        </a>


        <!-- SEARCH -->

        <div class="search-box">

            <input
                type="text"
                id="search"
                placeholder="Search lab assistant by ID, email, designation or password..."
                autocomplete="off"
            >

        </div>


        <!-- TABLE -->

        <div id="assistantTable">

            <div class="loading">
                Loading lab assistants...
            </div>

        </div>


    </div>


    <!-- AJAX SEARCH -->

    <script>

        function searchAssistants() {

            let search =
                document.getElementById("search").value;


            let xhr = new XMLHttpRequest();


            xhr.open(
                "GET",
                "ASSISTANT_SEARCH.php?search=" +
                encodeURIComponent(search),
                true
            );


            xhr.onreadystatechange = function() {

                if (xhr.readyState === 4) {

                    if (xhr.status === 200) {

                        document.getElementById("assistantTable").innerHTML =
                            xhr.responseText;

                    }

                }

            };


            xhr.send();

        }


        // Search while typing

        document
            .getElementById("search")
            .addEventListener("keyup", function() {

                searchAssistants();

            });


        // Load all assistants when page opens

        window.onload = function() {

            searchAssistants();

        };

    </script>


</body>

</html>