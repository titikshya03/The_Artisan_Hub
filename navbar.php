<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Artisan Hub:Homepage</title>
  <link rel="stylesheet" href="./asset/bootstrap/bootstrap.min.css">
  <link rel="stylesheet" href="./asset/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <style>
    .nav-btn {
      background: transparent;
      color: #fff;
      font-weight: 600;
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 0;
    }

    .nav-btn:hover {
      color: #d4af37;
      text-shadow: 0 0 8px rgba(212, 175, 55, 0.6);
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom" >
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        <img src="./asset/images/logo.jpeg" alt="AH Logo" />
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
       <?php if(isset($_SESSION['is_admin']) && isset($_SESSION['email']) && $_SESSION['is_admin'] === true) { ?>
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="admin_dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="" role="button" data-bs-toggle="dropdown"><i class="bi bi-person-badge-fill"></i> Admin Panel
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="admin_dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="logout.php"><i class="bi bi-arrow-right-circle"></i> Log Out</a></li>
              </ul>
            </li>
          </ul>
        
        <?php }else if(isset($_SESSION['seller_id'])){ ?>

        <form action="search.php" method="post" class="d-flex mx-auto w-50" role="search">
          <div class="input-group">
            <input name="search_key" class="form-control border-0 shadow-sm rounded-start-pill px-3" type="search" placeholder="🔍 Search products..." aria-label="Search">
            <button class="btn btn-warning rounded-end-pill px-4 fw-bold" type="submit"><i class="bi bi-search-heart"></i> Search</button>
          </div>
        </form>
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-person-badge"></i> Welcome <?php echo $_SESSION['name']; ?>
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php"><i class="bi bi-arrow-right-circle"></i> Log Out</a></li>
            </ul>
          </li>
        </ul>
        <?php } else { ?>
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link nav-btn" href="./"><i class="bi bi-house-door-fill me-2"></i> Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-btn" href="index.php#about"><i class="bi bi-info-circle-fill me-2"></i> About</a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-btn" href="display_products.php"><i class="fa-solid fa-bag-shopping me-1"></i> Our Products</a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-btn" href="index.php#contact"><i class="bi bi-envelope-fill me-2"></i> Contact Us</a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link nav-btn" href="login.php"><i class="bi bi-person-circle me-1"></i> Login</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="" onclick="changeFontSize('increase')" title="Increase Font Size"><i class="bi bi-zoom-in"></i></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="" onclick="changeFontSize('decrease')" title="Decrease Font Size"><i class="bi bi-zoom-out"></i></a>
            </li>
          </ul>
        <?php } ?>
      </div>
    </div>
  </nav>