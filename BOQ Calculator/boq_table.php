<?php
include "db_config.php";

$sql = "SELECT * FROM boq";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>BOQ List - CiviCalc</title>
  <style>
    body {
      font-family: Arial;
      max-width: 700px;
      margin: auto;
      padding: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: center;
    }
    th {
      background-color: #0077aa;
      color: white;
    }
  </style>
</head>
<body>

<h1>Saved BOQ Items</h1>

<table>
  <tr>
    <th>Item</th>
    <th>Quantity</th>
    <th>Rate (LKR)</th>
    <th>Total (LKR)</th>
  </tr>

  <?php
  if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
      echo "<tr>";
      echo "<td>" . htmlspecialchars($row['item']) . "</td>";
      echo "<td>" . $row['quantity'] . "</td>";
      echo "<td>" . $row['rate'] . "</td>";
      echo "<td>" . $row['total'] . "</td>";
      echo "</tr>";
    }
  } else {
    echo "<tr><td colspan='4'>No records found</td></tr>";
  }
  $conn->close();
  ?>
</table>

<br>
<a href="index.html">← Back to Calculator</a>

</body>
</html>