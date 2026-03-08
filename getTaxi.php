<?php
include "db.php";

// Optional route filter
$filter = "";
if(isset($_GET['route']) && $_GET['route'] != ""){
    $selected_route = $conn->real_escape_string($_GET['route']);
    $filter = " WHERE route='$selected_route'";
}

$sql = "SELECT * FROM taxi_info".$filter;
$result = $conn->query($sql);

$taxi_data = [];
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $taxi_data[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($taxi_data);
?>