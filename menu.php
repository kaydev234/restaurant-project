<?php
include 'search.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Delicious Bites - Menu</title>
  <link href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.css" rel="stylesheet" />
  <style>
    body {
      background: #fff8f0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      align-content: center;
    }


    .menu-section {
        padding: 50px 15px;
    }
  
    .dish-img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
    }
    .dish-card {
        transition: box-shadow 0.3s ease;
        height: 100%;
    }
    .dish-card:hover {
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
    }
    
    /* Search styles */
    .search-container {
        background: linear-gradient(135deg, #fff8f0 0%, #ffeaa7 100%);
        border: 2px solid #ffd166;
    }
    
    #searchInput:focus {
        border-color: #ffd166;
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
    }
    
    .badge {
        font-size: 0.7em;
    }
    
    /* Animation for search results */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    #searchResultsContainer .col-md-4 {
        animation: fadeIn 0.5s ease-out;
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
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="menu.php">Menu</a></li>
          <li class="nav-item"><a class="nav-link" href="reserve.php">Reservation</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Menu Section -->
  <section class="menu-section container my-5">
    <h2 class="text-center mb-5">Our Menu</h2>  



    <div id="ms-auto" class="search"></div>
    <input type="text" placeholder="search our menu">
    <button type="submit">search</button>




    <!-- Starters -->
    <h3 class="mb-4">Starters</h3>
    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="card dish-card">
          <img src="bruschetta.webp" alt="Bruschetta" class="dish-img card-img-top" />
          <div class="card-body">
            <h5 class="card-title">Bruschetta</h5>
            <p class="card-text">Grilled bread with tomatoes, garlic, and basil.</p>
            <p class="fw-bold">$7.50</p>
            <form method="post" action="order.php" class="mt-3">
              <input type="hidden" name="item_name" value="Bruschetta">
              <input type="hidden" name="price" value="7.50">
              <div class="input-group">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px;">
                <button type="submit" class="btn btn-sm btn-primary">Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card dish-card">
          <img src="stuff.jpg" alt="Stuffed Mushrooms" class="dish-img card-img-top" />
          <div class="card-body">
            <h5 class="card-title">Stuffed Mushrooms</h5>
            <p class="card-text">Mushrooms filled with cheese and herbs.</p>
            <p class="fw-bold">$8.00</p>
            <form method="post" action="order.php" class="mt-3">
              <input type="hidden" name="item_name" value="Stuffed Mushrooms">
              <input type="hidden" name="price" value="8.00">
              <div class="input-group">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px;">
                <button type="submit" class="btn btn-sm btn-primary">Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card dish-card">
          <img src="mm.jpeg" alt="Garlic Bread" class="dish-img card-img-top" />
          <div class="card-body">
            <h5 class="card-title">Garlic Bread</h5>
            <p class="card-text">Toasted bread with garlic butter and parsley.</p>
            <p class="fw-bold">$5.00</p>
            <form method="post" action="order.php" class="mt-3">
              <input type="hidden" name="item_name" value="Garlic Bread">
              <input type="hidden" name="price" value="5.00">
              <div class="input-group">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px;">
                <button type="submit" class="btn btn-sm btn-primary">Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Courses -->
    <h3 class="mb-4">Main Courses</h3>
    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="card dish-card">
          <img src="grill.webp" alt="Grilled Salmon" class="dish-img card-img-top" />
          <div class="card-body">
            <h5 class="card-title">Grilled Salmon</h5>
            <p class="card-text">Fresh salmon grilled with lemon and herbs.</p>
            <p class="fw-bold">$18.00</p>
            <form method="post" action="order.php" class="mt-3">
              <input type="hidden" name="item_name" value="Grilled Salmon">
              <input type="hidden" name="price" value="18.00">
              <div class="input-group">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px;">
                <button type="submit" class="btn btn-sm btn-primary">Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card dish-card">
          <img src="spaghetti.webp" class="dish-img card-img-top" />
          <div class="card-body">
            <h5 class="card-title">Pasta Carbonara</h5>
            <p class="card-text">Classic creamy pasta with bacon and parmesan.</p>
            <p class="fw-bold">$15.50</p>
            <form method="post" action="order.php" class="mt-3">
              <input type="hidden" name="item_name" value="Pasta Carbonara">
              <input type="hidden" name="price" value="15.50">
              <div class="input-group">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px;">
                <button type="submit" class="btn btn-sm btn-primary">Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card dish-card">
          <img src="grill.webp" alt="Grilled Steak" class="dish-img card-img-top" />
          <div class="card-body">
            <h5 class="card-title">Grilled Steak</h5>
            <p class="card-text">Juicy, tender steak grilled to perfection.</p>
            <p class="fw-bold">$22.00</p>
            <form method="post" action="order.php" class="mt-3">
              <input type="hidden" name="item_name" value="Grilled Steak">
              <input type="hidden" name="price" value="22.00">
              <div class="input-group">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px;">
                <button type="submit" class="btn btn-sm btn-primary">Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Desserts -->
    <h3 class="mb-4">Desserts</h3>
    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="card dish-card">
          <img src="chesse.webp" alt="Cheesecake" class="dish-img card-img-top" />
          <div class="card-body">
            <h5 class="card-title">Cheesecake</h5>
            <p class="card-text">Creamy cheesecake with a graham cracker crust.</p>
            <p class="fw-bold">$7.00</p>
            <form method="post" action="order.php" class="mt-3">
              <input type="hidden" name="item_name" value="Cheesecake">
              <input type="hidden" name="price" value="7.00">
              <div class="input-group">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px;">
                <button type="submit" class="btn btn-sm btn-primary">Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card dish-card">
          <img src="cake.jpg" alt="Chocolate Cake" class="dish-img card-img-top" />
          <div class="card-body">
            <h5 class="card-title">Chocolate Cake</h5>
            <p class="card-text">Rich chocolate cake with fudge frosting.</p>
            <p class="fw-bold">$6.50</p>
            <form method="post" action="order.php" class="mt-3">
              <input type="hidden" name="item_name" value="Chocolate Cake">
              <input type="hidden" name="price" value="6.50">
              <div class="input-group">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px;">
                <button type="submit" class="btn btn-sm btn-primary">Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card dish-card">
          <img src="ice.webp" alt="Ice Cream" class="dish-img card-img-top" />
          <div class="card-body">
            <h5 class="card-title">Ice Cream</h5>
            <p class="card-text">Assorted flavors served with fresh fruit.</p>
            <p class="fw-bold">$5.00</p>
            <form method="post" action="order.php" class="mt-3">
              <input type="hidden" name="item_name" value="Ice Cream">
              <input type="hidden" name="price" value="5.00">
              <div class="input-group">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px;">
                <button type="submit" class="btn btn-sm btn-primary">Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
        <h3 class="mb-4">Nigeria Local Delicacies</h3>
    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="card dish-card">
          <img src="Amala-and-Ewedu.jpeg" alt="Amala-and-Ewedu" class="dish-img card-img-top" />
          <div class="card-body">
            <h5 class="card-title">Amala-and-Ewedu</h5>
            <p class="card-text">A yoruba local meal with delicious taste</p>
            <p class="fw-bold">$7.00</p>
            <form method="post" action="order.php" class="mt-3">
              <input type="hidden" name="item_name" value="Amala-and-Ewedu">
              <input type="hidden" name="price" value="7.00">
              <div class="input-group">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:100px;">
                <button type="submit" class="btn btn-sm btn-primary">Order</button>
              </div>
            </form>
          </div>
        </div>
      </div>
          </div>
        </div>
      </div>
  </section>
  </script>
</body>
</html>
    <!-- try {
        const response = await fetch(`search.php?query=${encodeURIComponent(query)}`);
        const results = await response.json();
        return results;
    } catch (error) {
        console.error('Search error:', error);
        return [];
    }
} -->
</script>
  <script src="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/js/bootstrap.bundle.js"></script>
</body>
</php>
