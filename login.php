<?php include 'header.php'; ?>
<?php include 'db.php'; ?>
<form method="post">
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit" name="login">Login</button>
</form>
<?php
if(isset($_POST['login'])){
  $user=$conn->real_escape_string($_POST['username']);
  $pass=$_POST['password'];
  $res=$conn->query("SELECT * FROM users WHERE username='$user'");
  $data=$res->fetch_assoc();
  if($data && password_verify($pass,$data['password'])){
    $_SESSION['user']=$user;
    header("Location: dashboard.php");
  } else {
    echo "Invalid login!";
  }
  if ($hashed_pass && password_verify($pass, $hashed_pass)) {
    $_SESSION['user'] = $user;
    header("Location: index.php");
    exit();
}
}
?>

