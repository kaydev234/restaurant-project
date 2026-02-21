<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Delicious Bites - Reservation</title>
  <link href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.css" rel="stylesheet" />
  <style>
    body {
      background: #fff8f0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .reservation-section {
      padding: 50px 15px;
      max-width: 600px;
      margin: 0 auto;
    }
    h2 {
      text-align: center;
      margin-bottom: 40px;
    }
    .form-control:focus {
      box-shadow: 0 0 8px rgba(255, 193, 7, 0.7);
      border-color: #ffc107;
    }
    .btn-submit {
      background-color: #ffc107;
      border: none;
      width: 100%;
      font-weight: 600;
    }
    .btn-submit:hover {
      background-color: #e0a800;
    }
    .container {
      grid-row: initial;;
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
      <a class="navbar-brand" >Delicious Bites</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
        aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="rest.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="reserve.php">Reservation</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Reservation Form -->
  <section class="reservation-section">
    <h2>Book a Table</h2>
    <form id="reservationForm">
      <div class="mb-3">
        <label for="name" class="form-label">Full Name *</label>
        <input type="text" class="form-control" id="name" placeholder="Your full name" required />
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email Address *</label>
        <input type="email" class="form-control" id="email" placeholder="your.email@example.com" required />
      </div>
      <div class="mb-3">
        <label for="phone" class="form-label">Phone Number *</label>
        <input type="tel" class="form-control" id="phone" placeholder="+234 8106467996" required />
      </div>
      <div class="mb-3">
        <label for="date" class="form-label">Date *</label>
        <input type="date" class="form-control" id="date" required />
      </div>
      <div class="mb-3">
        <label for="time" class="form-label">Time *</label>
        <input type="time" class="form-control" id="time" required />
      </div>
      <div class="mb-3">
        <label for="guests" class="form-label">Number of Guests *</label>
        <select class="form-select" id="guests" required>
          <option value="" disabled selected>Select guests</option>
          <option value="1">1</option>
          <option value="2">2</option>
          <option value="3">3</option>
          <option value="4">4</option>
          <option value="5+">5 or more</option>
        </select>
      </div>
      <button type="submit" class="btn btn-warning btn-submit">Reserve Now</button>
    </form>
  </section>

  <script src="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Simple form submission alert for demo
    document.getElementById('reservationForm').addEventListener('submit', function(e) {
      e.preventDefault();
      alert('Thank you for choosing Delicious Bite.');
      this.reset();
    });
  </script>

  </body>
</html>
