<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>LGA Summed Result</title>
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
    <h2>LGA Summed Result</h2>

    <div class="card p-4 shadow">
        <div class="mb-3">
            <label>LGA</label>
            <select id="lga" class="form-select">
                <option value="">Select LGA</option>
                <?php
                    $q = $conn->query("SELECT * FROM lga ORDER BY lga_name");
                    while($row = $q->fetch_assoc()){
                        echo "<option value='{$row['uniqueid']}'>{$row['lga_name']}</option>";
                    }
                ?>
            </select>
        </div>

        <button class="btn btn-success" id="btnFetch">Get Summed Results</button>
    </div>

    <div class="mt-4">
        <h4>Result</h4>
        <div id="result" class="alert alert-info">No data loaded.</div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
$(document).ready(function(){
    $("#btnFetch").click(function(){
        let lga_id = $("#lga").val();
        $.post("fetch_lga_sum.php",{lga_id: lga_id}, function(data){
            $("#result").html(data);
        });
    });
});
</script>

</body>
</html>
