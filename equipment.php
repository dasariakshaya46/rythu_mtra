<?php include 'db.php'; ?>

<h2>Add Equipment</h2>

<form method="POST">
    Equipment Name: <input type="text" name="equipment_name" required><br>
    Owner Name: <input type="text" name="owner_name" required><br>
    Rent per Day: <input type="number" name="rent" required><br>
    Location: <input type="text" name="location"><br>
    Contact: <input type="text" name="contact"><br>
    <button type="submit" name="add">Add Equipment</button>
</form>

<?php
if(isset($_POST['add'])){
    $name = $_POST['equipment_name'];
    $owner = $_POST['owner_name'];
    $rent = $_POST['rent'];
    $location = $_POST['location'];
    $contact = $_POST['contact'];

    $conn->query("INSERT INTO equipment 
    (equipment_name, owner_name, rent, location, contact)
    VALUES ('$name','$owner','$rent','$location','$contact')");
}
?>

<h2>Available Equipment</h2>

<?php
$result = $conn->query("SELECT * FROM equipment");

while($row = $result->fetch_assoc()){
    echo "<div style='border:1px solid gray; padding:10px; margin:10px;'>";
    echo $row['equipment_name'] . " - ₹" . $row['rent'] . "/day - " . $row['location'];
    echo "</div>";
}
?>