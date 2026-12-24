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
// SEARCH ONLY LAB ASSISTANTS
// ======================================================

$sql = "SELECT * FROM `lab_staff`
        WHERE S_DESIGNATION = 'Lab Assistant'
        AND (
            S_ID LIKE '%$search%'
            OR S_NAME LIKE '%$search%'
            OR S_EMAIL LIKE '%$search%'
            OR S_DESIGNATION LIKE '%$search%'
            OR PASSWORD LIKE '%$search%'
        )
        ORDER BY S_ID DESC";


$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL Error : " . mysqli_error($conn));
}

?>


<table>

    <!-- ==================================================
         TABLE HEADER
    ================================================== -->

    <tr>

        <th>ID</th>

        <th>Assistant Name</th>

        <th>Email</th>

        <th>Designation</th>

        <th>Password</th>

        <th>Action</th>

    </tr>


    <?php

    if ($result && mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

    ?>

        <tr>

            <!-- ID -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['S_ID']
                );

                ?>

            </td>


            <!-- ASSISTANT NAME -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['S_NAME']
                );

                ?>

            </td>


            <!-- EMAIL -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['S_EMAIL']
                );

                ?>

            </td>


            <!-- DESIGNATION -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['S_DESIGNATION']
                );

                ?>

            </td>


            <!-- PASSWORD -->

            <td>

                <?php

                echo htmlspecialchars(
                    $row['PASSWORD']
                );

                ?>

            </td>


            <!-- ACTION -->

            <td>

                <a
                    class="edit"
                    href="ASSISTANT_UPDATE.php?id=<?php
                    echo $row['S_ID'];
                    ?>"
                >
                    Edit
                </a>


                <a
                    class="delete"
                    href="ASSISTANT_DELETE.php?id=<?php
                    echo $row['S_ID'];
                    ?>"
                    onclick="return confirm(
                        'Are you sure you want to delete this Lab Assistant?'
                    );"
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
                colspan="6"
                class="no-data"
            >

                No Lab Assistants Found.

            </td>

        </tr>

    <?php

    }

    ?>

</table>


<?php

mysqli_close($conn);

?>