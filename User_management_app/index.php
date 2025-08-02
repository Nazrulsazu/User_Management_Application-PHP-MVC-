
<?php 
session_start();
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if(isset($_SESSION['user']))
    {

    echo '<button><a href="logout.php">Logout</a></button>';
}
    else{
    echo'<button><a href="login.php">Login</a></button>';
    }?>
