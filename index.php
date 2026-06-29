<?php 
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>View Records</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        body { background: #63738a; color: #fff; font-family: 'Roboto', sans-serif; padding: 30px; }
        .table { background: #f2f3f7; color: #333; border-radius: 5px; }
        h2 { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>All Records</h2>
    <a href="insert.php" class="btn btn-success mb-3">+ Add New Record</a>

    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Contact No</th>
                <th>Email</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['fname']}</td>
                        <td>{$row['lname']}</td>
                        <td>{$row['contactno']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['address']}</td>
                        <td>
                            <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'
                               onclick=\"return confirm('Delete this record?')\">Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>No records found</td></tr>";
            }
        ?>
        </tbody>
    </table>
</body>
</html>