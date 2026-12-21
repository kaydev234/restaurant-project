<?php require __DIR__ . '/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Fresh ingredients and memorable meals at Delicious Bites.">
  <title>Delicious Bites</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#171411;color:#fff}
    .hero{min-height:calc(100vh - 64px);position:relative;display:grid;place-items:center;text-align:center;overflow:hidden}
    .hero video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0}
    .hero:after{content:"";position:absolute;inset:0;background:linear-gradient(#0008,#000b);z-index:1}
    .hero-content{position:relative;z-index:2;padding:4rem 1rem}
    .hero h1{font-size:clamp(2.5rem,7vw,5rem);font-weight:800}
    .navbar{background:#171411}.nav-link,.navbar-brand{color:white!important}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Delicious Bites</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div id="nav" class="collapse navbar-collapse">
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="menu.php">Menu</a><a class="nav-link" href="reserve.php">Reservations</a><a class="nav-link" href="contact.php">Contact</a>
        <?php if (!empty($_SESSION['user_id'])): ?><a class="nav-link" href="user_dashboard.php">My account</a><a class="nav-link" href="logout.php">Logout</a><?php else: ?><a class="nav-link" href="login.php">Sign in</a><a class="nav-link" href="register.php">Create account</a><?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="hero">
  <video autoplay muted loop playsinline poster="Amala-and-Ewedu.jpeg" aria-hidden="true"><source src="food.mp4" type="video/mp4"></video>
  <div class="container hero-content">
    <p class="text-warning fw-bold text-uppercase">Fresh ingredients · Memorable moments</p>
    <h1>Welcome to Delicious Bites</h1>
    <p class="lead">Experience the finest flavors, crafted with passion.</p>
    <a class="btn btn-warning btn-lg fw-bold" href="menu.php">Explore our menu</a>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
