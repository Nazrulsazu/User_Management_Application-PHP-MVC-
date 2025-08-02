<?php include('config/db.php');

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $name = $_POST['name'];
    $email = $_POST['email'];
     $password = $_POST['password'];

   $stmt = $conn->prepare("INSERT INTO users (name,email,password)VALUES(?,?,?)");
   $stmt->bind_param("sss",$name,$email,$password);  
if($stmt->execute())
    {
        header("Location: index.php");
    }
    else{
        echo "Error: ". $conn->error;
    }   
}?>

<form method="POST">
    <input name="name" placeholder="Name">
    <input name="email" placeholder="E-mail">
    <input name="password" placeholder="Password">
    <button type="submit">Register</button>
</form>