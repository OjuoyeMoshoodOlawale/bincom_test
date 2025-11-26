<?php include "db.php";
$pu_name = $_POST['pu_name'];
$ward_id = $_POST['ward_id'];
$scores = $_POST['scores'];

// Insert new polling unit
$conn->query("INSERT INTO polling_unit (polling_unit_name, ward_id, lga_id) 
    SELECT '$pu_name', '$ward_id', lga_id FROM ward WHERE uniqueid='$ward_id'");
$pu_id = $conn->insert_id;

// Insert results for all parties
foreach($scores as $party=>$score){
    $conn->query("INSERT INTO announced_pu_results (polling_unit_uniqueid, party_abbreviation, party_score, entered_by_user, date_entered)
        VALUES ('$pu_id', '$party', '$score', 'admin', NOW())");
}
echo "<div class='alert alert-success'>Polling unit results saved successfully.</div>";
?>
