<?php
session_start();
include('config/db.php');
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt =$conn->prepare("Select * from users where email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();

    $result = $stmt->get_result();
    if($result-> num_rows === 1){
        $user = $result->fetch_assoc();
        if($password=== $user['password'])
        {
            $_SESSION['user']= $user;
            header("Location: user-list.php");
        }else {
            echo "Invalid Password";
        }}
        else{
            echo "No user found";
        }
    }
?>

<form method="POST">
  <input name="email" required type="email" placeholder="Email">
  <input name="password" required type="password" placeholder="Password">
  <button type="submit">Login</button>
</form>
<button ><a href="register.php">Register</a></button>