<?php
session_start();
include "db.php";

$message="";

if(isset($_POST['login'])){

$username=$_POST['username'];
$password=$_POST['password'];

$stmt=$conn->prepare("SELECT * FROM admin_users WHERE username=?");
$stmt->bind_param("s",$username);
$stmt->execute();
$result=$stmt->get_result();

if($result->num_rows==1){

$user=$result->fetch_assoc();

if($password == $user['password']){

$_SESSION['admin']=true;
header("Location: admin.php");
exit();

}else{
$message="Wrong password";
}

}else{
$message="User not found";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="login-container">

<h1>🚖 Isimo Samatekisi</h1>
<p>Admin Control Panel</p>

<?php if($message) echo "<div class='message'>$message</div>"; ?>

<form method="POST" class="login-form">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Sign In</button>

</form>

</div>

</body>
</html>