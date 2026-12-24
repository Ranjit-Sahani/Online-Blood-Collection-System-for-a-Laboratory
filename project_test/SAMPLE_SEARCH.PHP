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
// ======================================================

$sql = "SELECT
            s.SAMPLE_ID,
            s.APT_ID,
            s.P_ID,
            p.P_NAME,
            s.SAMPLE_DATE,
            s.SAMPLE_TIME,
            s.RESULT

        FROM sample s

        LEFT JOIN paitents p
        ON s.P_ID = p.P_ID

        WHERE
            s.SAMPLE_ID LIKE '%$search%'
            OR s.APT_ID LIKE '%$search%'
            OR s.P_ID LIKE '%$search%'
            OR p.P_NAME LIKE '%$search%'
            OR s.SAMPLE_DATE LIKE '%$search%'
            OR s.SAMPLE_TIME LIKE '%$search%'
            OR s.RESULT LIKE '%$search%'

        ORDER BY s.SAMPLE_ID DESC";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "SQL Error : " .
        mysqli_error($conn)
    );

}

?>

<table>


    <!-- ==================================================
         TABLE HEADER
    ================================================== -->

    <tr>

        <th>
            Appointment ID
        </th>

        <th>
            Patient Name
        </th>

        <th>
            Sample Date
        </th>

        <th>
            Sample Time
        </th>

        <th>
            Result
        </th>

        <th>
            Action
        </th>

    </tr>



    <?php

    // ==================================================
    // DISPLAY RESULTS
    // ==================================================

    if (
        $result &&
        mysqli_num_rows($result) > 0
    ) {

        while (
            $row = mysqli_fetch_assoc($result)
        ) {

    ?>

        <tr>


            <!-- ==================================================
                 APPOINTMENT ID
            ================================================== -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['APT_ID']
                );

                ?>

            </td>



            <!-- ==================================================
                 PATIENT NAME
            ================================================== -->

            <td>

                <?php

                if (
                    isset($row['P_NAME']) &&
                    $row['P_NAME'] != ""
                ) {

                    echo htmlspecialchars(
                        $row['P_NAME']
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>



            <!-- ==================================================
                 SAMPLE DATE
            ================================================== -->

            <td>

                <?php

                if (
                    !empty($row['SAMPLE_DATE'])
                ) {

                    echo date(
                        "d-m-Y",
                        strtotime(
                            $row['SAMPLE_DATE']
                        )
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>



            <!-- ==================================================
                 SAMPLE TIME
            ================================================== -->

            <td>

                <?php

                if (
                    !empty($row['SAMPLE_TIME'])
                ) {

                    echo htmlspecialchars(
                        $row['SAMPLE_TIME']
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>



            <!-- ==================================================
                 RESULT
            ================================================== -->

            <td class="result">

                <?php

                if (
                    !empty($row['RESULT'])
                ) {

                    echo nl2br(
                        htmlspecialchars(
                            $row['RESULT']
                        )
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>



            <!-- ==================================================
                 ACTION
            ================================================== -->

            <td>

                <!-- ================= UPDATE BUTTON ================= -->

                <a
                    href="SAMPLE_UPDATE.php?id=<?php
                    echo htmlspecialchars(
                        $row['SAMPLE_ID']
                    );
                    ?>"
                    class="update-btn"
                >

                    Update

                </a>


                <!-- ================= DELETE BUTTON ================= -->

                <form
                    method="POST"
                    action=""
                    class="delete-form"
                >

                    <input
                        type="hidden"
                        name="sample_id"
                        value="<?php
                        echo htmlspecialchars(
                            $row['SAMPLE_ID']
                        );
                        ?>"
                    >


                    <button
                        type="submit"
                        name="delete_sample"
                        class="delete-btn"
                    >

                        Delete

                    </button>

                </form>

            </td>


        </tr>

    <?php

        }

    } else {

    ?>

        <!-- ==================================================
             NO DATA
        ================================================== -->

        <tr>

            <td
                colspan="6"
                class="no-data"
            >

                No Samples Found.

            </td>

        </tr>

    <?php

    }

    ?>

</table>


<?php

mysqli_close($conn);

?>