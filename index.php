<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
include "db.php";

/* ROUTE FILTER */
$route_filter = "";

if(isset($_GET['route'])){
$route_filter = $_GET['route'];
}

/* GET TAXI DATA */

if($route_filter){

$stmt = $conn->prepare("SELECT * FROM taxi_info WHERE route=?");
$stmt->bind_param("s",$route_filter);
$stmt->execute();
$result = $stmt->get_result();

}else{

$result = $conn->query("SELECT * FROM taxi_info");

}

/* GET ROUTES FOR DROPDOWN */

$routes = $conn->query("SELECT DISTINCT route FROM taxi_info");

?>

<!DOCTYPE html>
<html>

<head>

<title>Isimo Samatekisi</title>

<link rel="stylesheet" href="style.css">

<meta name="viewport" content="width=device-width, initial-scale=1">

</head>

<body>

<div class="container">

<h1>🚖 Isimo Samatekisi</h1>

<!-- ROUTE SELECTOR -->

<form method="GET" class="route-filter">

<label for="route">Choose Route</label>

<div class="route-select-wrapper">

<select name="route" id="route">

<option value="">All Routes</option>

<?php while($r = $routes->fetch_assoc()): ?>

<option value="<?php echo $r['route']; ?>"

<?php if($route_filter == $r['route']) echo "selected"; ?>>

<?php echo $r['route']; ?>

</option>

<?php endwhile; ?>

</select>

<button type="submit">View</button>

</div>

</form>

<!-- TAXI CARDS -->

<?php if($result->num_rows > 0): ?>

<?php while($row = $result->fetch_assoc()): ?>

<?php
$label = ($row['status']=="moving") ? "Taxi leaving at" : "Taxi left at";
?>

<div class="card <?php echo $row['status']; ?>">

<div class="route">

<?php echo $row['route']; ?>

</div>

<div class="status">

<?php

if($row['status']=="moving"){
echo "🟢 Taxis moving";
}
elseif($row['status']=="quiet"){
echo "🟡 Quiet";
}
else{
echo "🔴 Busy";
}

?>

</div>

<div class="info">

<div class="block">

<span class="label"><?php echo $label; ?></span>

<span class="value"><?php echo $row['last_departure']; ?></span>

</div>

<div class="fares">

<div class="fare-box">

<span class="label">Adult Fare</span>

<span class="value">R<?php echo $row['adult_fare']; ?></span>

</div>

<div class="fare-box">

<span class="label">School Child</span>

<span class="value">R<?php echo $row['school_child_fare']; ?></span>

</div>

</div>

</div>

<div class="updated">

Updated: <?php echo $row['last_updated']; ?>

</div>

</div>

<?php endwhile; ?>

<?php else: ?>

<p>No taxis available for this route.</p>

<?php endif; ?>

</div>

</body>

</html>