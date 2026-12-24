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
// BILL SEARCH QUERY
// ======================================================
//
// JOIN:
// bill -> paitents
// bill -> appointements
//
// This allows us to display:
// Patient Name instead of P_ID
//
// ======================================================

$sql = "
    SELECT
        b.BILL_ID,
        b.APT_ID,
        b.P_ID,
        p.P_NAME,
        b.TEST_NAME,
        b.AMOUNT,
        b.BILL_DATE,
        b.BILL_STATUS

    FROM `bill` b

    INNER JOIN `paitents` p
        ON b.P_ID = p.P_ID

    INNER JOIN `appointements` a
        ON b.APT_ID = a.APT_ID

    WHERE

        b.BILL_ID LIKE '%$search%'

        OR b.APT_ID LIKE '%$search%'

        OR b.P_ID LIKE '%$search%'

        OR p.P_NAME LIKE '%$search%'

        OR b.TEST_NAME LIKE '%$search%'

        OR b.AMOUNT LIKE '%$search%'

        OR b.BILL_DATE LIKE '%$search%'

        OR b.BILL_STATUS LIKE '%$search%'

    ORDER BY b.BILL_ID DESC
";


$result = mysqli_query(
    $conn,
    $sql
);

?>


<table>

    <tr>

        <th>
            Bill ID
        </th>

        <th>
            Appointment ID
        </th>

        <th>
            Patient Name
        </th>

        <th>
            Test Name
        </th>

        <th>
            Amount
        </th>

        <th>
            Bill Date
        </th>

        <th>
            Bill Status
        </th>

        <th>
            Action
        </th>

    </tr>


    <?php

    if (
        $result &&
        mysqli_num_rows($result) > 0
    ) {

        while (
            $row =
            mysqli_fetch_assoc($result)
        ) {

    ?>

        <tr>


            <!-- BILL ID -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['BILL_ID']
                );

                ?>

            </td>


            <!-- APPOINTMENT ID -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['APT_ID']
                );

                ?>

            </td>


            <!-- PATIENT NAME -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['P_NAME']
                );

                ?>

            </td>


            <!-- TEST NAME -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['TEST_NAME']
                );

                ?>

            </td>


            <!-- AMOUNT -->

            <td>

                ₹<?php

                echo number_format(
                    (float)$row['AMOUNT'],
                    2
                );

                ?>

            </td>


            <!-- BILL DATE -->

            <td>

                <?php

                if (
                    !empty(
                        $row['BILL_DATE']
                    ) &&
                    $row['BILL_DATE']
                    != '0000-00-00'
                ) {

                    echo date(
                        "d-m-Y",
                        strtotime(
                            $row['BILL_DATE']
                        )
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>


            <!-- BILL STATUS -->

            <td>

                <?php

                $bill_status =
                    trim(
                        $row['BILL_STATUS']
                    );

                $status_class =
                    strtolower(
                        str_replace(
                            ' ',
                            '-',
                            $bill_status
                        )
                    );

                ?>

                <span
                    class="status
                    <?php
                    echo htmlspecialchars(
                        $status_class
                    );
                    ?>"
                >

                    <?php

                    echo htmlspecialchars(
                        $bill_status
                    );

                    ?>

                </span>

            </td>


            <!-- ACTION -->

            <td>

                <a
                    class="edit"
                    href="BILLUPDATE.php?id=<?php
                    echo urlencode(
                        $row['BILL_ID']
                    );
                    ?>"
                >
                    Edit
                </a>


                <a
                    class="delete"
                    href="BILLDELETE.php?id=<?php
                    echo urlencode(
                        $row['BILL_ID']
                    );
                    ?>"
                    onclick="return confirm('Are you sure you want to delete this bill?');"
                >
                    Delete
                </a>

            </td>


        </tr>


    <?php

        }

    } else {

    ?>


        <tr>

            <td
                colspan="8"
                class="no-data"
            >

                No bills found.

            </td>

        </tr>


    <?php

    }

    ?>

</table>


<?php

mysqli_close($conn);

?>