<?php
session_start();
include 'config.php';

// --- LOGIN LOGIC (from login.php) ---
if (isset($_POST['login'])) {     
    $identifier = $_POST['identifier'];     
    $password = $_POST['password'];      
    $sql = "SELECT * FROM users WHERE username=? OR email=? LIMIT 1";     
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $identifier, $identifier);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);     
    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        // Check for activation
        if (!empty($row['account_activation_hash'])) {
            $_SESSION['error_message'] = "Your account is not activated. Please enter the OTP sent to your email.";
            $_SESSION['otp_email'] = $row['email']; // Pass email to OTP page
            header("Location: verify_otp.php");
            exit();
        }
        // Check password
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_id'] = $row['id']; // Store user_id for bookings
            $_SESSION['role'] = $row['role'];
            $_SESSION['success_message'] = "Login successful! Welcome, " . $row['username'] . ".";
            unset($_SESSION['old_identifier']); 
            header("Location: " . ($row['role'] == 'admin' ? 'admin.php' : 'index.php'));
            exit();
        } else {
            $_SESSION['error_message'] = "Invalid password!";
            $_SESSION['old_identifier'] = $identifier;
            header("Location: index.php?login=1"); // ?login=1 will trigger JS to open modal
            exit();
        }
    } else {
        $_SESSION['error_message'] = "No account found with that username or email!";
        $_SESSION['old_identifier'] = $identifier;
        header("Location: index.php?login=1");
        exit();
    }
} 

// --- SIGNUP LOGIC (from signup.php, using OTP) ---
if (isset($_POST['sign'])) {
  $name = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];
  $_SESSION['signup_old'] = ['username' => $name, 'email' => $email];

  if (empty($name)) {
    $_SESSION['error_message'] = "Name is required!";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_message'] = "Valid email is required!";
  } elseif (strlen($password) < 8) {
    $_SESSION['error_message'] = "Password must be at least 8 characters!";
  } elseif (!preg_match("/[a-z]/i", $password)) {
    $_SESSION['error_message'] = "Password must contain at least one letter!";
  } elseif (!preg_match("/[0-9]/", $password)) {
    $_SESSION['error_message'] = "Password must contain at least one number!";
  } elseif ($password !== $confirm_password) {
    $_SESSION['error_message'] = "Passwords do not match!";
  } else {
    $check_sql = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
      $_SESSION['error_message'] = "This email address is already registered!";
    } else {
      $password_hash = password_hash($password, PASSWORD_DEFAULT);
      $otp = random_int(100000, 999999);
      $otp_expiry = date("Y-m-d H:i:s", time() + 60 * 10); // 10 min expiry
      // Using 'account_activation_hash' for OTP and 'reset_token_expires_at' for expiry
      $sql = "INSERT INTO users (username, email, password, account_activation_hash, reset_token_expires_at) VALUES (?, ?, ?, ?, ?)";
      $stmt = $conn->prepare($sql);
      if ($stmt) {
        $stmt->bind_param("sssss", $name, $email, $password_hash, $otp, $otp_expiry);
        if ($stmt->execute()) {
          $mail = require __DIR__ . "/reset_mailer.php";
          $mail->setFrom("noreply@example.com", "Kanto Kartell");
          $mail->addAddress($email);
          $mail->Subject = "Your Account Activation OTP";
          $mail->isHTML(true);
          $mail->Body = "<p>Your account activation OTP for Kanto Kartell is:</p><h2 style='text-align:center;'><b>$otp</b></h2><p>This code expires in 10 minutes.</p>";
          try {
            $mail->send();
            $_SESSION['otp_email'] = $email;
            $_SESSION['success_message'] = "Registered Successfully! Please check your email for the OTP.";
            unset($_SESSION['signup_old']);
            header("Location: verify_otp.php"); // Redirect to OTP page
            exit;
          } catch (Exception $e) {
            $_SESSION['error_message'] = "Mailer error: {$mail->ErrorInfo}";
          }
        } else {
          $_SESSION['error_message'] = "Database error: " . $conn->error;
        }
      } else {
        $_SESSION['error_message'] = "SQL prepare error: " . $conn->error;
      }
    }
  }
  // If any error, redirect back to open the signup modal
  if (isset($_SESSION['error_message'])) {
      header("Location: index.php?signup=1");
      exit;
  }
}

