<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Polling Unit Result</title>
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
    <h2>Polling Unit Result</h2>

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

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Polling Unit</label>
                <select id="polling_unit" class="form-select"><option value="">Select Polling Unit</option></select>
            </div>

            <div class="col-md-6">
                <label>&nbsp;</label>
                <button class="btn btn-primary w-100 mt-2" id="btnFetch">Get PU Results</button>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <h4>Result</h4>
        <div id="result" class="alert alert-info">No data loaded.</div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
$(document).ready(function(){

    $("#state").change(function(){
        $.post("fetch_lgas.php",{state_id: $(this).val()}, function(data){
            $("#lga").html(data);
            $("#ward").html("<option>Select Ward</option>");
            $("#polling_unit").html("<option>Select Polling Unit</option>");
        });
    });

    $("#lga").change(function(){
        $.post("fetch_wards.php",{lga_id: $(this).val()}, function(data){
            $("#ward").html(data);
        });
    });

    $("#ward").change(function(){
        $.post("fetch_polling_units.php",{ward_id: $(this).val()}, function(data){
            $("#polling_unit").html(data);
        });
    });

    $("#btnFetch").click(function(){
        let pu = $("#polling_unit").val();
        $.post("fetch_pu_results.php",{polling_unit: pu}, function(data){
            $("#result").html(data);
        });
    });

});
</script>
</body>
</html>
