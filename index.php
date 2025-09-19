<?php
session_start();
 
// Prepare session container
if (!isset($_SESSION['mini_user'])) {
  $_SESSION['mini_user'] = null;
}
 
$errors = [];
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Manually checking if POST values are set
  $name  = isset($_POST['name']) ? trim($_POST['name']) : '';
  $age   = isset($_POST['age']) ? trim($_POST['age']) : '';
  $email = isset($_POST['email']) ? trim($_POST['email']) : '';
 
  // Validation checks
  if ($name === '' || $age === '' || $email === '') {
    $errors[] = "All fields are required.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
  } elseif (!ctype_digit($age) || (int)$age <= 0) {
    $errors[] = "Age must be a positive integer.";
  }
 
  // If no errors, save to session and redirect
  if (empty($errors)) {
    $_SESSION['mini_user'] = [
      'name'  => $name,
      'age'   => (int)$age,
      'email' => $email
    ];
    // Redirect to profile page
    header("Location: profile.php");
    exit;
  }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Registration Form</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 520px; margin: 3rem auto; }
    .error { color: #b00020; }
    form { display: grid; gap: .75rem; }
    input { padding: .5rem; }
    button { padding: .5rem .75rem; cursor: pointer; }
  </style>
</head>
<body>
  <h1>Registration Entry</h1>
 
  <!-- Display errors -->
  <?php if (!empty($errors)): ?>
    <div class="error">
      <?php foreach ($errors as $e) echo "<p>" . htmlspecialchars($e) . "</p>"; ?>
    </div>
  <?php endif; ?>
 
  <!-- Registration form -->
  <form method="POST" action="index.php">
    <label>
      Name:
      <input type="text" name="name" required placeholder="Maki Baka">
    </label>
    <label>
      Age:
      <input type="number" name="age" required min="1" placeholder="30">
    </label>
    <label>
      Email:
      <input type="email" name="email" required placeholder="makibakawho@example.com">
    </label>
    <button type="submit">Register</button>
  </form>
 
  <!-- Display link to profile if already registered -->
  <?php if (isset($_SESSION['mini_user']) && $_SESSION['mini_user'] !== null): ?>
    <p style="margin-top:1rem">
      Already registered? View your <a href="profile.php">profile details</a>.
    </p>
  <?php endif; ?>
</body>
</html>