// --- RESET PASSWORD LOGIC (from send_password_reset.php) ---
if (isset($_POST['send_reset'])) {
    $email = $_POST["email"] ?? '';
    if (empty($email)) {
        $_SESSION['error_message'] = "Email is required.";
        $_SESSION['show_reset_modal'] = true;
        header("Location: index.php");
        exit();
    }
    $token = bin2hex(random_bytes(16));
    $token_hash = hash("sha256", $token);
    $expiry = date("Y-m-d H:i:s", time() + 60 * 30); // 30 min expiry
    $sql = "UPDATE users SET reset_token_hash = ?, reset_token_expires_at = ? WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $token_hash, $expiry, $email);
    $stmt->execute();
    if ($stmt->affected_rows > 0) {
        $mail = require __DIR__ . "/reset_mailer.php";
        $mail->setFrom("noreply@example.com", "Zyrus");
        $mail->addAddress($email);
        $mail->Subject = "Password Reset Request";
        // IMPORTANT: Update 'localhost/Capstone_AF' to your actual project path
        $resetUrl = "http://localhost/System/reset_password.php?token=$token"; 
        $mail->isHTML(true);
        $mail->Body = "<p>Click <a href=\"$resetUrl\">here</a> to reset your password. This link expires in 30 minutes.</p>";
        try {
            $mail->send();
            $_SESSION['success_message'] = "Message sent, please check your inbox.";
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Message could not be sent. Mailer error: {$mail->ErrorInfo}";
        }
    } else {
        $_SESSION['error_message'] = "No account found with that email.";
    }
    $_SESSION['show_reset_modal'] = true; // Flag to re-open modal
    header("Location: index.php");
    exit();
}

// --- BOOKING LOGIC (from submit_booking.php) ---
if (isset($_POST['submit_booking'])) {
    // 1. Check if logged in
    if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
        $_SESSION['error_message'] = "You must be logged in to make a appointment.";
        $_SESSION['show_reservation_modal'] = true; // Flag to re-open modal
        header("Location: index.php");
        exit;
    }
    
    $user_id = $_SESSION['user_id'];
    
    // 2. Get data from the new form
    $service = $_POST['service'] ?? '';
    $time = $_POST['time'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    $preferred_date = date('Y-m-d'); // New UI doesn't have a date picker, assume today
    
    // 3. Get user's name for the booking
    $user_stmt = mysqli_prepare($conn, "SELECT username FROM users WHERE id = ?");
    mysqli_stmt_bind_param($user_stmt, "i", $user_id);
    mysqli_stmt_execute($user_stmt);
    $user_res = mysqli_stmt_get_result($user_stmt);
    $user_row = mysqli_fetch_assoc($user_res);
    $full_name = $user_row['username'] ?? 'Unknown User';

    // 4. Insert into DB, mapping new fields to old table structure
    $sql = "INSERT INTO bookings (user_id, service, vehicle_type, vehicle_model, preferred_date, full_name, phone_number, special_requests, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
    $stmt = mysqli_prepare($conn, $sql);
    
    // --- MAPPING ---
    // We'll store the 'time' in the 'vehicle_type' column as it's a VARCHAR
    // The other fields from the old form aren't in the new UI, so we pass blanks
    $vehicle_type = $time; 
    $vehicle_model = ''; // Not in new form
    $phone_number = ''; // Not in new form

    mysqli_stmt_bind_param($stmt, "isssssss",
        $user_id, $service, $vehicle_type, $vehicle_model, $preferred_date,
        $full_name, $phone_number, $remarks
    );

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_message'] = "Appointment submitted successfully! Please wait for admin approval.";
        header("Location: index.php?booking_success=1");
        exit;
    } else {
        $_SESSION['error_message'] = "Database error: " . mysqli_stmt_error($stmt);
        $_SESSION['show_reservation_modal'] = true; // Flag to re-open modal
        header("Location: index.php");
        exit;
    }
}

