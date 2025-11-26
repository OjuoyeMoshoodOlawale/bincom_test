<?php include "db.php";
$ward_id = $_POST['ward_id'];
$q = $conn->query("SELECT uniqueid,polling_unit_name FROM polling_unit WHERE ward_id='$ward_id'");
echo "<option value=''>Select Polling Unit</option>";
while($row = $q->fetch_assoc()){
    echo "<option value='{$row['uniqueid']}'>{$row['polling_unit_name']}</option>";
}
?>
