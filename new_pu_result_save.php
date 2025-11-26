<?php
include "db.php";

$pu = $_POST['polling_unit_uniqueid'];
$scores = $_POST['score'];

foreach ($scores as $party => $score) {
    $conn->query("
        INSERT INTO announced_pu_results
        (polling_unit_uniqueid, party_abbreviation, party_score, entered_by_user, date_entered, user_ip_address)
        VALUES ('$pu', '$party', '$score', 'system', NOW(), '::1')
    ");
}

echo "<script>
alert('Results Saved Successfully');
window.location.href='new_pu_result.php';
</script>";
