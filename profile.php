<?php
session_start();
include("config/dbcon.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($query);

if (!$user) {
    echo "User not found!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="card shadow">

                    <div class="card-header bg-dark text-white text-center">
                        <h3>My Profile</h3>
                    </div>

                    <div class="card-body">

                        <div class="text-center mb-4">

                            <?php if (!empty($user['image'])) { ?>

                                <img src="./uploads/users/<?php echo $user['image']; ?>"
                                    class="rounded-circle border"
                                    width="150"
                                    height="150">

                            <?php } else { ?>

                                <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                                    class="rounded-circle border"
                                    width="150"
                                    height="150">

                            <?php } ?>

                        </div>

                        <table class="table table-bordered">

                            <tr>
                                <th>ID</th>
                                <td><?= $user['id']; ?></td>
                            </tr>

                            <tr>
                                <th>Name</th>
                                <td><?= htmlspecialchars($user['name']); ?></td>
                            </tr>

                            <tr>
                                <th>Email</th>
                                <td><?= htmlspecialchars($user['email']); ?></td>
                            </tr>

                            <tr>
                                <th>Mobile</th>
                                <td><?= htmlspecialchars($user['mobile']); ?></td>
                            </tr>

                            <tr>
                                <th>Role</th>
                                <td><?= htmlspecialchars($user['is_admin']); ?></td>
                            </tr>

                        </table>

                        <div class="d-flex justify-content-center gap-2 flex-wrap">

                            <a href="edit_profile.php" class="btn btn-warning">
                                Edit Profile
                            </a>

                            <a href="change_password.php" class="btn btn-info">
                                Change Password
                            </a>

                            <a href="query/delete_profile.php" class="btn btn-danger" onclick="return confirm('Are you sure?')"> Delete Account
                            </a>

                            <a href="list.php" class="btn btn-primary">
                                Back
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>