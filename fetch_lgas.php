<?php include "db.php";
$state_id = $_POST['state_id'];
$q = $conn->query("SELECT uniqueid,lga_name FROM lga WHERE state_id='$state_id'");
echo "<option value=''>Select LGA</option>";
while($row = $q->fetch_assoc()){
    echo "<option value='{$row['uniqueid']}'>{$row['lga_name']}</option>";
}
?>
