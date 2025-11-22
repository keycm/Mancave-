<?php
include 'config.php';
// Check if token exists in query
if (!isset($_GET["token"])) {
    die("Activation token is missing.");
}

$token = $_GET["token"];
$token_hash = hash("sha256", $token);

// Connect to database
$conn = require __DIR__ . "/config.php";

// Check if user with this token exists
$sql = "SELECT * FROM users WHERE account_activation_hash = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $token_hash);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("Invalid or expired activation token.");
}

// Check if account is already activated
if ($user["account_activation_hash"] === null) {
    die("Account already activated.");
}

$sql = "UPDATE users SET account_activation_hash = NULL WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $user["id"]);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Account Activation</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <style>
    body {
      background-color: #e5e5e5;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .message-container {
      text-align: center;
      padding: 20px;
    }

    .message-container h1 {
      font-weight: 600;
      font-size: 3.5rem !important;
    }

    .message-container p {
      font-size: 1rem;
      color: #333;
    }


   @media (min-width: 576px) {
      .message-container h1 {
        font-size: 2.5rem;
      }

      .message-container p {
        font-size: 1.1rem;
      }
    }

    @media (min-width: 768px) {
      .message-container h1 {
        font-size: 3rem;
      }

      .message-container p {
        font-size: 1.2rem;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-11 col-sm-10 col-md-8 col-lg-6">
        <div class="message-container">
          <h1>Account Activated</h1>
          <p>Your account has been successfully activated.<br />
             You can click here to <a href="index.php">log in</a>.
          </p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