// --- Set loggedIn status for UI ---
$loggedIn = isset($_SESSION['username']);

// --- ***** NEW: FETCH DYNAMIC CONTENT ***** ---
// Fetch latest announcement
$announcement_sql = "SELECT * FROM announcements ORDER BY created_at DESC LIMIT 1";
$announcement_result = mysqli_query($conn, $announcement_sql);
$announcement = mysqli_fetch_assoc($announcement_result);

// Fetch all services
$services_sql = "SELECT * FROM services ORDER BY id DESC";
$services_result = mysqli_query($conn, $services_sql);
$services = [];
if ($services_result) {
    while ($row = mysqli_fetch_assoc($services_result)) {
        $services[] = $row;
    }
}

// --- ***** NEW: FETCH QUEUE DATA ***** ---
// Fetches today's approved bookings, ordered by time.
// It uses STR_TO_DATE to correctly sort times like "1:00 PM" and "10:00 AM"
$queue_sql = "SELECT id, vehicle_type, status FROM bookings 
              WHERE status = 'approved' AND preferred_date = CURDATE() 
              ORDER BY STR_TO_DATE(vehicle_type, '%l:%i %p') ASC";
$queue_result = mysqli_query($conn, $queue_sql);
$queue_items = [];
if ($queue_result) {
    while ($row = mysqli_fetch_assoc($queue_result)) {
        $queue_items[] = $row;
    }
}
// --- ***** END OF NEW CONTENT FETCH ***** ---

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zyrus Barber Shop</title>
    
    <link rel="stylesheet" href="style.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
