<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

/* ADD USER */
if (isset($_POST['add_user'])) {

    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $pdo->prepare("
        INSERT INTO users (name, username, password, role)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([$name, $username, $password, $role]);
}

/* FETCH USERS */
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>

    <style>
        body { font-family: Arial; margin:0; background:#f4f6f9; }

        .topbar {
            background:#1f2a40;
            color:white;
            padding:15px;
            display:flex;
            justify-content:space-between;
        }

        .container { width:90%; margin:20px auto; }

        .card {
            background:white;
            padding:20px;
            margin-bottom:20px;
            border-radius:10px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }

        form input, form select {
            padding:8px;
            margin:5px;
        }

        button {
            padding:8px 12px;
            background:green;
            color:white;
            border:none;
            border-radius:5px;
        }

        table {
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th, td {
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }

        th { background:#2196F3; color:white; }

    </style>
</head>

<body>

<div class="topbar">
    <h2>User Management</h2>
    <a href="admin_dashboard.php" style="color:white;">Back</a>
</div>

<div class="container">

    <!-- ADD USER -->
    <div class="card">

        <h3>Add New User</h3>

        <form method="POST">

            <input type="text" name="name" placeholder="Full Name" required>

            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <select name="role">
                <option value="admin">Admin</option>
                <option value="cashier">Cashier</option>
            </select>

            <button type="submit" name="add_user">Add User</button>

        </form>

    </div>

    <!-- USERS TABLE -->
    <div class="card">

        <h3>System Users</h3>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Role</th>
            </tr>

            <?php foreach ($users as $user): ?>

                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= $user['role'] ?></td>
                </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>