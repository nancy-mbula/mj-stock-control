<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// function to restrict admin-only pages
function require_admin() {
    if ($_SESSION['role'] != 'admin') {
        header("Location: index.php?error=unauthorized");
        exit();
    }
}

// function to restrict cashier-only pages (optional)
function require_cashier() {
    if ($_SESSION['role'] != 'cashier') {
        header("Location: index.php?error=unauthorized");
        exit();
    }
}
?>