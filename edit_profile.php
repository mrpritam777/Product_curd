<?php
session_start();
include("./config/dbcon.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($query);

if (!$user) {
    echo "User Not Found";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card shadow">

                <div class="card-header bg-dark text-white text-center">
                    <h3 class="text-center mb-0">Edit Profile</h3>
                </div>

                <div class="card-body">

                    <form action="./query/update_profile.php" method="POST" enctype="multipart/form-data">

                        <input type="hidden" name="id" value="<?= $user['id']; ?>">

                        <div class="text-center mb-4">

                            <?php if(!empty($user['image'])){ ?>

                                <img src="./uploads/users/<?= $user['image']; ?>"
                                class="rounded-circle border"
                                width="120"
                                height="120">

                            <?php }else{ ?>

                                <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                                class="rounded-circle border"
                                width="120"
                                height="120">

                            <?php } ?>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Profile Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="<?= htmlspecialchars($user['name']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="<?= htmlspecialchars($user['email']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mobile</label>
                            <input
                                type="text"
                                name="mobile"
                                class="form-control"
                                value="<?= htmlspecialchars($user['mobile']); ?>"
                                required>
                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="profile.php" class="btn btn-secondary">
                                Back
                            </a>

                            <button type="submit" name="update_profile" class="btn btn-success">
                                Update Profile
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>