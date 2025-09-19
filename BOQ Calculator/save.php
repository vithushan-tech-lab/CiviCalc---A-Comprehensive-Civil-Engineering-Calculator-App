<?php
include 'config.php';
$item = $_POST['item'];
$quantity = $_POST['quantity'];
$unit_price = $_POST['unit_price']; // updated
$total_price = $quantity * $unit_price;
$sql = "INSERT INTO boq_entries (item_name, quantity, unit_price, total_cost) 
VALUES ('$item', '$quantity', '$unit_price', '$total_price')";
if ($conn->query($sql) === TRUE) {
echo "BOQ entry saved successfully!";
} else {
echo "Error: " . $conn->error;
}
$conn->close();
?>
