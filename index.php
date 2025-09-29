<?php include "fetch.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple PHP App</title>
</head>
<body>
    <h2>Add New User</h2>
    <?php if (isset($_GET['msg'])) { echo "<p style='color:green;'>".$_GET['msg']."</p>"; } ?>

    <form method="POST" action="insert.php">
        <label>Name:</label>
        <input type="text" name="name" required>
        <br><br>
        <label>Email:</label>
        <input type="email" name="email" required>
        <br><br>
        <button type="submit" name="submit">Submit</button>
    </form>

    <hr>

    <h2>User List</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>

        <?php
        $users = fetchUsers($conn);
        if (count($users) > 0) {
            foreach ($users as $row) {
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['email']."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No users yet</td></tr>";
        }
        ?>
    </table>
</body>
</html>
