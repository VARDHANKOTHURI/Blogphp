<?php
include 'header.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<?php include 'db.php'; ?>
<form method="post">
  <input type="text" name="title" placeholder="Title" required><br>
  <textarea name="content" placeholder="Content" required></textarea><br>
  <button type="submit" name="submit">Add Post</button>
</form>
<?php
if(isset($_POST['submit'])){
  $title=$conn->real_escape_string($_POST['title']);
  $content=$conn->real_escape_string($_POST['content']);
  $conn->query("INSERT INTO posts (title,content) VALUES('$title','$content')");
  header("Location: index.php");
}
?>