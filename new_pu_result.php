<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add New Polling Unit Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Election Result System</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="pu_result.php">Polling Unit Result</a></li>
        <li class="nav-item"><a class="nav-link" href="lga_sum.php">LGA Summed Result</a></li>
        <li class="nav-item"><a class="nav-link" href="new_pu_result.php">Add PU Result</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-5">
    <h2>Add Polling Unit Results</h2>

    <div class="card p-4 shadow">
        <div class="row mb-3">
            <div class="col-md-4">
                <label>State</label>
                <select id="state" class="form-select">
                    <option value="">Select State</option>
                    <?php
                        $q = $conn->query("SELECT * FROM states ORDER BY state_name");
                        while($row = $q->fetch_assoc()){
                            echo "<option value='{$row['state_id']}'>{$row['state_name']}</option>";
                        }
                    ?>
                </select>
            </div>

            <div class="col-md-4">
                <label>LGA</label>
                <select id="lga" class="form-select"><option value="">Select LGA</option></select>
            </div>

            <div class="col-md-4">
                <label>Ward</label>
                <select id="ward" class="form-select"><option value="">Select Ward</option></select>
            </div>
        </div>

        <div class="mb-3">
            <label>Polling Unit Name</label>
            <input type="text" id="pu_name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Enter Results for All Parties</label>
            <?php
                $pq = $conn->query("SELECT partyname, partyid FROM party");
                while($p = $pq->fetch_assoc()){
                    echo "<div class='mb-2'><label>{$p['partyname']}</label><input type='number' class='form-control party_score' data-party='{$p['partyid']}' value='0'></div>";
                }
            ?>
        </div>

        <button class="btn btn-primary" id="btnSubmit">Submit Results</button>
        <div id="message" class="mt-3"></div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
$(document).ready(function(){

    $("#state").change(function(){
        $.post("fetch_lgas.php",{state_id: $(this).val()}, function(data){
            $("#lga").html(data);
            $("#ward").html("<option>Select Ward</option>");
        });
    });

    $("#lga").change(function(){
        $.post("fetch_wards.php",{lga_id: $(this).val()}, function(data){
            $("#ward").html(data);
        });
    });

    $("#btnSubmit").click(function(){
        let pu_name = $("#pu_name").val();
        let ward_id = $("#ward").val();
        let scores = {};
        $(".party_score").each(function(){
            scores[$(this).data("party")] = $(this).val();
        });

        $.post("submit_pu_result.php",{pu_name: pu_name, ward_id: ward_id, scores: scores}, function(data){
            $("#message").html(data);
        });
    });

});
</script>

</body>
</html>
