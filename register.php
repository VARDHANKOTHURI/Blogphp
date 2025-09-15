<?php include 'header.php'; ?>
<?php include 'db.php'; ?>
<form method="post">
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit" name="register">Register</button>
</form>
<?php
if(isset($_POST['register'])){
  $user=$conn->real_escape_string($_POST['username']);
  $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
  $conn->query("INSERT INTO users (username,password) VALUES('$user','$pass')");
  echo "User registered!";
  header("Location: login.php");
  exit();
}
?>
