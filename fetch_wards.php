<?php include "db.php";
$lga_id = $_POST['lga_id'];
$q = $conn->query("SELECT uniqueid,ward_name FROM ward WHERE lga_id='$lga_id'");
echo "<option value=''>Select Ward</option>";
while($row = $q->fetch_assoc()){
    echo "<option value='{$row['uniqueid']}'>{$row['ward_name']}</option>";
}
?>
