<?php
session_start();
include 'config.php';
include 'login.php';
include 'signup.php';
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
    .nav-log{
      font-size: 15px;
    }

       /*SHOWCASING  */
    .object-cover {
      object-fit: cover;
    }

    @media (max-width: 768px) {
  h1, h2, h3 {
    font-size: 1.2rem;
  }

  .nav-log {
    font-size: 13px;
  }
}

  /* Tablet */
  @media (max-width: 992px) {
    .calendar-container iframe {
      height: 500px;
    }
  }

  /* Mobile */
  @media (max-width: 576px) {
    .calendar-container iframe {
      height: 400px;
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
              <button class="nav-log btn btn-outline-light "  data-bs-toggle="modal" data-bs-target="#LoginModal">Login</button>
            </div>
          <?php endif; ?>
        
      </div>
    </div>
  </nav>

<div class="container-fluid " >
  <!-- Back Button -->
<div class=" mt-4">
  <a href="index.php" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i> Back to Home
  </a>
</div>

  <h2 class="mt-5 mx-4">Approved Bookings Calendar</h2>
  <div id="calendar" class="mx-4" ></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var calendarEl = document.getElementById('calendar');
  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    events: 'booking_events.php' // load approved bookings
  });
  calendar.render();
});
</script>
</div>
 <!-- Bootstrap JS bundle (Popper + Bootstrap JS) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>

</body>

</html>