<?php require "auth.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="light-theme">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
    <span class="navbar-brand">Restaurant Admin</span>

    <div class="ms-auto d-flex align-items-center">
        <button id="themeToggle" class="btn btn-outline-light btn-sm me-3">
            Toggle Theme
        </button>
        <span class="text-white me-3">
            <?= $_SESSION['admin_name']; ?>
        </span>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container-fluid">
<div class="row">
    <div class="col-md-2 bg-light sidebar py-4">
        <ul class="nav flex-column">
            <li class="nav-item"><a href="dashboard.php" class="nav-link active">Dashboard</a></li>
            <li class="nav-item"><a href="manage_menu.php" class="nav-link">Manage Menu</a></li>
            <li class="nav-item"><a href="manage_reservations.php" class="nav-link">Manage Reservations</a></li>
            <li class="nav-item"><a href="manage_contacts.php" class="nav-link">Manage Contacts</a></li>
        </ul>
    </div>
    <div class="col-md-10 main-content py-4">
        <h1>Welcome 😍, <?= $_SESSION['admin_name']; ?>!</h1>
        <p>Use the sidebar to navigate through the admin panel.</p>