<?php include "db.php";
$pu_id = $_POST['polling_unit'];
$q = $conn->query("SELECT party_abbreviation,party_score FROM announced_pu_results WHERE polling_unit_uniqueid='$pu_id'");
if($q->num_rows>0){
    echo "<table class='table table-bordered'><tr><th>Party</th><th>Score</th></tr>";
    while($row=$q->fetch_assoc()){
        echo "<tr><td>{$row['party_abbreviation']}</td><td>{$row['party_score']}</td></tr>";
    }
    echo "</table>";
}else{
    echo "<div class='alert alert-warning'>No results found.</div>";
}
?>
