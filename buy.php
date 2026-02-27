<?php
header("Content-Type: text/html; charset=UTF-8");
echo "<pre>";
print_r($_POST);
echo "</pre>";

include 'db.php';

if(isset($_POST['buy'])) {

    $crop_id = $_POST['crop_id'];
    $quantity = $_POST['quantity'];
    $delivery_area = $_POST['delivery_area'];

    $result = $conn->query("SELECT price FROM crops WHERE id = $crop_id");

    if(!$result || $result->num_rows == 0){
        die("Invalid Crop ID");
    }

    $data = $result->fetch_assoc();
    $price_per_kg = $data['price'];

    $total_price = $price_per_kg * $quantity;

    $sql = "INSERT INTO orders2(crop_id, quantity, delivery_area, total_price)
            VALUES ('$crop_id', '$quantity', '$delivery_area', '$total_price')";

    if($conn->query($sql)) {
        header("Location: buy.html?success=1");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>