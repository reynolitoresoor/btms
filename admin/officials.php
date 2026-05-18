<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Officials</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-5">
        <h2>Officials</h2>
        <table class="table mt-3">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>User Type</th>
                    <th>Date Created</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require_once "db.php"; // Assuming your database connection is in "db.php"

                $q = mysqli_query($conn, "SELECT * FROM user");

                while ($row = mysqli_fetch_assoc($q)) :
                ?>
                    <tr>
                        <td><?= $row['user_id']; ?></td>
                        <td><?= $row['username']; ?></td>
                        <td></td>
                        <td><?= $row['date_created']; ?></td>
                        <td>
                            <button class="btn btn-info" onclick="showDetails(<?= $row['user_id']; ?>)">Details</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Include Bootstrap and jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        function showDetails(userId) {
            // Implement logic to show user details (you can use AJAX to fetch and display details without refreshing the page)
            alert("Details for User ID: " + userId); // Replace this with your actual details display logic
        }
    </script>

</body>

</html>
