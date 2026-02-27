<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Crop</title>
</head>
<body>

<h2>Upload Crop</h2>

<form action="" method="POST" enctype="multipart/form-data">
    Farmer Name: <input type="text" name="farmer_name" required><br><br>
    Crop Name: <input type="text" name="crop_name" required><br><br>
    Quantity Available: <input type="number" name="quantity" required><br><br>
    Price per kg: <input type="number" name="price" required><br><br>
    Harvest Date: <input type="date" name="harvest_date"><br><br>
    Location: <input type="text" name="location"><br><br>
    Image: <input type="file" name="image"><br><br>
    <button type="submit" name="submit">Upload</button>
</form>

<?php
if(isset($_POST['submit'])) {

    $farmer = $_POST['farmer_name'];
    $crop = $_POST['crop_name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $date = $_POST['harvest_date'];
    $location = $_POST['location'];

    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $sql = "INSERT INTO uploads
    (farmer_name, crop_name, quantity, price, harvest_date, location, image)
    VALUES ('$farmer','$crop','$quantity','$price','$date','$location','$image')";

    if($conn->query($sql)){
        echo "<h3>Crop Uploaded Successfully!</h3>";
    }
}
?>

</body>
</html>