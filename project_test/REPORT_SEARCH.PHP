<?php

// ======================================================
// DATABASE CONNECTION
// ======================================================

require_once "db_connection.php";


// ======================================================
// GET SEARCH TEXT
// ======================================================

$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : "";


// ======================================================
// PROTECT SEARCH TEXT
// ======================================================

$search = mysqli_real_escape_string(
    $conn,
    $search
);


// ======================================================
// SQL SEARCH QUERY
// ONLY COMPLETED APPOINTMENTS
// ======================================================

$sql = "SELECT * FROM appointements
        WHERE apt_status = 'Completed'
        AND (
            APT_ID LIKE '%$search%'
            OR P_ID LIKE '%$search%'
            OR P_NAME LIKE '%$search%'
            OR APT_DATE LIKE '%$search%'
            OR APT_TIME LIKE '%$search%'
            OR P_ADDRESS LIKE '%$search%'
            OR GENDER LIKE '%$search%'
            OR AGE LIKE '%$search%'
            OR PHONE_NO LIKE '%$search%'
            OR TEST LIKE '%$search%'
            OR apt_status LIKE '%$search%'
        )
        ORDER BY APT_ID DESC";


$result = mysqli_query($conn, $sql);


if (!$result) {
    die("SQL Error : " . mysqli_error($conn));
}

?>



<!-- ==================================================
     COMPLETED APPOINTMENTS TABLE
================================================== -->

<table>

    <!-- TABLE HEADER -->

    <tr>

        <th>
            Patient Name
        </th>

        <th>
            Appointment Date
        </th>

        <th>
            Appointment Time
        </th>

        <th>
            Address
        </th>

        <th>
            Gender
        </th>

        <th>
            Age
        </th>

        <th>
            Phone No.
        </th>

        <th>
            Test
        </th>

        <th>
            Status
        </th>

        <th>
            Action
        </th>

    </tr>


    <?php

    // ==================================================
    // DISPLAY COMPLETED APPOINTMENTS
    // ==================================================

    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

    ?>

        <tr>


            <!-- PATIENT NAME -->

            <td>

                <?php

                if (isset($row['P_NAME'])) {

                    echo htmlspecialchars(
                        $row['P_NAME']
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>



            <!-- APPOINTMENT DATE -->

            <td>

                <?php

                if (!empty($row['APT_DATE'])) {

                    echo htmlspecialchars(
                        date(
                            "d-m-Y",
                            strtotime(
                                $row['APT_DATE']
                            )
                        )
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>



            <!-- APPOINTMENT TIME -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['APT_TIME']
                );

                ?>

            </td>



            <!-- ADDRESS -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['P_ADDRESS']
                );

                ?>

            </td>



            <!-- GENDER -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['GENDER']
                );

                ?>

            </td>



            <!-- AGE -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['AGE']
                );

                ?>

            </td>



            <!-- PHONE -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['PHONE_NO']
                );

                ?>

            </td>



            <!-- TEST -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['TEST']
                );

                ?>

            </td>



            <!-- STATUS -->

            <td>

                <span class="status">

                    <?php

                    echo htmlspecialchars(
                        $row['apt_status']
                    );

                    ?>

                </span>

            </td>



            <!-- ACTION -->

            <td>

                <a
                    href="REPORT_RESULT.php?apt_id=<?php echo urlencode($row['APT_ID']); ?>"
                    class="report-btn"
                >
                    Generate Report
                </a>

            </td>


        </tr>

    <?php

        }

    } else {

    ?>

        <tr>

            <td
                colspan="10"
                class="no-record"
            >

                No Completed Appointments Found.

            </td>

        </tr>

    <?php

    }

    ?>

</table>



<!-- ======================================================
     GENERATED REPORTS SECTION
====================================================== -->

