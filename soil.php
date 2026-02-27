<?php include 'db.php'; ?>

<h2>Upload Soil Report</h2>

<form method="POST" enctype="multipart/form-data">
    Farmer Name: <input type="text" name="farmer_name" required><br>
    Upload Report: <input type="file" name="report" required><br>
    <button type="submit" name="analyze">Analyze</button>
</form>

<?php
if(isset($_POST['analyze'])){

    $farmer = $_POST['farmer_name'];
    $file = $_FILES['report']['name'];
    $target = "uploads/" . basename($file);
    move_uploaded_file($_FILES['report']['tmp_name'], $target);

    // Demo suggestion logic
    $suggestions = "Recommended Fertilizers: Nitrogen, Potassium. Suggested Crops: Cotton, Groundnut.";

    $conn->query("INSERT INTO soil_reports (farmer_name, report_file, suggestions)
                  VALUES ('$farmer','$file','$suggestions')");

    echo "<h3>Soil Analysis Result:</h3>";
    echo $suggestions;
}
?>