</head>
<body>

    <div class="page-container">
        
        <?php if ($loggedIn): ?>
            <div class="floating-user-group">
                <span class="welcome-user">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <a href="admin.php" class="floating-user-icon logout-btn" title="Admin Panel" style="background-color: #3498db;">
                        <i class="fas fa-cog"></i>
                    </a>
                <?php endif; ?>

                <a href="logout.php" class="floating-user-icon logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        <?php else: ?>
            <a href="#" class="floating-user-icon" id="openSignInModal" title="Login / Register">
                <i class="fas fa-user"></i>
            </a>
        <?php endif; ?>

        <main>
            <section id="hero">
                <div class="hero-container">

                    <div class="hero-top-bar" data-aos="fade-in" data-aos-delay="200">
                        <div class="hero-top-logo">
                            <img src="https://loremflickr.com/170/170/barber,pole,logo,monochrome?random=11" alt="Zyrus Circle Logo">
                        </div>
                        <div class="hero-top-booking-info">
                            <h4>Start your Appointment!</h4>
                            <p>G Gupitan! | G Tambayan!</p>
                            
                            <a href="#" class="btn-primary" id="<?php echo ($loggedIn ? 'openReservationModal' : 'openSignInModal'); ?>">Start now</a> 
                            </div>
                    </div>
                    
                    <div class="hero-left-panel" data-aos="fade-in">
                        
                        <nav class="hero-nav">
                            <div class="logo">
                                <h3>Zyrus Barber Shop</h3>
                                <p>EST  2010</p>
                                <p class="tagline">Look Sharp, Stay Sharp</p>
                            </div>
                            <ul class="nav-links">
                                <li><a href="#hero">Home</a></li>
                                <li><a href="#about">About</a></li>
                                <li><a href="#services">Services</a></li>
                                <li><a href="#reviews">Reviews</a></li>
                            </ul>
                        </nav>

                        <div class="hero-left-content">
                            
                            <div class="top-haircuts-panel">
                                <h3>Top Haircut</h3>
                                <ul>
                                    <?php if (empty($services)): ?>
                                        <li>No services found.</li>
                                    <?php else: ?>
                                        <?php $top_haircuts = array_slice($services, 0, 5); // Get first 5 services ?>
                                        <?php foreach ($top_haircuts as $haircut): ?>
                                            <li>
                                                <img src="<?php echo htmlspecialchars($haircut['image'] ? 'uploads/' . $haircut['image'] : 'kanto.png'); ?>" alt="<?php echo htmlspecialchars($haircut['name']); ?>">
                                                <div>
                                                    <h4><?php echo htmlspecialchars($haircut['name']); ?></h4>
                                                    <a href="#services">Details</a>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </ul>
                            </div>

                            <div class="queue-panel">
                                <h3><i class="fas fa-calendar-alt"></i> Currently In Line</h3>
                                <div class="queue-wrapper">
                                    <table id="queue-table">
                                        <thead>
                                            <tr><th>ID</th><th>TIME</th><th>STATUS</th></tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($queue_items)): ?>
                                                <tr><td colspan="3" style="text-align: center; padding: 1rem;">No approved bookings for today.</td></tr>
                                            <?php else: ?>
                                                <?php foreach ($queue_items as $index => $item): ?>
                                                    <?php
                                                        // Logic to set "Next" and "Standby"
                                                        // You need an admin action to set "Ongoing"
                                                        $status_text = 'Standby';
                                                        $status_class = 'status-standby';
                                                        if ($index == 0) {
                                                            $status_text = 'Next';
                                                            $status_class = 'status-next';
                                                        }
                                                    ?>
                                                    <tr>
                                                        <td>#<?php echo htmlspecialchars($item['id']); ?></td>
                                                        <td><?php echo htmlspecialchars($item['vehicle_type']); // This is the 'time' ?></td>
                                                        <td class="<?php echo $status_class; ?>"><?php echo $status_text; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                    <p class="queue-date">Date & Time: <?php echo date('M d, Y | h:ia'); ?></p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                    <div class="hero-right-panel" data-aos="fade-in" data-aos-delay="100">
                        
                        <div class="sidebar-card-container">
                            
                            <div class="announcement-panel">
                                <i class="fas fa-bullhorn" style="font-size: 1.25rem; margin-right: 4rem;"></i>
                                  <h4>
                                    <?php echo htmlspecialchars($announcement['title'] ?? 'Announcement'); ?>
                                </h4>
                                <p style="text-align: left; white-space: pre-wrap;"><?php echo nl2br(htmlspecialchars($announcement['content'] ?? 'No announcements at this time.')); ?></p>
                            </div>

                            <div class="schedule-panel">
                                <h4><i class="far fa-clock"></i> Shop Schedule</h4>
                                <ul>
                                    <li>Monday to Saturday</li>
                                    <li>9:30am - 7:00pm</li>
                                    <li>Sunday</li>
                                    <li>9:00am - 7:00pm</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="hero-contact-info">
                            <p class="contact-item"><strong><i class="fas fa-phone-alt"></i> Phone</strong> <span>+63 912 345 6789</span></p>
                            <p class="contact-item"><strong><i class="fas fa-envelope"></i> Email</strong> <span>zyrusbarbershop@gmail.com</span></p>
                            <div class="hero-socials">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-google"></i></a> 
                            </div>
                        </div>

                    </div>
                </div>
            </section>
            
            <section id="about" class="content-panel" data-aos="fade-in">
                <div class="about-container">
                    <div class="section-title">
                        <h2><i class="fas fa-store"></i> About</h2>
                    </div>

                    <div class="about-item">
                        <div class="about-item-image">
                            <img src="https://loremflickr.com/500/300/barbershop,sign?random=1" alt="Kanto Kartell Sign">
                        </div>
                        <div class="about-item-text">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        </div>
                    </div>

                    <div class="about-item">
                        <div class="about-item-image">
                            <img src="https://loremflickr.com/500/300/barber,tools?random=2" alt="Barber Tools">
                        </div>
                        <div class="about-item-text">
                            <h3>Barber</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="services" class="content-panel" data-aos="fade-in">
                <div class="section-title">
                    <h2><i class="fas fa-cut"></i> Services</h2>
                </div>

                <div class="services-grid">
                    
                    <?php if (empty($services)): ?>
                        <p style="text-align: center; grid-column: 1 / -1;">No services are currently available. Please check back later.</p>
                    <?php else: ?>
                        <?php foreach ($services as $service): ?>
                            <div class="service-card" data-aos="fade-in">
                                <div class="service-card-image">
                                    <img src="<?php echo htmlspecialchars($service['image'] ? 'uploads/' . $service['image'] : 'kanto.png'); ?>" alt="<?php echo htmlspecialchars($service['name']); ?>">
                                </div>
                                <div class="service-card-content">
                                    <h4><?php echo htmlspecialchars($service['name']); ?></h4>
                                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>

            </section>

            <section id="reviews" class="content-panel" data-aos="fade-in">
                <div class="section-title">
                    <h2><i class="fas fa-comments"></i> Reviews</h2>
                </div>
                <div class="reviews-grid">
                    
                    <div class="review-card" data-aos="fade-in" data-aos-delay="0">
                        <div class="review-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                        <div class="review-author">
                            <div class="author-icon">
                                <i class="fas fa-cut"></i> 
                            </div>
                        </div>
                    </div>

                    <div class="review-card" data-aos="fade-in" data-aos-delay="100">
                        <div class="review-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                        <div class="review-author">
                            <div class="author-icon">
                                <i class="fas fa-cut"></i> 
                            </div>
                        </div>
                    </div>

                    <div class="review-card" data-aos="fade-in" data-aos-delay="200">
                        <div class="review-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                        <div class="review-author">
                            <div class="author-icon">
                                <i class="fas fa-cut"></i> 
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <footer data-aos="fade-in" data-aos-anchor-placement="top-bottom">
        <div class="footer-main">
            <div class="footer-column brand-info">
                <div class="footer-logo">
                    <h3>Zyrus Barber Shop</h3>
                </div>
                <p class="footer-est">EST 2010</p>
                <p class="footer-tagline">Feel Sharp, Stay Sharp</p>
                <div class="footer-socials">
                    <a href="#" class="social-icon facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon google"><i class="fab fa-google"></i></a> 
                </div>
                <p class="footer-address"> Pio Model Community Resettlement, Porac, Pampanga</p>
            </div>

            <div class="footer-column quick-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#hero">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                </ul>
            </div>

            <div class="footer-column contact-info">
                <h4>Contact Us</h4>
                <ul>
                    <li>Pio Model Community Resettlement, Porac, Pampanga</li>
                    <li>zyrusbarbershop@gmail.com</li>
                    <li>Phone: +63 912 345 6789</li>
                </ul>
            </div>

            <div class="footer-column hours-info">
                <h4>Hours</h4>
                <ul>
                    <li><span>Monday</span> <span>|</span> <span>9:30am - 7:00pm</span></li>
                    <li><span>Tuesday</span> <span>|</span> <span>Closed</span></li>
                    <li><span>Wed - Sat</span> <span>|</span> <span>9:30am - 7:00pm</span></li>
                    <li><span>Sunday</span> <span>|</span> <span>9:00am - 7:00pm</span></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2010 Zyrus Barber Shop. All right reserved.</p>
        </div>
    </footer>

    
    <div class="modal-overlay" id="signInModal">
        <div class="modal-container">
            <button class="modal-close-btn">&times;</button>
            <div class="modal-left">
                <img src="kanto.png" alt="Kanto Kartell Logo">
                <h3>Look Sharp, Stay Sharp</h3>
                <p>G Gupitan! G Tambayan!</p>
            </div>
            <div class="modal-right">
                <form action="index.php" method="POST">
                    <h2>Sign In</h2>
                    
                    <?php if (isset($_SESSION['error_message']) && isset($_GET['login'])): ?>
                        <div class="modal-message error">
                            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                        </div>
                    <?php endif; ?>
                     <?php if (isset($_SESSION['success_message']) && isset($_GET['login'])): ?>
                        <div class="modal-message success">
                            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="signin-username">Username or Email</label>
                        <input type="text" id="signin-username" name="identifier" placeholder="Enter your username or email"
                               value="<?php echo isset($_SESSION['old_identifier']) ? htmlspecialchars($_SESSION['old_identifier']) : ''; ?>">
                        <?php if (isset($_SESSION['old_identifier'])) unset($_SESSION['old_identifier']); ?>
                    </div>
                    <div class="form-group">
                        <label for="signin-password">Password</label>
                        <input type="password" id="signin-password" name="password" placeholder="Enter your password">
                    </div>
                    <a href="#" class="form-link" id="openResetFromLogin">Forgot Password?</a>
                    <button type="submit" class="btn-modal" name="login" value="1">Sign In</button>
                    <p class="form-toggle-text">Don't have account? <a href="#" id="openRegisterFromLogin">Register here</a></p>
                </form>
                </div>
        </div>
    </div>

    <div class="modal-overlay" id="registerModal">
        <div class="modal-container">
            <button class="modal-close-btn">&times;</button>
            <div class="modal-left">
                <img src="kanto.png" alt="Kanto Kartell Logo">
                <h3>Look Sharp, Stay Sharp</h3>
                <p>G Gupitan! G Tambayan!</p>
            </div>
            <div class="modal-right">
                <form action="index.php" method="POST">
                    <h2>Register</h2>

                    <?php if (isset($_SESSION['error_message']) && isset($_GET['signup'])): ?>
                        <div class="modal-message error">
                            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="register-username">Username</label>
                        <input type="text" id="register-username" name="username" placeholder="Enter your username"
                               value="<?php echo isset($_SESSION['signup_old']['username']) ? htmlspecialchars($_SESSION['signup_old']['username']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="register-email">Email Address</label>
                        <input type="email" id="register-email" name="email" placeholder="Enter your email"
                               value="<?php echo isset($_SESSION['signup_old']['email']) ? htmlspecialchars($_SESSION['signup_old']['email']) : ''; ?>">
                        <?php if (isset($_SESSION['signup_old'])) unset($_SESSION['signup_old']); ?>
                    </div>
                    <div class="form-group">
                        <label for="register-password">Password</label>
                        <input type="password" id="register-password" name="password" placeholder="Create a password">
                    </div>
                    <div class="form-group">
                        <label for="register-confirm-password">Confirm Password</label>
                        <input type="password" id="register-confirm-password" name="confirm_password" placeholder="Confirm your password">
                    </div>
                    <button type="submit" class="btn-modal" name="sign" value="1">Register</button>
                    <p class="form-toggle-text">Already have an account? <a href="#" id="openLoginFromRegister">Sign in here</a></p>
                </form>
                </div>
        </div>
    </div>

    <div class="modal-overlay" id="resetPasswordModal">
        <div class="modal-container">
            <button class="modal-close-btn">&times;</button>
            <div class="modal-left">
                <img src="kanto.png" alt="Kanto Kartell Logo">
                <h3>Look Sharp, Stay Sharp</h3>
                <p>G Gupitan! G Tambayan!</p>
            </div>
            <div class="modal-right">
                <form action="index.php" method="POST">
                    <h2>Reset Password</h2>
                    <p class="form-toggle-text" style="margin-bottom: 1rem;">Enter your email to receive a reset link.</p>

                    <?php if (isset($_SESSION['error_message']) && isset($_SESSION['show_reset_modal'])): ?>
                        <div class="modal-message error">
                            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['success_message']) && isset($_SESSION['show_reset_modal'])): ?>
                        <div class="modal-message success">
                            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="reset-email">Email address</label>
                        <input type="email" id="reset-email" name="email" placeholder="Enter email address">
                    </div>
                    <button type="submit" class="btn-modal" name="send_reset" value="1">Send Code</button>
                </form>
                </div>
        </div>
    </div>

    <div class="modal-overlay" id="reservationModal">
        <div class="modal-container">
            <button class="modal-close-btn">&times;</button>
            <div class="modal-left">
                <img src="kanto.png" alt="Kanto Kartell Logo">
                <h3>Look Sharp, Stay Sharp</h3>
                <p>G Gupitan! G Tambayan!</p>
            </div>
            <div class="modal-right">
                <form action="index.php" method="POST">
                    <h2>Appointment</h2>

                    <?php if (isset($_SESSION['error_message']) && isset($_SESSION['show_reservation_modal'])): ?>
                        <div class="modal-message error">
                            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="reservation-time">Time</label>
                        <select id="reservation-time" name="time" required>
                            <option value="" disabled selected>Select Time</option>
                            <option value="10:00 AM">10:00 AM</option>
                            <option value="10:30 AM">10:30 AM</option>
                            <option value="11:00 AM">11:00 AM</option>
                            <option value="11:30 AM">11:30 AM</option>
                            <option value="1:00 PM">1:00 PM</option>
                            <option value="1:30 PM">1:30 PM</option>
                            <option value="2:00 PM">2:00 PM</option>
                            <option value="2:30 PM">2:30 PM</option>
                            <option value="3:00 PM">3:00 PM</option>
                            <option value="3:30 PM">3:30 PM</option>
                            <option value="4:00 PM">4:00 PM</option>
                            <option value="4:30 PM">4:30 PM</option>
                            <option value="5:00 PM">5:00 PM</option>
                            <option value="5:30 PM">5:30 PM</option>
                            <option value="6:00 PM">6:00 PM</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="reservation-service">Service Type</label>
                        <input type="text" id="reservation-service" name="service" placeholder="e.g., Buzz Cut" required>
                    </div>
                    <div class="form-group">
                        <label for="reservation-remarks">Remarks / Notes</label>
                        <textarea id="reservation-remarks" name="remarks" rows="4" placeholder="Any special requests?"></textarea>
                    </div>
                    <button type="submit" class="btn-modal" name="submit_booking" value="1">Reserve</button>
                </form>
                </div>
        </div>
    </div>
    
    <script src="script.js"></script>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800, // Animation duration in milliseconds
            once: true, // Whether animation should happen only once
            offset: 50 // Offset (in px) from the original trigger point
        });

        // This script will auto-open modals if a PHP error occurred
        document.addEventListener('DOMContentLoaded', () => {
            
            // Find all modals
            const signInModal = document.getElementById('signInModal');
            const registerModal = document.getElementById('registerModal');
            const resetPasswordModal = document.getElementById('resetPasswordModal');
            const reservationModal = document.getElementById('reservationModal');
            
            // Helper function
            const openModal = (modal) => {
                if (modal) modal.classList.add('show');
            };

            // --- Modal opening logic from PHP ---
            <?php if (isset($_SESSION['error_message']) && isset($_GET['login'])): ?>
                openModal(signInModal);
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_message']) && isset($_GET['signup'])): ?>
                openModal(registerModal);
            <?php endif; ?>
            
            <?php if ((isset($_SESSION['error_message']) || isset($_SESSION['success_message'])) && isset($_SESSION['show_reset_modal'])): ?>
                openModal(resetPasswordModal);
                <?php unset($_SESSION['show_reset_modal']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_message']) && isset($_SESSION['show_reservation_modal'])): ?>
                openModal(reservationModal);
                <?php unset($_SESSION['show_reservation_modal']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['success_message']) && !isset($_GET['login']) && !isset($_SESSION['show_reset_modal'])): ?>
                // Show a generic success alert for non-modal successes (like booking)
                alert("<?php echo addslashes($_SESSION['success_message']); ?>");
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

             <?php
                // Clear any remaining error messages after we've used them
                if (isset($_SESSION['error_message']) && !isset($_GET['login']) && !isset($_GET['signup']) && !isset($_SESSION['show_reset_modal']) && !isset($_SESSION['show_reservation_modal'])) {
                     unset($_SESSION['error_message']);
                }
            ?>
        });
    </script>
</body>
</html>