<div class="generated-section">

    <h2 class="generated-title">
        Generated Reports
    </h2>


    <?php

    // ==================================================
    // GENERATED REPORTS QUERY
    // ==================================================

    $generated_sql = "SELECT
                        r.REPORT_ID,
                        r.SAMPLE_ID,
                        r.APT_ID,
                        r.P_ID,
                        r.RESULT,
                        r.REPORT_DATE,
                        r.REPORT_STATUS,

                        a.P_NAME,
                        a.APT_DATE,
                        a.APT_TIME,
                        a.P_ADDRESS,
                        a.GENDER,
                        a.AGE,
                        a.PHONE_NO,
                        a.TEST

                    FROM report AS r

                    LEFT JOIN appointements AS a
                        ON r.APT_ID = a.APT_ID

                    WHERE r.REPORT_STATUS = 'Generated'

                    ORDER BY r.REPORT_ID DESC";


    $generated_result = mysqli_query(
        $conn,
        $generated_sql
    );


    if (!$generated_result) {

        die(
            "Generated Reports SQL Error : " .
            mysqli_error($conn)
        );

    }

    ?>


    <!-- ==================================================
         GENERATED REPORTS TABLE CONTAINER
    ================================================== -->

    <div class="generated-table-container">


        <!-- ==================================================
             GENERATED REPORTS TABLE
        ================================================== -->

        <table class="generated-table">

            <tr>

                <th>
                    Patient
                </th>

                <th>
                    Date
                </th>

                <th>
                    Time
                </th>

                <th>
                    Address
                </th>

                <th>
                    Gender
                </th>

                <th>
                    Age
                </th>

                <th>
                    Phone
                </th>

                <th>
                    Test
                </th>

                <th>
                    Result
                </th>

                <th>
                    Report Date
                </th>

                <th>
                    Status
                </th>

                <th>
                    Action
                </th>

            </tr>


            <?php

            // ==================================================
            // DISPLAY GENERATED REPORTS
            // ==================================================

            if (mysqli_num_rows($generated_result) > 0) {

                while (
                    $report = mysqli_fetch_assoc(
                        $generated_result
                    )
                ) {

            ?>

                <tr>

                    <!-- PATIENT NAME -->

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $report['P_NAME']
                        );

                        ?>

                    </td>



                    <!-- APPOINTMENT DATE -->

                    <td>

                        <?php

                        if (!empty($report['APT_DATE'])) {

                            echo htmlspecialchars(
                                date(
                                    "d-m-Y",
                                    strtotime(
                                        $report['APT_DATE']
                                    )
                                )
                            );

                        } else {

                            echo "-";

                        }

                        ?>

                    </td>



                    <!-- APPOINTMENT TIME -->

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $report['APT_TIME']
                        );

                        ?>

                    </td>



                    <!-- ADDRESS -->

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $report['P_ADDRESS']
                        );

                        ?>

                    </td>



                    <!-- GENDER -->

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $report['GENDER']
                        );

                        ?>

                    </td>



                    <!-- AGE -->

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $report['AGE']
                        );

                        ?>

                    </td>



                    <!-- PHONE -->

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $report['PHONE_NO']
                        );

                        ?>

                    </td>



                    <!-- TEST -->

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $report['TEST']
                        );

                        ?>

                    </td>



                    <!-- RESULT -->

                    <td>

                        <div class="result-text">

                            <?php

                            echo nl2br(
                                htmlspecialchars(
                                    $report['RESULT']
                                )
                            );

                            ?>

                        </div>

                    </td>



                    <!-- REPORT DATE -->

                    <td>

                        <?php

                        if (
                            !empty(
                                $report['REPORT_DATE']
                            )
                        ) {

                            echo htmlspecialchars(
                                date(
                                    "d-m-Y",
                                    strtotime(
                                        $report['REPORT_DATE']
                                    )
                                )
                            );

                        } else {

                            echo "-";

                        }

                        ?>

                    </td>



                    <!-- STATUS -->

                    <td>

                        <span class="status">

                            <?php

                            echo htmlspecialchars(
                                $report['REPORT_STATUS']
                            );

                            ?>

                        </span>

                    </td>



                    <!-- ACTION -->

                    <td>

                        <a
                            href="VIEW_PAITENT_REPORT.php?report_id=<?php echo urlencode($report['REPORT_ID']); ?>"
                            class="report-btn"
                        >
                            View Report
                        </a>

                    </td>


                </tr>

            <?php

                }

            } else {

            ?>

                <tr>

                    <td
                        colspan="12"
                        class="no-record"
                    >

                        No Generated Reports Found.

                    </td>

                </tr>

            <?php

            }

            ?>

        </table>

    </div>

</div>



<?php

// ======================================================
// CLOSE DATABASE
// ======================================================

mysqli_close($conn);

?>



<style>

/* ======================================================
   GENERATED REPORTS SECTION
====================================================== */

.generated-section {

    margin-top: 30px;

    width: 100%;

}


.generated-title {

    margin: 0 0 12px 0;

    font-size: 20px;

    color: #1e293b;

}


/* ======================================================
   GENERATED REPORTS TABLE CONTAINER
====================================================== */

.generated-table-container {

    width: 100%;

    overflow-x: auto;

    overflow-y: hidden;

    background: white;

    border-radius: 6px;

}


/* ======================================================
   GENERATED REPORTS TABLE
====================================================== */

.generated-table {

    width: 100%;

    min-width: 1000px;

    border-collapse: collapse;

    background: white;

    font-size: 13px;

}


.generated-table th {

    background: #334155;

    color: white;

    padding: 9px 7px;

    white-space: nowrap;

    font-size: 13px;

}


.generated-table td {

    padding: 8px 7px;

    text-align: center;

    border-bottom: 1px solid #ddd;

    white-space: nowrap;

    font-size: 13px;

}


.generated-table tr:hover {

    background: #f8fafc;

}


/* ======================================================
   RESULT COLUMN
====================================================== */

.generated-table .result-text {

    width: 180px;

    max-width: 180px;

    white-space: pre-line;

    word-wrap: break-word;

    overflow-wrap: break-word;

    text-align: left;

    line-height: 1.4;

}


/* ======================================================
   GENERATED STATUS
====================================================== */

.generated-table .status {

    padding: 5px 8px;

    font-size: 11px;

}


/* ======================================================
   BUTTON
====================================================== */

.generated-table .report-btn {

    padding: 6px 10px;

    font-size: 12px;

    white-space: nowrap;

}


/* ======================================================
   MOBILE
====================================================== */

@media screen and (max-width: 900px) {

    .generated-section {

        margin-top: 25px;

    }


    .generated-title {

        font-size: 18px;

    }


    .generated-table {

        min-width: 950px;

    }


    .generated-table th {

        padding: 8px 6px;

        font-size: 12px;

    }


    .generated-table td {

        padding: 7px 6px;

        font-size: 12px;

    }


    .generated-table .result-text {

        width: 150px;

        max-width: 150px;

    }


    .generated-table .report-btn {

        padding: 5px 8px;

        font-size: 11px;

    }

}

</style>
