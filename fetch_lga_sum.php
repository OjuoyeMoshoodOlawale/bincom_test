<?php include "db.php";
$lga_id = $_POST['lga_id'];
$q = $conn->query("
   SELECT party_abbreviation, SUM(party_score) AS total_score
FROM announced_pu_results
WHERE polling_unit_uniqueid IN (
    SELECT polling_unit_id FROM polling_unit WHERE lga_id = '$lga_id'
)
GROUP BY party_abbreviation;


");
if($q->num_rows>0){
    echo "<table class='table table-bordered'><tr><th>Party</th><th>Total Score</th></tr>";
    while($row=$q->fetch_assoc()){
        echo "<tr><td>{$row['party_abbreviation']}</td><td>{$row['total_score']}</td></tr>";
    }
    echo "</table>";
}else{
    echo "<div class='alert alert-warning'>No results found for this LGA.</div>";
}
?>
