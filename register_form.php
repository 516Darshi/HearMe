<?php
@include 'config.php';

if (isset($_POST['submit'])) {
   $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
   $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
   $password = trim($_POST['password']);
   $cpassword = trim($_POST['cpassword']);
   $user_type = $_POST['user_type'];

   $error = [];

   // Validation
   if (empty($name) || empty($email) || empty($password) || empty($cpassword)) {
      $error[] = 'All fields are required!';
   }

   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error[] = 'Invalid email format!';
   }

   if (strlen($password) < 6) {
      $error[] = 'Password must be at least 6 characters!';
   }

   if ($password !== $cpassword) {
      $error[] = 'Passwords do not match!';
   }

   // Check if user exists
   $check = mysqli_prepare($conn, "SELECT id FROM user_form WHERE email = ?");
   mysqli_stmt_bind_param($check, "s", $email);
   mysqli_stmt_execute($check);
   mysqli_stmt_store_result($check);

   if (mysqli_stmt_num_rows($check) > 0) {
      $error[] = 'User already exists!';
   }

   // Insert if no error
   if (empty($error)) {
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
      $insert = mysqli_prepare($conn, "INSERT INTO user_form (name, email, password, user_type) VALUES (?, ?, ?, ?)");
      mysqli_stmt_bind_param($insert, "ssss", $name, $email, $hashed_password, $user_type);
      mysqli_stmt_execute($insert);

      header('Location: login_form.php?registered=true');
      exit;
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Register Form</title>
   <link rel="stylesheet" href="css/register.css">
</head>
<body>
<div class="form-container">
   <form action="" method="post">
      <h3>Register Now</h3>
      <?php
      if (!empty($error)) {
         foreach ($error as $err) {
            echo '<span class="error-msg">'.$err.'</span>';
         }
      }
      ?>
      <input type="text" name="name" placeholder="Enter your name" required>
      <input type="email" name="email" placeholder="Enter your email" required>
      <input type="password" name="password" placeholder="Enter your password" required>
      <input type="password" name="cpassword" placeholder="Confirm your password" required>
      <select name="user_type" required>
         <option value="user">User</option>
         <option value="admin">Admin</option>
      </select>
      <input type="submit" name="submit" value="Register Now" class="form-btn">
      <p>Already have an account? <a href="login_form.php">Login now</a></p>
   </form>
</div>
</body>
</html>
