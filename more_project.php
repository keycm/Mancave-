<?php
session_start();
include 'config.php';
include 'login.php';
include 'signup.php';

// Pagination setup
$imagesPerPage = 12;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $imagesPerPage;

$totalImagesResult = $conn->query("SELECT COUNT(*) as total FROM gallery");
$totalImages = $totalImagesResult->fetch_assoc()['total'];
$totalPages = ceil($totalImages / $imagesPerPage);

$sql = "SELECT * FROM gallery ORDER BY uploaded_at DESC LIMIT $imagesPerPage OFFSET $offset";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>A&F Paint Shop Gallery</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <link rel="stylesheet" href="logn.css">
  <link rel="stylesheet" href="sys.js">




  <style>
    /*  */
    .hero-gradient {
      background: linear-gradient(135deg, rgba(55, 65, 81, 0.9) 0%, rgba(17, 24, 39, 0.9) 100%);
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .object-cover {
      transition: all 0.3s ease;
    }

    .object-cover:hover {
      transform: scale(1.03);
    }

    .booking-form {
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .nav-link.active {
      border-bottom: 2px solid #4B5563;
    }

    /* nav */
    .navbar-custom {
      background-color: #2d3748;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .navbar-brand span {
      color: #d1d5db;
    }

    .nav-link {
      color: #e5e7eb;
    }

    .nav-link:hover {
      color: white;
    }

    .navbar-toggler {
      border: none;
    }

    .navbar-toggler:focus {
      outline: none;
      box-shadow: none;
    }

    .nav-log {
      font-size: 15px;
    }

    /*SHOWCASING  */
    .object-cover {
      object-fit: cover;
    }

    .gallery-item {
      position: relative;
    }

    .gallery-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.6);
      opacity: 0;
      transition: opacity 0.3s ease-in-out;
    }

    .gallery-item:hover .gallery-overlay {
      opacity: 1;
    }

    .gallery-overlay p {
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {

      h1,
      h2,
      h3 {
        font-size: 1.2rem;
      }

      .nav-log {
        font-size: 13px;
      }
    }
  </style>
</head>

<body class="bg-gray-100 font-sans">
  <!-- Header/Navigation -->
  <nav class="navbar navbar-expand-md navbar-dark sticky-top navbar-custom">
    <div class="container py-2">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <i class="me-2 text-secondary fs-4"></i>
        <h1 class="h5 m-0 fw-bold">A&F <span>Paint Shop</span></h1>
      </a>

      <!-- Toggler for mobile -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <i class="fas fa-bars text-light fs-4"></i>
      </button>

      <!-- Nav Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto text-center text-md-start me-5">
          <li class="nav-item"><a class="nav-link active" href="index.php#landing">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#booking">Book Now</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
        </ul>
        <!-- Login Button -->
        <?php if (isset($_SESSION['username'])): ?>
          <!-- Show Logout if user is logged in -->
          <div>
            <a href="logout.php"><button class="nav-log btn btn-outline-light ">Logout</button></a>
          </div>

        <?php else: ?>
          <!-- Show Login button if not logged in -->
          <div>
            <button class="nav-log btn btn-outline-light " data-bs-toggle="modal" data-bs-target="#LoginModal">Login</button>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </nav>

  <!-- Back Button -->
<div class="container mt-4">
  <a href="index.php" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i> Back to Home
  </a>
</div>


  <!-- Gallery Section -->
  <div class="container py-5" id="gallery">
    <div class="row g-4">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card shadow-sm h-100 border-0 gallery-item">
            <div class="ratio ratio-4x3 rounded overflow-hidden position-relative">
              <img src="<?= $row['image_path'] ?>" class="w-100 h-100 object-cover img-fluid" alt="Gallery Image">

              <?php if (!empty($row['description'])): ?>
                <div class="gallery-overlay d-flex align-items-center justify-content-center">
                  <p class="text-white text-center m-0 px-2"><?= htmlspecialchars($row['description']) ?></p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>


  <!-- Pagination Links -->
  <div class="container">
    <nav class="mt-4 d-flex justify-content-center">
      <ul class="pagination flex-wrap justify-content-center">
        <!-- Prev -->
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page - 1 ?>">&laquo; Prev</a>
        </li>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>

        <!-- Next -->
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page + 1 ?>">Next &raquo;</a>
        </li>
      </ul>
    </nav>
  </div>


  <!-- Back to Top Button -->
  <button id="backToTop" class="btn btn-dark rounded-circle shadow d-flex align-items-center justify-content-center"
    style="position: fixed; bottom: 2rem; right: 2rem; width: 3rem; height: 3rem; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; z-index: 9999;">
    <i class="fas fa-arrow-up"></i>
  </button>
  <script>
    const backToTopBtn = document.getElementById("backToTop");

    window.addEventListener("scroll", () => {
      if (window.scrollY > 300) {
        backToTopBtn.style.opacity = "1";
        backToTopBtn.style.visibility = "visible";
      } else {
        backToTopBtn.style.opacity = "0";
        backToTopBtn.style.visibility = "hidden";
      }
    });

    backToTopBtn.addEventListener("click", () => {
      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });
    });
  </script>

  <script>
    // Mobile Menu Toggle
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
      const menu = document.getElementById('mobile-menu');
      menu.classList.toggle('hidden');
    });

    // Smooth Scrolling for Navigation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();

        const targetId = this.getAttribute('href');
        const targetElement = document.querySelector(targetId);

        if (targetElement) {
          window.scrollTo({
            top: targetElement.offsetTop - 80,
            behavior: 'smooth'
          });

          // Close mobile menu if open
          document.getElementById('mobile-menu').classList.add('hidden');

          // Update active nav link
          document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
          });
          this.classList.add('active');
        }
      });
    });
  </script>

  <!-- login -->
  <?php if (isset($_GET['login']) && $_GET['login'] === 'success'): ?>
    <script>
      alert('Login successful!');
      if (window.history.replaceState) {
        const url = new URL(window.location);
        url.searchParams.delete('login');
        window.history.replaceState({}, document.title, url.toString());
      }
    </script>
  <?php endif; ?>
  <!-- logout -->
  <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
    <script>
      alert('Logout successful!');
      // Remove the logout=success from the URL without refreshing the page
      if (window.history.replaceState) {
        const url = new URL(window.location);
        url.searchParams.delete('logout');
        window.history.replaceState({}, document.title, url.toString());
      }
    </script>
  <?php endif; ?>

  <!-- Bootstrap JS bundle (Popper + Bootstrap JS) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>

</body>

</html>