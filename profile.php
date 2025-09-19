<?php
session_start();

// Check if the user is set in the session, if not redirect to register page
if (!isset($_SESSION['mini_user'])) {
  header("Location: register.php");
  exit;
}

// Get user details from session
$user = $_SESSION['mini_user'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Profile Details</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 640px; margin: 3rem auto; }
    a.button { display: inline-block; padding: .4rem .6rem; border: 1px solid #ccc; text-decoration: none; }
  </style>
</head>
<body>
  <h1>Registered User Details</h1>
 
  <ul>
    <li><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></li>
    <li><strong>Age:</strong> <?= (int)$user['age'] ?></li>
    <li><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></li>
  </ul>
 
  <p style="margin-top:1rem">
    <a class="button" href="index.php">Back to Registration</a>
  </p>
</body>
</html>
