<?php

// Database Connection
require_once "db_connection.php";


// Get Search Text

$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : "";


// Protect Search Text

$search = mysqli_real_escape_string(
    $conn,
    $search
);


// Search Query

$sql = "SELECT * FROM paitents
        WHERE
            P_ID LIKE '%$search%'
            OR P_NAME LIKE '%$search%'
            OR GENDER LIKE '%$search%'
            OR AGE LIKE '%$search%'
            OR BLOOD_GROUP LIKE '%$search%'
            OR PHONE_NO LIKE '%$search%'
            OR E_MAIL LIKE '%$search%'
        ORDER BY P_ID";


$result = mysqli_query($conn, $sql);

?>


<table>

    <tr>

        <th>ID</th>

        <th>Name</th>

        <th>Gender</th>

        <th>Age</th>

        <th>Blood Group</th>

        <th>Phone</th>

        <th>Email</th>

        <th>Password</th>

        <th>Action</th>

    </tr>


    <?php

    if ($result && mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

    ?>

        <tr>

            <td>
                <?php
                echo htmlspecialchars($row['P_ID']);
                ?>
            </td>


            <td>
                <?php
                echo htmlspecialchars($row['P_NAME']);
                ?>
            </td>


            <td>
                <?php
                echo htmlspecialchars($row['GENDER']);
                ?>
            </td>


            <td>
                <?php
                echo htmlspecialchars($row['AGE']);
                ?>
            </td>


            <td>
                <?php
                echo htmlspecialchars($row['BLOOD_GROUP']);
                ?>
            </td>


            <td>
                <?php
                echo htmlspecialchars($row['PHONE_NO']);
                ?>
            </td>


            <td>
                <?php
                echo htmlspecialchars($row['E_MAIL']);
                ?>
            </td>


            <td>
                <?php
                echo htmlspecialchars($row['PASSWORD']);
                ?>
            </td>


            <td>

                <a
                    class="edit"
                    href="PAITENTUPDATE.php?id=<?php echo $row['P_ID']; ?>"
                >
                    Edit
                </a>


                <a
                    class="delete"
                    href="PAITENTDELETE.php?id=<?php echo $row['P_ID']; ?>"
                    onclick="return confirm('Are you sure you want to delete this patient?');"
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
                colspan="9"
                class="no-data"
            >
                No patients found.
            </td>

        </tr>

    <?php

    }

    ?>

</table>