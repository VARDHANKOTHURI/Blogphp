<?php
include 'db.php';
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Blog posts</h1>

<a href="create.php">Add Post</a>

<form method="get" action="index.php" class="search-form">
  <input type="text" name="search"
         placeholder="Search posts by title or content"
         value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
  <button type="submit">Search</button>
</form>

<?php
$search = '';
$where = '';
if (isset($_GET['search']) && $_GET['search'] != '') {
  $search = $conn->real_escape_string($_GET['search']);
  $where = "WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
}
$result = $conn->query("SELECT * FROM posts $where ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
  echo "<h2>".htmlspecialchars($row['title'])."</h2>";
  echo "<p>".htmlspecialchars($row['content'])."</p>";
  echo "<a href='edit.php?id={$row['id']}'>Edit</a> | ";
  echo "<a href='delete.php?id={$row['id']}'>Delete</a><hr>";
}
?>

</body>
</html>