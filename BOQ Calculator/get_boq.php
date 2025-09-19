php
<?php
include 'config.php';
$sql = "SELECT * FROM boq_entries";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
echo "<table border='1'><tr><th>Item</th><th>Quantity</th><th>Unit Price</th><th>Total Cost</th></tr>";
while($row = $result->fetch_assoc()) {
echo "<tr><td>".$row["item_name"]."</td><td>".$row["quantity"]."</td><td>".$row["unit_price"]."</td><td>".$row["total_cost"]."</td></tr>";
}
echo "</table>";
} else {
echo "0 results";
}
$conn->close();
?>
