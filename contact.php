<!DOCTYPE php>
<php lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Delicious Bites - Contact</title>
  <link rel="stylesheet"  href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.css" />
  <style>
    body {
      background: #fff8f0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .contact-section {
      padding: 50px 15px;
      max-width: 800px;
      margin: 0 auto;
    }
    h2 {
      text-align: center;
      margin-bottom: 40px;
    }
    .contact-info {
      margin-bottom: 40px;
    }
    .contact-info p {
      font-size: 1.1rem;
      margin: 10px 0;
    }
    iframe {
      border: none;
      width: 100%;
      height: 400px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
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
          <li class="nav-item"><a class="nav-link" href="reserve.php">Reservation</a></li>
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contact Section -->
  <section class="contact-section">
    <h2>Contact Us</h2>
    <div class="contact-info">
      <p><strong>Address:</strong> 123 Foodie Lane, Flavor Town, USA</p>
      <p><strong>Phone:</strong> +234 (810) 646-7996</p>
      <p><strong>Email:</strong> fawaskorede248@gmail.com</p>
      <p><strong>Opening Hours:</strong> Mon-Sun, 11am - 10pm</p>
    </div>
    
    <!-- Google Maps Embed -->
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.019759845413!2d-122.41941518468135!3d37.77492977975914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085808f74c42951%3A0x20f65c9f7f4a1ff5!2sSan+Francisco%2C+CA%2C+USA!5e0!3m2!1sen!2s!4v1695254324173!5m2!1sen!2s"
      allowfullscreen=""
      loading="eager"
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </section>

  <script src="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
</body>
</php>
