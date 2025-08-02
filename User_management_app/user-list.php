<?php
session_start();
include('config/db.php');
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if (!isset($_SESSION['user'])) {
    die("Access denied. Please <a href='login.php'>log in</a>.");
}
else{
    echo  "<button><a href='index.php'>home</a></button>";
}
if ($_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

$result = $conn->query("SELECT * FROM users");

echo "<h2>User List</h2>";
while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " - " . $row['name'] . " - " . $row['email'];
    echo " [<a href='edit.php?id={$row['id']}'>Edit</a>] ";
    echo " [<a href='delete.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>]<br>";
}

echo "<a href='index.php'>home</a>"
?>
