<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

include "db.php";

if(isset($_POST['update'])){

$id=$_POST['id'];
$time=$_POST['last_departure'];
$adult=$_POST['adult_fare'];
$child=$_POST['school_child_fare'];
$status=$_POST['status'];

$stmt=$conn->prepare("UPDATE taxi_info SET last_departure=?,adult_fare=?,school_child_fare=?,status=? WHERE id=?");
$stmt->bind_param("sddsi",$time,$adult,$child,$status,$id);
$stmt->execute();

}

$result=$conn->query("SELECT * FROM taxi_info");
?>

<!DOCTYPE html>
<html>

<head>
<title>Admin Panel</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Taxi Admin Panel</h1>

<a href="logout.php">Logout</a>

<table>

<tr>
<th>Route</th>
<th>Taxi Time</th>
<th>Adult</th>
<th>School</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php while($row=$result->fetch_assoc()): ?>

<tr>

<form method="POST">

<td><?php echo $row['route']; ?></td>

<td>
<input type="time" name="last_departure" value="<?php echo $row['last_departure']; ?>">
</td>

<td>
<input type="number" name="adult_fare" value="<?php echo $row['adult_fare']; ?>">
</td>

<td>
<input type="number" name="school_child_fare" value="<?php echo $row['school_child_fare']; ?>">
</td>

<td>

<select name="status">

<option value="moving" <?php if($row['status']=="moving") echo "selected"; ?>>Moving</option>

<option value="quiet" <?php if($row['status']=="quiet") echo "selected"; ?>>Quiet</option>

<option value="busy" <?php if($row['status']=="busy") echo "selected"; ?>>Busy</option>

</select>

</td>

<td>

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<button name="update">Save</button>

</td>

</form>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>