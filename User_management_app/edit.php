<?php
include('config/db.php');
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $stmt  = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $id);
    $stmt->execute();
    header("Location: user-list.php");
}

$result = $conn->query("SELECT * FROM users WHERE id=$id");
$user   = $result->fetch_assoc();
?>

<form method="POST">
  <input name="name" value="<?= $user['name'] ?>">
  <input name="email" value="<?= $user['email'] ?>">
  <button type="submit">Update</button>
</form>
