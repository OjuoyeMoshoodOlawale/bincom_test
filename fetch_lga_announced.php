<?php
include "db.php";

$lga_id = $_POST['lga_id'];

echo "<h5>Aggregated PU Results vs Announced LGA Results</h5>";

// Sum PU votes grouped by party
$sum = $conn->query("
    SELECT party_abbreviation, SUM(party_score) AS total_score
    FROM announced_pu_results 
    WHERE polling_unit_uniqueid IN (
        SELECT uniqueid FROM polling_unit WHERE lga_id='$lga_id'
    )
    GROUP BY party_abbreviation
");

echo "<h6>Computed (Summed PU Results)</h6>";
echo "<table class='table table-bordered'>
<tr><th>Party</th><th>Total PU Score</th></tr>";

while($row = $sum->fetch_assoc()){
    echo "<tr><td>{$row['party_abbreviation']}</td><td>{$row['total_score']}</td></tr>";
}

echo "</table>";

// LGA announced results
$ann = $conn->query("
    SELECT party_abbreviation, party_score 
    FROM announced_lga_results 
    WHERE lga_id='$lga_id'
");

echo "<h6>INEC Announced LGA Results</h6>";
echo "<table class='table table-bordered'>
<tr><th>Party</th><th>Announced Score</th></tr>";

while($row = $ann->fetch_assoc()){
    echo "<tr><td>{$row['party_abbreviation']}</td><td>{$row['party_score']}</td></tr>";
}

echo "</table>";
