<?php
include 'header.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<?php include 'db.php';
$id=intval($_GET['id']);
$res=$conn->query("SELECT * FROM posts WHERE id=$id");
$post=$res->fetch_assoc();
?>
<form method="post">
  <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>"><br>
  <textarea name="content"><?= htmlspecialchars($post['content']) ?></textarea><br>
  <button type="submit" name="update">Update</button>
</form>
<?php
if(isset($_POST['update'])){
  $title=$conn->real_escape_string($_POST['title']);
  $content=$conn->real_escape_string($_POST['content']);
  $conn->query("UPDATE posts SET title='$title',content='$content' WHERE id=$id");
  header("Location: index.php");
}
?>