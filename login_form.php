<?php
@include 'config.php';
session_start();

if (isset($_POST['submit'])) {
   $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
   $password = $_POST['password'];

   $error = [];

   $query = mysqli_prepare($conn, "SELECT * FROM user_form WHERE email = ?");
   mysqli_stmt_bind_param($query, "s", $email);
   mysqli_stmt_execute($query);
   $result = mysqli_stmt_get_result($query);

   if ($row = mysqli_fetch_assoc($result)) {
      if (password_verify($password, $row['password'])) {
         if ($row['user_type'] === 'admin') {
            $_SESSION['admin_name'] = $row['name'];
            header('Location: admin_page.php');
            exit;
         } elseif ($row['user_type'] === 'user') {
            $_SESSION['user_name'] = $row['name'];
            header('Location: user_page.php');
            exit;
         }
      } else {
         $error[] = 'Incorrect email or password!';
      }
   } else {
      $error[] = 'Incorrect email or password!';
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Login Form</title>

   <link rel="stylesheet" href="css/register.css">

  
</head>
<body>
<div class="form-container">
   <form action="" method="post">
      <h3>Login Now</h3>
      <?php
      if (isset($_GET['registered'])) {
         echo '<span class="success-msg">Registration successful! Please login.</span>';
      }
      if (!empty($error)) {
         foreach ($error as $err) {
            echo '<span class="error-msg">'.$err.'</span>';
         }
      }
      ?>
      <input type="email" name="email" placeholder="Enter your email" required>
      <input type="password" name="password" placeholder="Enter your password" required>
      <input type="submit" name="submit" value="Login Now" class="form-btn">
      <p>Don’t have an account? <a href="register_form.php">Register now</a></p>
   </form>
</div>
</body>
</html>
