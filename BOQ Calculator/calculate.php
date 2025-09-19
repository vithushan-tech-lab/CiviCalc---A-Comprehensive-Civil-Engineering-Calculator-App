<!-- index.html -->
<!DOCTYPE html>
<html>
<head>
  <title>BOQ Calculator</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>BOQ Calculator</h1>
  <form action="calculate.php" method="POST">
    <label>Item Name:</label>
    <input type="text" name="item" required><br>

    <label>Quantity:</label>
    <input type="number" name="quantity" step="0.01" required><br>

    <label>Rate (per unit):</label>
    <input type="number" name="rate" step="0.01" required><br>

    <input type="submit" value="Calculate & Save">
  </form>
</body>
</html>