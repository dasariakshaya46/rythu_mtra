<?php
include 'db.php';

if(isset($_POST['buy'])) {

    $crop_id = $_POST['crop_id'];
    $quantity = $_POST['quantity'];
    $delivery_area = $_POST['delivery_area'];

    // Get price from crops table
    $result = $conn->query("SELECT price FROM crops WHERE id = $crop_id");
    $data = $result->fetch_assoc();
    $price_per_kg = $data['price'];

    // Calculate total
    $total_price = $price_per_kg * $quantity;

    // Insert into orders table
    $sql = "INSERT INTO orders2(crop_id, quantity, delivery_area, total_price)
            VALUES ('$crop_id', '$quantity', '$delivery_area', '$total_price')";

    if($conn->query($sql)) {
        echo "Order Placed Successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>